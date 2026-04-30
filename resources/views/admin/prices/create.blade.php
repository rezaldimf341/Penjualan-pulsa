@extends('layouts.admin')

@section('breadcrumb', 'Manajemen Harga > Tambah')

@section('content')
<h1 class="page-title">➕ Tambah Harga Baru</h1>

<div class="card" style="max-width:600px;">
    <form action="{{ route('admin.prices.store') }}" method="POST">
        @csrf
        <div class="card-body" style="display:grid;gap:16px;">
            
            <div class="form-group">
                <label>Kategori *</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Pilih Kategori</option>
                    @foreach(\App\Models\PriceCategory::all() as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id')==$cat->id?'selected':'' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <small style="color:var(--danger);">{{ $message }}</small> @enderror
            </div>
            
            <div class="form-group">
                <label>Tipe *</label>
                <select name="type" class="form-control" required>
                    <option value="pulsa" {{ old('type')=='pulsa'?'selected':'' }}>Pulsa Reguler</option>
                    <option value="data" {{ old('type')=='data'?'selected':'' }}>Paket Data</option>
                    <option value="token" {{ old('type')=='token'?'selected':'' }}>Token PLN</option>
                    <option value="emoney" {{ old('type')=='emoney'?'selected':'' }}>E-Money</option>
                </select>
                @error('type') <small style="color:var(--danger);">{{ $message }}</small> @enderror
            </div>
            
            <div class="form-group">
                <label>Nominal (Rp) *</label>
                <input type="number" name="nominal" class="form-control" 
                       placeholder="Contoh: 10000" value="{{ old('nominal') }}" required min="1000">
                @error('nominal') <small style="color:var(--danger);">{{ $message }}</small> @enderror
            </div>
            
            <div class="form-group">
                <label>Harga Jual (Rp) *</label>
                <input type="number" name="price" class="form-control" 
                       placeholder="Contoh: 10900" value="{{ old('price') }}" required min="1000">
                @error('price') <small style="color:var(--danger);">{{ $message }}</small> @enderror
            </div>
            
            <div class="form-group">
                <label>Estimasi Keuntungan</label>
                <input type="text" id="profitDisplay" class="form-control" 
                       value="Rp 0" readonly style="background:var(--light);font-weight:600;">
                <small style="color:var(--gray);">Harga Jual - Nominal</small>
            </div>
            
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="active" {{ old('status')=='active'?'selected':'' }}>✅ Aktif</option>
                    <option value="inactive" {{ old('status')=='inactive'?'selected':'' }}>⏸️ Nonaktif</option>
                </select>
            </div>
            
        </div>
        <div class="card-footer" style="display:flex;gap:10px;justify-content:flex-end;">
            <a href="{{ route('admin.prices.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">💾 Simpan</button>
        </div>
    </form>
</div>

<script>
// Calculate profit preview
document.querySelector('[name="nominal"]')?.addEventListener('input', calcProfit);
document.querySelector('[name="price"]')?.addEventListener('input', calcProfit);

function calcProfit() {
    const nominal = parseInt(document.querySelector('[name="nominal"]')?.value) || 0;
    const price = parseInt(document.querySelector('[name="price"]')?.value) || 0;
    const profit = price - nominal;
    const el = document.getElementById('profitDisplay');
    if (el) {
        el.value = `Rp ${Math.abs(profit).toLocaleString('id-ID')} ${profit >= 0 ? '✓' : '⚠️'}`;
        el.style.color = profit >= 0 ? '#166534' : '#991b1b';
    }
}
</script>
@endsection