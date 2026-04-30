@extends('layouts.admin')

@section('breadcrumb', 'Portofolio')

@section('content')
<h1 class="page-title">🖼️ Portofolio</h1>

{{-- Alert --}}
@if(session('success'))
    <div class="alert alert-success" style="background:#f0fdf4;color:#166534;padding:12px;border-radius:8px;margin-bottom:20px;">
        {{ session('success') }}
    </div>
@endif

{{-- Table --}}
<div class="card">
    <div style="padding:16px 20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
        <h3 class="card-title" style="margin:0;">Daftar Portofolio</h3>
        <a href="{{ route('admin.portfolios.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Baru
        </a>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($portfolios as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>
                        <strong>{{ $item->title ?? '-' }}</strong>
                        @if(isset($item->description))
                            <br><small style="color:var(--gray);">{{ Str::limit($item->description, 50) }}</small>
                        @endif
                    </td>
                    <td>{{ $item->price ? 'Rp '.number_format($item->price,0,',','.') : '-' }}</td>
                    <td>
                        <span class="status-badge {{ $item->is_active ? 'status-approved' : 'status-rejected' }}">
                            {{ $item->is_active ? '✅ Aktif' : '⏸️ Draft' }}
                        </span>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('admin.portfolios.edit', $item) }}" class="action-btn edit" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <form action="{{ route('admin.portfolios.destroy', $item) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="button" class="action-btn reject" title="Hapus" 
                                        onclick="if(confirm('Hapus ini?')){this.closest('form').submit()}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:30px;color:var(--gray);">
                        Belum ada data portofolio.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Pagination --}}
    @if($portfolios->hasPages())
    <div style="padding:16px 20px;border-top:1px solid var(--gray-light);">
        {{ $portfolios->links() }}
    </div>
    @endif
</div>
@endsection