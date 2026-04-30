@extends('layouts.admin')

@section('breadcrumb', 'Manajemen Harga > Edit')

@section('content')
<h1 class="page-title">✏️ Edit Harga</h1>

<div class="card" style="max-width:600px;">
    <form action="{{ route('admin.prices.update', $price) }}" method="POST">
        @csrf @method('PUT')
        <div class="card-body" style="display:grid;gap:16px;">
            
            <div class="form-group">
                <label>Kategori *</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Pilih Kategori</option>
                    @foreach(\App\Models\PriceCategory::all() as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $price->category_id)==$cat->id?'selected':'' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label>Tipe *</label>
                <select name="type" class="form-control" required>
                    <option value="pulsa" {{ old('type', $price->type)=='pulsa'?'selected':'' }}>Pulsa Reguler</option>
                    <option value="data" {{ old('type', $price->type)=='data'?'selected':'' }}>Paket Data</option>
                    <option value="token" {{ old('type', $price->type)=='token'?'selected':'' }}>Token PLN</option>
                    <option value="emoney" {{ old('type', $price->type)=='emoney'?'selected':'' }}>E-Money</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Nominal (Rp) *</label>
                <input type="number" name="nominal" class="form-control" 
                       value="{{ old('nominal', $price->nominal) }}" required min="1000">
            </div>
            
            <div class="form-group">
                <label>Harga Jual (Rp) *</label>
                <input type="number" name="price" class="form-control" 
                       value="{{ old('price', $price->price) }}" required min="1000">
            </div>
            
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="active" {{ old('status', $price->status)=='active'?'selected':'' }}>✅ Aktif</option>
                    <option value="inactive" {{ old('status', $price->status)=='inactive'?'selected':'' }}>⏸️ Nonaktif</option>
                </select>
            </div>
            
        </div>
        <div class="card-footer" style="display:flex;gap:10px;justify-content:flex-end;">
            <a href="{{ route('admin.prices.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">💾 Update</button>
        </div>
    </form>
</div>
@endsection