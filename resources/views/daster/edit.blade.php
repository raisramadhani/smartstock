@extends('layouts.app')

@section('content')
    <div class="container-xl">
        <h2 class="mb-4">Edit Produk</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan!</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('daster.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="product_id" class="form-label">Nama Produk</label>
                <select name="product_id" class="form-select" disabled>
                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                </select>
                <input type="hidden" name="product_id" value="{{ $product->id }}">
            </div>

            <div id="variant-container">
                @foreach ($product->productVariants as $vIndex => $productVariant)
                    <div class="card p-3 mb-3 variant-card" data-index="{{ $vIndex }}">
                        <div class="d-flex justify-content-between mb-2">
                            <label>Motif</label>
                            <button type="button" class="btn btn-ghost-danger"
                                onclick="removeVariant({{ $vIndex }})">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M4 7l16 0" />
                                    <path d="M10 11l0 6" />
                                    <path d="M14 11l0 6" />
                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                </svg>
                            </button>
                        </div>
                        {{-- Merubah Select menjadi Disabled agar tidak bisa diubah dari tampilan, lalu menambahkan input hidden untuk mengirim id --}}
                        <input type="hidden" name="variants[{{ $vIndex }}][variant_id]"
                            value="{{ $productVariant->variant_id }}">
                        <select name="variants[{{ $vIndex }}][variant_id]" class="form-select mb-2" disabled required>
                            @foreach ($variants as $variant)
                                <option value="{{ $variant->id }}"
                                    {{ $productVariant->variant_id == $variant->id ? 'selected' : '' }}>
                                    {{ $variant->name }}
                                </option>
                            @endforeach
                        </select>

                        <label>Ukuran</label>
                        <select id="size-select-{{ $vIndex }}" multiple
                            onchange="handleSizeChange(this, {{ $vIndex }})" class="form-select mb-2 size-select"
                            data-index="{{ $vIndex }}">
                            @foreach ($sizes as $size)
                                <option value="{{ $size->id }}"
                                    {{ in_array($size->id, $productVariant->variantSizes->pluck('size_id')->toArray()) ? 'selected' : '' }}>
                                    {{ $size->name }}
                                </option>
                            @endforeach
                        </select>

                        <div id="size-fields-{{ $vIndex }}">
                            <div class="row mb-1">
                                <div class="col-md-2 mt-2"><strong>Ukuran</strong></div>
                                @if (auth()->check() && auth()->user()->role === 'owner')
                                    <div class="col-md-2 mt-2"><strong>Harga Modal</strong></div>
                                @endif
                                <div class="col-md-2 mt-2"><strong>Harga Jual</strong></div>
                                <div class="col-md-2 mt-2"><strong>Min Stok</strong></div>
                                <div class="col-md-2 mt-2"><strong>SKU</strong></div>
                                <div class="col-md-2 mt-2"><strong>Barcode</strong></div>
                            </div>

                            @foreach ($productVariant->variantSizes as $vs)
                                <div class="row mb-2">
                                    <div class="col-md-2 d-flex align-items-center">
                                        <input type="hidden"
                                            name="variants[{{ $vIndex }}][sizes][{{ $vs->size_id }}][size_id]"
                                            value="{{ $vs->size_id }}">
                                        {{ $vs?->size?->name }}
                                    </div>
                                    @if (auth()->check() && auth()->user()->role === 'owner')
                                        <div class="col-md-2">
                                            <div class="input-group">
                                                <span class="input-group-text">Rp</span>
                                                <input type="number"
                                                    name="variants[{{ $vIndex }}][sizes][{{ $vs?->size_id }}][production_cost]"
                                                    class="form-control" placeholder="Modal"
                                                    value="{{ $vs->production_cost }}">
                                            </div>
                                        </div>
                                    @endif
                                    <div class="col-md-2">
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number"
                                                name="variants[{{ $vIndex }}][sizes][{{ $vs->size_id }}][selling_price]"
                                                class="form-control" placeholder="Harga Jual"
                                                value="{{ $vs->selling_price }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="input-group">
                                            <input type="number"
                                                name="variants[{{ $vIndex }}][sizes][{{ $vs->size_id }}][minimum_stock]"
                                                class="form-control" placeholder="Harga Jual"
                                                value="{{ $vs->minimum_stock }}" required>
                                            <span class="input-group-text">Pcs</span>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <input type="text"
                                            name="variants[{{ $vIndex }}][sizes][{{ $vs->size_id }}][sku]"
                                            class="form-control" placeholder="SKU" value="{{ $vs->sku }}">
                                    </div>

                                    <div class="col-md-2">
                                        <input type="number"
                                            name="variants[{{ $vIndex }}][sizes][{{ $vs->size_id }}][barcode]"
                                            class="form-control" placeholder="Barcode" value="{{ $vs->barcode }}"
                                            {{ $vs->barcode ? 'disabled="true"' : '' }}>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="button" class="btn btn-info mb-3" onclick="addVariant()"><svg xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-plus">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M12 5l0 14" />
                    <path d="M5 12l14 0" />
                </svg>Motif Baru</button> <br>
            <div class="d-flex">
                <button type="button" class="btn btn-secondary" onclick="window.history.back()"><svg
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"
                        class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-narrow-left">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M5 12l14 0" />
                        <path d="M5 12l4 4" />
                        <path d="M5 12l4 -4" />
                    </svg>Kembali</button>
                <button type="submit" class="btn btn-success ms-auto"><svg xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="icon icon-tabler icons-tabler-outline icon-tabler-checks">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M7 12l5 5l10 -10" />
                        <path d="M2 12l5 5m5 -5l5 -5" />
                    </svg>
                    </svg>Update</button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        const currentUserRole = @json(auth()->user()->role);
        const variants = @json($variants);
        const sizes = @json($sizes);
        const existingData = @json($product->productVariants);
        let variantIndex = {{ count($product->productVariants) }};

        function getSelectedVariantIds() {
            return Array.from(document.querySelectorAll('select[name^="variants"]'))
                .map(select => select.value)
                .filter(value => value); // exclude empty
        }

        function removeVariant(index) {
            const card = document.querySelector(`.variant-card[data-index="${index}"]`);
            if (card) {
                card.remove();
                updateVariantOptions(); // Re-enable the variants if one is removed
            }
        }

        function addVariant() {
            const selectedVariantIds = getSelectedVariantIds();

            let variantOptionsHtml = variants.map(v => {
                const disabled = selectedVariantIds.includes(v.id.toString()) ? 'disabled' : '';
                return `<option value="${v.id}" ${disabled}>${v.name}</option>`;
            }).join('');

            let html = `
                <div class="card p-3 mb-3 variant-card" data-index="${variantIndex}">
                    <div class="d-flex justify-content-between mb-2">
                        <label>Motif</label>
                        <button type="button" class="btn btn-ghost-danger" onclick="removeVariant(${variantIndex})">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 7l16 0" />
                                <path d="M10 11l0 6" />
                                <path d="M14 11l0 6" />
                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                            </svg>
                        </button>
                    </div>
                    <select name="variants[${variantIndex}][variant_id]" class="form-select mb-2" required>
                        ${variantOptionsHtml}
                    </select>
                    <label>Ukuran</label>
                    <select id="size-select-${variantIndex}" multiple class="form-select mb-2 size-select" onchange="handleSizeChange(this, ${variantIndex})" data-index="${variantIndex}">
                        ${sizes.map(s => `<option value="${s.id}">${s.name}</option>`).join('')}
                    </select>
                    <div id="size-fields-${variantIndex}"></div>
                </div>`;

            $('#variant-container').append(html);
            $(`#size-select-${variantIndex}`).select2({
                width: '100%',
                placeholder: 'Pilih ukuran'
            });
            variantIndex++;
            updateVariantOptions(); // Update options for variants
        }

        function updateVariantOptions() {
            const selectedVariantIds = getSelectedVariantIds();

            document.querySelectorAll('select[name^="variants"]').forEach(select => {
                const currentValue = select.value;

                Array.from(select.options).forEach(option => {
                    // Disable the option if it's already selected in another variant
                    option.disabled = selectedVariantIds.includes(option.value) && option.value !==
                        currentValue;
                });
            });
        }

        function handleSizeChange(selectEl, index) {
            const selectedOptions = Array.from(selectEl.selectedOptions);
            const container = document.getElementById(`size-fields-${index}`);
            const existingVariant = existingData[index] || {};
            container.innerHTML = '';

            if (selectedOptions.length > 0) {
                container.innerHTML += `
            <div class="row fw-bold border-bottom pb-2">
                <div class="col-md-2 mt-2">Ukuran</div>
                  ${currentUserRole === 'owner' ? '<div class="col-md-2 mt-2">Modal</div>' : ''}
                <div class="col-md-2 mt-2">Harga Jual</div>
                <div class="col-md-2 mt-2">Min Stok</div>
                <div class="col-md-2 mt-2">SKU</div>
            </div>`;
            }

            selectedOptions.forEach(option => {
                const sizeId = option.value;
                const sizeName = option.text;
                let productionCost = '';
                let sellingPrice = '';
                let minimumStock = '';
                let sku = '';

                if (existingVariant.variant_sizes) {
                    const match = existingVariant.variant_sizes.find(s => s.size_id == sizeId);
                    if (match) {
                        productionCost = match.production_cost;
                        sellingPrice = match.selling_price;
                        minimumStock = match.minimum_stock;
                        sku = match.sku;
                    }
                }

                container.innerHTML += `
            <div class="row mb-2 mt-2">
                <div class="col-md-2 d-flex align-items-center">
                    <input type="hidden" name="variants[${index}][sizes][${sizeId}][size_id]" value="${sizeId}">
                    <strong>${sizeName}</strong>
                </div>

               ${currentUserRole === 'owner' ? `
                                                                                                                                                                                                                    <div class="col-md-2">
                                                                                                                                                                                                                        <div class="input-group">
                                                                                                                                                                                                                            <span class="input-group-text">Rp</span>
                                                                                                                                                                                                                            <input type="number" name="variants[${index}][sizes][${sizeId}][production_cost]" class="form-control" placeholder="Modal" value="${productionCost}">
                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                    </div>` : ''}

                <div class="col-md-2">
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="variants[${index}][sizes][${sizeId}][selling_price]" class="form-control" placeholder="Harga Jual" required value="${sellingPrice}">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="input-group">
                        <input type="number" name="variants[${index}][sizes][${sizeId}][minimum_stock]" class="form-control" placeholder="Minimum Stok" value="${minimumStock}">
                        <span class="input-group-text">Pcs</span>
                    </div>
                </div>
                <div class="col-md-2">
                    <input type="text" name="variants[${index}][sizes][${sizeId}][sku]" class="form-control" placeholder="SKU" value="${sku}">
                </div>
            </div>`;
            });
        }

        $(document).ready(function() {
            $('.size-select').select2({
                width: '100%',
                placeholder: 'Pilih ukuran'
            });
            updateVariantOptions();
        });
    </script>
@endsection
