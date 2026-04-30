{{-- resources/views/admin/portfolios/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Tambah Layanan')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <form action="{{ route('admin.portfolios.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Judul Layanan</label>
            <input type="text" name="title" class="w-full border rounded px-3 py-2" required>
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Deskripsi</label>
            <textarea name="description" rows="4" class="w-full border rounded px-3 py-2" required></textarea>
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Harga (opsional)</label>
            <input type="number" name="price" class="w-full border rounded px-3 py-2">
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Gambar</label>
            <input type="file" name="image" accept="image/*" class="w-full border rounded px-3 py-2">
        </div>
        
        <div class="flex justify-end">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection