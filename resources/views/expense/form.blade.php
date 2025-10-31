<style>
    .nav-segmented .nav-link {
        border: 1px solid #dee2e6;
        background-color: #f8f9fa;
        color: #6c757d;
        transition: all 0.2s ease;
    }

    .nav-segmented .nav-link:first-child {
        border-top-left-radius: 0.375rem;
        border-bottom-left-radius: 0.375rem;
    }

    .nav-segmented .nav-link:last-child {
        border-top-right-radius: 0.375rem;
        border-bottom-right-radius: 0.375rem;
    }

    .nav-segmented .nav-link:hover {
        background-color: #e9ecef;
        color: #000;
    }

    .nav-segmented .nav-link.active[data-status="pending"] {
        background-color: #ffc107;
        color: #212529;
        font-weight: bold;
        box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.4);
    }

    .nav-segmented .nav-link.active[data-status="lunas"] {
        background-color: #2fb346;
        color: #fff;
        font-weight: bold;
        box-shadow: 0 0 0 0.2rem rgba(47, 179, 70, 0.3);
    }
</style>
@php
    $isEdit = isset($expense);
    $currentStatus = old('status', $expense->status ?? '');
@endphp

<div class="mb-3">
    <label class="form-label">Status <span class="text-danger">*</span></label>
    <nav class="nav nav-segmented nav-2 w-100" role="tablist">
        <button type="button"
            class="nav-link status-btn {{ $currentStatus == 'pending' ? 'active btn-primary text-white' : '' }}"
            data-status="pending" {{ $isEdit ? 'disabled' : '' }}><svg xmlns="http://www.w3.org/2000/svg" width="24"
                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-clock-exclamation">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M20.986 12.502a9 9 0 1 0 -5.973 7.98" />
                <path d="M12 7v5l3 3" />
                <path d="M19 16v3" />
                <path d="M19 22v.01" />
            </svg>Pending</button>
        <button type="button"
            class="nav-link status-btn {{ $currentStatus == 'lunas' ? 'active btn-primary text-white' : '' }}"
            data-status="lunas" {{ $isEdit ? 'disabled' : '' }}><svg xmlns="http://www.w3.org/2000/svg" width="24"
                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-circle-check">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                <path d="M9 12l2 2l4 -4" />
            </svg>Lunas</button>
    </nav>
    <input type="hidden" name="status" id="statusInput" value="{{ $currentStatus }}">
    <small class="text-danger d-block mt-1" id="statusWarning" style="display: none;">Status wajib dipilih.</small>
</div>

<div class="mb-3">
    <label for="category_id" class="form-label">Kategori</label>
    <select name="category_id" id="category_id" class="form-control" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" {{ $isEdit && $expense->category_id == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <input type="text" name="description" class="form-control"
        value="{{ old('description', $expense->description ?? '') }}">
</div>

<div class="mb-3">
    <label for="amount" class="form-label">Jumlah</label>
    <div class="input-group">
        <span class="input-group-text">Rp</span>
        <input type="number" name="amount" class="form-control" step="0.01" required
            value="{{ old('amount', $expense->amount ?? '') }}">
    </div>
</div>

<div id="expenseDateSection" class="mb-3">
    <label for="expense_date" class="form-label">Tanggal Pengeluaran</label>
    <input type="date" name="expense_date" class="form-control"
        value="{{ old('expense_date', $expense->expense_date ?? date('Y-m-d')) }}">
</div>

<div id="duePaidSection" class="row">
    <div class="col-md-6 mb-3">
        <label for="due_date" class="form-label">Jatuh Tempo</label>
        <input type="date" name="due_date" class="form-control"
            value="{{ old('due_date', $expense->due_date ?? '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label for="paid_at" class="form-label">Tanggal Pembayaran</label>
        <input type="date" name="paid_at" class="form-control"
            value="{{ old('paid_at', $expense->paid_at ?? '') }}">
        <small class="text-secondary d-block mt-1" id="statusWarning" style="display: none;">Kosongkan apabila belum
            terbayar.</small>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const segmentedButtons = document.querySelectorAll('.status-btn');
        const statusInput = document.getElementById('statusInput');
        const duePaidSection = document.getElementById('duePaidSection');
        const expenseDateSection = document.getElementById('expenseDateSection');
        const statusWarning = document.getElementById('statusWarning');

        function toggleFields(status) {
            duePaidSection.style.display = (status === 'lunas') ? 'none' : '';
            expenseDateSection.style.display = (status === 'pending') ? 'none' : '';
        }

        segmentedButtons.forEach(button => {
            button.addEventListener('click', function() {
                if (this.disabled) return; // Prevent any changes if disabled
                segmentedButtons.forEach(btn => btn.classList.remove('active', 'btn-primary',
                    'text-white'));
                this.classList.add('active', 'btn-primary', 'text-white');

                const selectedStatus = this.dataset.status;
                statusInput.value = selectedStatus;
                toggleFields(selectedStatus);
                statusWarning.style.display = selectedStatus ? 'none' : 'block';
            });
        });

        toggleFields(statusInput.value);
        if (!statusInput.value) {
            statusWarning.style.display = 'block';
        }
    });
</script>
