<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Helpers\AssetHelper;
use Illuminate\Http\Request;
use App\Models\AssetMovement;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Asset::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('asset_code', 'like', "%{$search}%");
            });
        }

        $assets = $query->with('details')->orderBy('created_at', 'desc')->paginate(5);

        return view('asset.index', compact('assets', 'search'));
    }
    public function create()
    {
        $units = AssetHelper::unitOptions();
        $statuses = AssetHelper::statusOptions();

        return view('asset.create', compact('units', 'statuses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_code'     => 'nullable|unique:assets,asset_code|max:50',
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'quantity'       => 'required|integer|min:1',
            'unit'           => 'required|in:' . implode(',', array_keys(AssetHelper::unitOptions())),
            'status'         => 'nullable|in:' . implode(',', array_keys(AssetHelper::statusOptions())),
            'supplier'       => 'nullable|string|max:255',
            'purchase_date'  => 'required|date',
            'purchase_price' => 'required|numeric|min:0',
            'total_purchase_price' => 'required|numeric|min:0',
        ]);

        if (empty($validated['status'])) {
            $validated['status'] = 'siap_digunakan';
        }

        $tempAsset = new Asset($validated);
        $tempAsset->save();

        if (empty($validated['asset_code'])) {
            $generatedCode = strtoupper(substr(preg_replace('/\s+/', '', $tempAsset->name), 0, 3)) . str_pad($tempAsset->id, 2, '0', STR_PAD_LEFT);
            $tempAsset->asset_code = $generatedCode;
            $tempAsset->save();
        }

        return redirect()->route('asset.index')->with('success', 'Asset berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $asset = Asset::findOrFail($id);
        $units = AssetHelper::unitOptions();
        $statuses = AssetHelper::statusOptions();

        return view('asset.edit', compact('asset', 'units', 'statuses'));
    }

    public function update(Request $request, $id)
    {
        $asset = Asset::findOrFail($id);

        $validated = $request->validate([
            'asset_code'    => 'required|max:50|unique:assets,asset_code,' . $asset->id,
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'quantity'      => 'required|integer|min:1',
            'unit'          => 'required|in:' . implode(',', array_keys(AssetHelper::unitOptions())),
            'status'         => 'nullable|in:' . implode(',', array_keys(AssetHelper::statusOptions())),
            'supplier'      => 'nullable|string|max:255',
            'purchase_date' => 'required|date',
            'purchase_price' => 'required|numeric|min:0',
            'total_purchase_price' => 'required|numeric|min:0',
        ]);

        $asset->update($validated);

        return redirect()->route('asset.index')->with('success', 'Asset berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $asset = Asset::findOrFail($id);
        $asset->delete();

        return redirect()->route('asset.index')->with('success', 'Asset berhasil dihapus.');
    }

    public function use(Request $request, $id)
    {
        $asset = Asset::findOrFail($id);

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $asset->quantity,
            'note' => 'nullable|string|max:255',
            'movement_at' => 'required|date',
        ]);

        $quantity = $request->input('quantity');

        // Catat detail pemakaian
        AssetMovement::create([
            'asset_id' => $asset->id,
            'quantity' => $quantity,
            'note' => $request->note,
            'movement_at' => $request->movement_at,
        ]);

        // Kurangi jumlah asset
        $asset->quantity -= $quantity;

        if ($asset->quantity <= 0) {
            $asset->quantity = 0;
            $asset->status = 'telah_digunakan';
        }

        $asset->save();

        return redirect()->route('asset.index')->with('success', 'Asset berhasil dipakai.');
    }
    public function show($id)
    {
        $asset = Asset::findOrFail($id);

        $asset->load(['details' => function ($query) {
            $query->orderBy('movement_at', 'desc');
        }]);

        return view('asset.show', compact('asset'));
    }
}
