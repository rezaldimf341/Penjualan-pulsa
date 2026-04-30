@extends('layouts.admin')

@section('breadcrumb', 'Manajemen Harga')

@section('content')
<h1 class="page-title">💰 Manajemen Harga</h1>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Harga</h3>
        <div class="card-actions">
            <button class="btn btn-primary" onclick="openModal('addPriceModal')">
                <i class="fas fa-plus"></i> Tambah
            </button>
            <select class="form-control" style="width:auto;padding:8px 12px;" id="filterCategory" onchange="filterPrices()">
                <option value="">Semua Kategori</option>
                <option value="telkomsel">Telkomsel</option>
                <option value="xl">XL/Axiata</option>
                <option value="indosat">Indosat</option>
                <option value="tri">Tri</option>
                <option value="pln">Token PLN</option>
            </select>
        </div>
    </div>
    
    <div class="table-responsive">
        <table id="pricesTable">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Tipe</th>
                    <th>Nominal</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Update</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prices as $price)
                <tr data-category="{{ $price->category_slug }}">
                    <td><strong>{{ $price->category_name }}</strong></td>
                    <td>
                        <span style="padding:4px 10px;background:#e0e7ff;color:#3730a3;border-radius:6px;font-size:0.85rem;">
                            {{ ucfirst($price->type) }}
                        </span>
                    </td>
                    <td>Rp {{ number_format($price->nominal, 0, ',', '.') }}</td>
                    <td><strong>Rp {{ number_format($price->price, 0, ',', '.') }}</strong></td>
                    <td>
                        <span class="status-badge {{ $price->status === 'active' ? 'status-approved' : 'status-rejected' }}">
                            {{ $price->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td>{{ $price->updated_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="action-btns">
                            <button class="action-btn edit" title="Edit" 
                                    onclick='editPrice({{ json_encode($price) }})'>
                                <i class="fas fa-pen"></i>
                            </button>
                            <form action="{{ route('admin.prices.destroy', $price) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="button" class="action-btn reject" title="Hapus" 
                                        onclick="confirmDelete('{{ route('admin.prices.destroy', $price) }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--gray);">
                    <i class="fas fa-inbox" style="font-size:2rem;margin-bottom:10px;display:block;"></i>
                    Belum ada data harga. Klik "Tambah" untuk memulai.
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Price Modal -->
<div class="modal" id="addPriceModal">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="modalTitle">➕ Tambah Harga Baru</h4>
            <button class="modal-close" onclick="closeModal('addPriceModal')">&times;</button>
        </div>
        <form id="priceForm" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="id" id="priceId">
            
            <div class="modal-body">
                <div class="form-group">
                    <label>Kategori *</label>
                    <select name="category_id" id="categoryId" class="form-control" required>
                        <option value="">Pilih Kategori</option>
                        <option value="1" data-slug="telkomsel">Telkomsel</option>
                        <option value="2" data-slug="xl">XL/Axiata</option>
                        <option value="3" data-slug="indosat">Indosat Ooredoo</option>
                        <option value="4" data-slug="tri">Tri</option>
                        <option value="5" data-slug="pln">Token PLN</option>
                        <option value="6" data-slug="emoney">E-Money</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Tipe *</label>
                    <select name="type" id="priceType" class="form-control" required>
                        <option value="pulsa">Pulsa Reguler</option>
                        <option value="data">Paket Data</option>
                        <option value="token">Token PLN</option>
                        <option value="emoney">E-Money</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Nominal (Rp) *</label>
                    <input type="number" name="nominal" id="priceNominal" class="form-control" 
                           placeholder="Contoh: 10000" required min="1000">
                </div>
                
                <div class="form-group">
                    <label>Harga Jual (Rp) *</label>
                    <input type="number" name="price" id="priceValue" class="form-control" 
                           placeholder="Contoh: 10900" required min="1000">
                </div>
                
                <div class="form-group">
                    <label>Keuntungan</label>
                    <input type="text" id="profitDisplay" class="form-control" 
                           value="Rp 0" readonly style="background:#f1f5f9;font-weight:600;">
                </div>
                
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="priceStatus" class="form-control">
                        <option value="active">✅ Aktif</option>
                        <option value="inactive">⏸️ Nonaktif</option>
                    </select>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('addPriceModal')">Batal</button>
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Calculate profit preview
document.getElementById('priceNominal')?.addEventListener('input', calculateProfit);
document.getElementById('priceValue')?.addEventListener('input', calculateProfit);

function calculateProfit() {
    const nominal = parseInt(document.getElementById('priceNominal')?.value) || 0;
    const price = parseInt(document.getElementById('priceValue')?.value) || 0;
    const profit = price - nominal;
    const profitEl = document.getElementById('profitDisplay');
    if(profitEl) {
        profitEl.value = `Rp ${profit.toLocaleString('id-ID')} ${profit >= 0 ? '✓' : '⚠️'}`;
        profitEl.style.color = profit >= 0 ? '#166534' : '#991b1b';
    }
}

// Edit Price
function editPrice(price) {
    document.getElementById('modalTitle').textContent = '✏️ Edit Harga';
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('priceId').value = price.id;
    document.getElementById('categoryId').value = price.category_id;
    document.getElementById('priceType').value = price.type;
    document.getElementById('priceNominal').value = price.nominal;
    document.getElementById('priceValue').value = price.price;
    document.getElementById('priceStatus').value = price.status;
    document.getElementById('priceForm').action = `/admin/prices/${price.id}`;
    
    calculateProfit();
    openModal('addPriceModal');
}

// Reset modal for add
function resetModal() {
    document.getElementById('modalTitle').textContent = '➕ Tambah Harga Baru';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('priceId').value = '';
    document.getElementById('priceForm').reset();
    document.getElementById('priceForm').action = '{{ route("admin.prices.store") }}';
    document.getElementById('profitDisplay').value = 'Rp 0';
}

// Filter by category
function filterPrices() {
    const filter = document.getElementById('filterCategory').value;
    document.querySelectorAll('#pricesTable tbody tr').forEach(row => {
        const cat = row.dataset.category;
        row.style.display = !filter || cat === filter ? '' : 'none';
    });
}

// Close modal reset
document.querySelector('#addPriceModal .modal-close')?.addEventListener('click', resetModal);
</script>
@endpush
@endsection