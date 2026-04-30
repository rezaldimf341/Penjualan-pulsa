@extends('layouts.admin')

@section('breadcrumb', 'Manajemen Harga')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title">💰 Manajemen Harga</h1>
    <a href="{{ route('admin.prices.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Harga
    </a>
</div>

<!-- Filter & Search -->
<div class="card mb-4">
    <div class="card-body" style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
        <form method="GET" style="display:flex; gap:10px; flex:1;">
            <select name="category" class="form-control" style="width:auto;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                <option value="telkomsel" {{ request('category')=='telkomsel'?'selected':'' }}>Telkomsel</option>
                <option value="xl" {{ request('category')=='xl'?'selected':'' }}>XL/Axiata</option>
                <option value="indosat" {{ request('category')=='indosat'?'selected':'' }}>Indosat</option>
                <option value="tri" {{ request('category')=='tri'?'selected':'' }}>Tri</option>
                <option value="pln" {{ request('category')=='pln'?'selected':'' }}>Token PLN</option>
                <option value="emoney" {{ request('category')=='emoney'?'selected':'' }}>E-Money</option>
            </select>
            <select name="type" class="form-control" style="width:auto;" onchange="this.form.submit()">
                <option value="">Semua Tipe</option>
                <option value="pulsa" {{ request('type')=='pulsa'?'selected':'' }}>Pulsa</option>
                <option value="data" {{ request('type')=='data'?'selected':'' }}>Paket Data</option>
                <option value="token" {{ request('type')=='token'?'selected':'' }}>Token PLN</option>
                <option value="emoney" {{ request('type')=='emoney'?'selected':'' }}>E-Money</option>
            </select>
            <input type="text" name="search" class="form-control" placeholder="🔍 Cari..." 
                   value="{{ request('search') }}" style="min-width:200px;">
            <button type="submit" class="btn btn-outline">Filter</button>
            @if(request()->anyFilled(['category','type','search']))
                <a href="{{ route('admin.prices.index') }}" class="btn btn-outline">Reset</a>
            @endif
        </form>
    </div>
</div>

<!-- Alert Messages -->
@if(session('success'))
    <div class="alert alert-success" style="background:#f0fdf4;color:#166534;padding:12px;border-radius:8px;margin-bottom:20px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-error" style="background:#fef2f2;color:#991b1b;padding:12px;border-radius:8px;margin-bottom:20px;">
        {{ session('error') }}
    </div>
@endif

<!-- Prices Table -->
<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Tipe</th>
                    <th>Nominal</th>
                    <th>Harga Jual</th>
                    <th>Keuntungan</th>
                    <th>Status</th>
                    <th>Update</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prices as $price)
                <tr>
                    <td>
                        <strong>{{ $price->category_name }}</strong>
                        <br><small style="color:var(--gray);">{{ ucfirst($price->category_slug) }}</small>
                    </td>
                    <td>
                        <span style="padding:4px 10px;background:#e0e7ff;color:#3730a3;border-radius:6px;font-size:0.85rem;">
                            {{ ucfirst($price->type) }}
                        </span>
                    </td>
                    <td>Rp {{ number_format($price->nominal, 0, ',', '.') }}</td>
                    <td><strong>Rp {{ number_format($price->price, 0, ',', '.') }}</strong></td>
                    <td>
                        @php $profit = $price->price - $price->nominal; @endphp
                        <span style="color:{{ $profit >= 0 ? '#166534' : '#991b1b' }};font-weight:600;">
                            Rp {{ number_format(abs($profit), 0, ',', '.') }}
                            {{ $profit >= 0 ? '✓' : '⚠️' }}
                        </span>
                    </td>
                    <td>
                        <span class="status-badge {{ $price->status === 'active' ? 'status-approved' : 'status-rejected' }}">
                            {{ $price->status === 'active' ? '✅ Aktif' : '⏸️ Nonaktif' }}
                        </span>
                    </td>
                    <td>{{ $price->updated_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('admin.prices.edit', $price) }}" class="action-btn edit" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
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
                <tr>
                    <td colspan="8" style="text-align:center;padding:40px;color:var(--gray);">
                        <i class="fas fa-inbox" style="font-size:2rem;margin-bottom:10px;display:block;"></i>
                        Belum ada data harga.
                        <br>
                        <a href="{{ route('admin.prices.create') }}" class="btn btn-primary" style="margin-top:10px;">
                            <i class="fas fa-plus"></i> Tambah Harga Pertama
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($prices->hasPages())
    <div style="padding:16px 20px;border-top:1px solid var(--gray-light);">
        {{ $prices->withQueryString()->links() }}
    </div>
    @endif
</div>

<!-- Confirm Delete Script -->
<script>
function confirmDelete(url) {
    if (confirm('Yakin ingin menghapus harga ini?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        form.innerHTML = `@csrf @method('DELETE')`;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection