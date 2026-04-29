{{-- resources/views/admin/social/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Social Media Links')

@section('content')
<div class="grid md:grid-cols-2 gap-6">
    {{-- Form Tambah --}}
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Tambah Social Media</h3>
        <form action="{{ route('admin.social.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <input type="text" name="platform" placeholder="Platform (WhatsApp, Instagram, Facebook)" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-3">
                <input type="url" name="url" placeholder="URL" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-3">
                <input type="text" name="icon" placeholder="Icon class (opsional)" class="w-full border rounded px-3 py-2">
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Tambah</button>
        </form>
    </div>

    {{-- Daftar Social Media --}}
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Daftar Social Media</h3>
        <div class="space-y-3">
            @foreach($socialLinks as $social)
            <div class="border rounded p-3">
                <form action="{{ route('admin.social.update', $social) }}" method="POST" class="space-y-2">
                    @csrf
                    @method('PUT')
                    <div class="flex justify-between items-center">
                        <strong>{{ $social->platform }}</strong>
                        <div>
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="is_active" value="1" {{ $social->is_active ? 'checked' : '' }}>
                                <span class="ml-2 text-sm">Active</span>
                            </label>
                        </div>
                    </div>
                    <input type="url" name="url" value="{{ $social->url }}" class="w-full border rounded px-2 py-1 text-sm">
                    <div class="flex justify-end gap-2">
                        <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded text-sm">Update</button>
                        <form action="{{ route('admin.social.destroy', $social) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </div>
                </form>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection