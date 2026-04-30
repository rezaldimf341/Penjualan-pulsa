@extends('layouts.admin')

@section('breadcrumb', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title">📊 Dashboard</h1>
    <span class="text-muted">{{ now()->format('d M Y') }}</span>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <h4>{{ $stats['total_members'] ?? 0 }}</h4>
            <p>Total Member</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-hourglass-half"></i></div>
        <div class="stat-info">
            <h4>{{ $stats['pending_members'] ?? 0 }}</h4>
            <p>Menunggu Persetujuan</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-tag"></i></div>
        <div class="stat-info">
            <h4>{{ $stats['active_prices'] ?? 0 }}</h4>
            <p>Harga Aktif</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-chart-line"></i></div>
        <div class="stat-info">
            <h4>{{ $stats['total_prices'] ?? 0 }}</h4>
            <p>Total Produk</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">⚡ Aksi Cepat</h3>
    </div>
    <div style="padding:20px; display:flex; gap:12px; flex-wrap:wrap;">
        <a href="{{ route('admin.prices.index') }}" class="btn btn-primary">
            <i class="fas fa-tag"></i> Kelola Harga
        </a>
        <a href="{{ route('admin.members.index') }}" class="btn btn-warning">
            <i class="fas fa-users"></i> Persetujuan Member
        </a>
        <a href="{{ route('admin.portfolios.index') }}" class="btn btn-success">
            <i class="fas fa-images"></i> Portofolio
        </a>
        <a href="/" target="_blank" class="btn btn-outline">
            <i class="fas fa-external-link-alt"></i> Lihat Website
        </a>
    </div>
</div>

<!-- Pending Members -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">⏳ Member Menunggu Persetujuan</h3>
        <a href="{{ route('admin.members.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    @if(isset($pendingMembers) && $pendingMembers->count() > 0)
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingMembers as $member)
                <tr>
                    <td><strong>{{ $member->name }}</strong></td>
                    <td>{{ $member->email }}</td>
                    <td>{{ $member->phone }}</td>
                    <td>{{ $member->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="action-btns">
                            <form action="{{ route('admin.members.approve', $member) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="action-btn approve" title="Approve">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            <button class="action-btn edit" title="Detail" onclick="alert('Fitur detail member')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p style="padding:20px; text-align:center; color:var(--gray);">
        🎉 Tidak ada member yang menunggu persetujuan
    </p>
    @endif
</div>
@endsection