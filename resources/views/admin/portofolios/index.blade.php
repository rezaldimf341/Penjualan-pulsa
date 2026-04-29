{{-- resources/views/admin/portfolios/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Manajemen Portofolio')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b flex justify-between items-center">
        <h2 class="text-xl font-semibold">Daftar Layanan</h2>
        <a href="{{ route('admin.portfolios.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
            <i class="fas fa-plus mr-2"></i>Tambah Layanan
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left">Gambar</th>
                    <th class="px-6 py-3 text-left">Judul</th>
                    <th class="px-6 py-3 text-left">Deskripsi</th>
                    <th class="px-6 py-3 text-left">Harga</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($portfolios as $item)
                <tr class="border-b">
                    <td class="px-6 py-4">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" class="w-12 h-12 object-cover rounded">
                        @else
                            <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center">
                                <i class="fas fa-image text-gray-400"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4">{{ $item->title }}</td>
                    <td class="px-6 py-4">{{ Str::limit($item->description, 50) }}</td>
                    <td class="px-6 py-4">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <form action="{{ route('admin.portfolios.toggle', $item) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-2 py-1 rounded text-sm {{ $item->is_active ? 'bg-green-500 text-white' : 'bg-gray-400 text-white' }}">
                                {{ $item->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.portfolios.edit', $item) }}" class="text-blue-600 hover:text-blue-800 mr-3">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.portfolios.destroy', $item) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Yakin hapus?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection