<?php

namespace App\Console\Commands;

use App\Models\StockMovement;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $stockMovements = StockMovement::query()
            ->withTrashed()
            ->with([
                'variantSize' => fn($q) => $q->withTrashed(),
            ])
            ->orWhereNull('movement_at')
            ->orWhereNotNull('production_cost')
            ->get();

        $this->info('Memulai proses...');
        $this->info('Jumlah data: ' . $stockMovements->count());

        // 1. Membuat instance ProgressBar
        $progressBar = $this->output->createProgressBar($stockMovements->count());

        // 2. Memulai progress bar
        $progressBar->start();

        foreach ($stockMovements as $stockMovement) {
            DB::beginTransaction();

            try {
                if (empty($stockMovement->movement_at)) {
                    $stockMovement->movement_at = $stockMovement->created_at;
                }

                if (empty($stockMovement->production_cost) && !empty($stockMovement->variantSize->production_cost)) {
                    $stockMovement->production_cost = $stockMovement->variantSize->production_cost;
                }

                $stockMovement->save();
                DB::commit();
            } catch (\Throwable $th) {
                $this->error($th->getMessage());
                DB::rollBack();
                return 1;
            }

            $progressBar->advance();
        }

        // 4. Menyelesaikan progress bar
        $progressBar->finish();

        // Beri baris baru setelah progress bar selesai
        $this->newLine();
        $this->info('Proses telah selesai.');

        return 0;
    }
}
