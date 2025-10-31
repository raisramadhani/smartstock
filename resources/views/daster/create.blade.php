@extends('layouts.app')

@section('content')
    <div class="container-xl">
        <h2 class="mb-4">Tambah Produk</h2>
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

        <form action="{{ route('daster.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="product_id" class="form-label">Nama Produk</label>
                <select name="product_id" class="form-select" required>
                    <option value="" disabled selected>-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        @php
                            $isUsed = $product->variants && $product->variants->flatMap->sizes->isNotEmpty();
                        @endphp
                        <option value="{{ $product->id }}" {{ $isUsed ? 'disabled' : '' }}>
                            {{ $product->name }} {{ $isUsed ? '(Produk ini sudah digunakan)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="variant-container"></div>

            <button type="button" class="btn btn-info mb-3" onclick="addVariant()"><svg xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-plus">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M12 5l0 14" />
                    <path d="M5 12l14 0" />
                </svg>Varian Baru</button>
            <br>
            <div class="d-flex">
                <button type="button" class="btn btn-secondary" onclick="window.history.back()"><svg
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-narrow-left">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M5 12l14 0" />
                        <path d="M5 12l4 4" />
                        <path d="M5 12l4 -4" />
                    </svg>Kembali</button>
                <button type="submit" class="btn btn-success ms-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="icon icon-tabler icons-tabler-outline icon-tabler-checks">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M7 12l5 5l10 -10" />
                        <path d="M2 12l5 5m5 -5l5 -5" />
                    </svg>
                    Simpan</button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    {{-- Select2 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- jQuery (Wajib sebelum Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        let variantIndex = 0;
        const variants = @json($variants);
        const sizes = @json($sizes);

        function getSelectedVariantIds() {
            return Array.from(document.querySelectorAll('select[name^="variants"]'))
                .map(select => select.value)
                .filter(value => value); // exclude empty
        }

        function addVariant() {
            const container = document.getElementById('variant-container');
            const uniqueSelectId = `size-select-${variantIndex}`;
            const selectedVariantIds = getSelectedVariantIds();

            let variantOptionsHtml = variants.map(v => {
                const disabled = selectedVariantIds.includes(v.id.toString()) ? 'disabled' : '';
                return `<option value="${v.id}" ${disabled}>${v.name}</option>`;
            }).join('');

            let html = `
                <div class="card p-3 mb-3 variant-card" data-index="${variantIndex}">
                    <div class="d-flex justify-content-between mb-2">
                        <label>Varian</label>
                        <button type="button" class="btn btn-ghost-danger" onclick="removeVariant(${variantIndex})">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" 
                            stroke-linecap="round" stroke-linejoin="round" 
                            class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 7l16 0" />
                            <path d="M10 11l0 6" />
                            <path d="M14 11l0 6" />
                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                        </svg>
                        </button>
                    </div>
    
                    <select name="variants[${variantIndex}][variant_id]" 
                            class="form-select mb-2 variant-select" 
                            onchange="updateVariantOptions()" required>
                        ${variantOptionsHtml}
                    </select>
    
                    <label>Ukuran</label>
                    <select id="${uniqueSelectId}" multiple onchange="handleSizeChange(this, ${variantIndex})"
                            class="form-select mb-2 size-select" data-index="${variantIndex}">
                        ${sizes.map(s => `<option value="${s.id}">${s.name}</option>`).join('')}
                    </select>
    
                    <div id="size-fields-${variantIndex}"></div>
                </div>`;

            container.insertAdjacentHTML('beforeend', html);

            setTimeout(() => {
                $(`#${uniqueSelectId}`).select2({
                    width: '100%',
                    placeholder: 'Pilih ukuran'
                });
            }, 100);

            variantIndex++;
            updateVariantOptions(); // update opsi varian agar disable yang sudah dipilih
        }

        function removeVariant(index) {
            const card = document.querySelector(`.variant-card[data-index="${index}"]`);
            if (card) {
                card.remove();
                updateVariantOptions(); // update ulang opsi varian saat ada yang dihapus
            }
        }

        function updateVariantOptions() {
            const selectedVariantIds = getSelectedVariantIds();

            document.querySelectorAll('.variant-select').forEach(select => {
                const currentValue = select.value;

                Array.from(select.options).forEach(option => {
                    // Hanya disable jika dipakai oleh dropdown lain
                    option.disabled = selectedVariantIds.includes(option.value) && option.value !==
                        currentValue;
                });
            });
        }

        function handleSizeChange(selectEl, index) {
            const selectedOptions = Array.from(selectEl.selectedOptions);
            const sizeFieldsContainer = document.getElementById(`size-fields-${index}`);
            sizeFieldsContainer.innerHTML = `
                <div class="row mb-1">
                    <div class="col-md-2 mt-2"><strong>Ukuran</strong></div>
                    <div class="col-md-2 mt-2"><strong>Harga Modal</strong></div>
                    <div class="col-md-2 mt-2"><strong>Harga Jual</strong></div>
                    <div class="col-md-2 mt-2"><strong>Min Stok</strong></div>
                    <div class="col-md-3 mt-2"><strong>SKU</strong></div>
                </div>
            `;

            selectedOptions.forEach(option => {
                const sizeId = option.value;
                const sizeName = option.text;
                sizeFieldsContainer.innerHTML += `
                <div class="row mb-2 align-items-center">
                    <div class="col-md-2">
                        <input type="hidden" name="variants[${index}][sizes][${sizeId}][size_id]" value="${sizeId}">
                        <strong>${sizeName}</strong>
                    </div>

                    <div class="col-md-2">
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="variants[${index}][sizes][${sizeId}][production_cost]" class="form-control" placeholder="Modal">
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="variants[${index}][sizes][${sizeId}][selling_price]" class="form-control" placeholder="Harga Jual" required>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="input-group">
                        <input type="number" name="variants[${index}][sizes][${sizeId}][minimum_stock]" class="form-control" placeholder="Minimal Stok" required>
                        <span class="input-group-text">Pcs</span>
                    </div>
                    </div>

                    <div class="col-md-2">
                        <input type="text" name="variants[${index}][sizes][${sizeId}][sku]" class="form-control" placeholder="SKU">
                    </div>
                </div>`;
            });

        }
    </script>
@endsection
