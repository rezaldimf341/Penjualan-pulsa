@extends('layouts.admin')

@section('breadcrumb', 'Persetujuan Member')

@section('content')
<h1 class="page-title">👥 Persetujuan Member Baru</h1>

<!-- Stats Cards -->
<div class="stats-grid" style="margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-hourglass-half"></i></div>
        <div class="stat-info">
            <h4>{{ $pendingCount ?? 0 }}</h4>
            <p>Menunggu Persetujuan</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <h4>{{ $approvedCount ?? 0 }}</h4>
            <p>Sudah Disetujui</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <h4>{{ $totalCount ?? 0 }}</h4>
            <p>Total Member</p>
        </div>
    </div>
</div>

<!-- Filter Tabs -->
<div class="card" style="margin-bottom:20px;">
    <div style="display:flex;gap:8px;padding:12px 20px;border-bottom:1px solid var(--gray-light);overflow-x:auto;flex-wrap:wrap;">
        <a href="{{ route('admin.members.index', ['status' => 'all']) }}" 
           class="btn {{ request('status') == 'all' || !request('status') ? 'btn-primary' : 'btn-outline' }}">
            Semua
        </a>
        <a href="{{ route('admin.members.index', ['status' => 'pending']) }}" 
           class="btn {{ request('status') == 'pending' ? 'btn-warning' : 'btn-outline' }}">
            ⏳ Pending ({{ $pendingCount ?? 0 }})
        </a>
        <a href="{{ route('admin.members.index', ['status' => 'approved']) }}" 
           class="btn {{ request('status') == 'approved' ? 'btn-success' : 'btn-outline' }}">
            ✅ Approved
        </a>
        <a href="{{ route('admin.members.index', ['status' => 'rejected']) }}" 
           class="btn {{ request('status') == 'rejected' ? 'btn-danger' : 'btn-outline' }}">
            ❌ Rejected
        </a>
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

<!-- Members Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Member</h3>
        <div class="card-actions">
            <input type="text" id="searchMember" class="form-control" 
                   placeholder="🔍 Cari nama/email..." 
                   style="width:200px;padding:8px 12px;" onkeyup="searchMembers()">
        </div>
    </div>
    
    <div class="table-responsive">
        <table id="membersTable">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members ?? [] as $member)
                <tr data-name="{{ strtolower($member->name) }}" data-email="{{ strtolower($member->email) }}">
                    <td><strong>{{ $member->name }}</strong></td>
                    <td>{{ $member->email }}</td>
                    <td>{{ $member->phone ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($member->created_at)->format('d M Y') }}</td>
                    <td>
                        <span class="status-badge {{ 
                            $member->status === 'pending' ? 'status-pending' : 
                            ($member->status === 'approved' ? 'status-approved' : 'status-rejected') 
                        }}">
                            {{ ucfirst($member->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="action-btns">
                            @if($member->status === 'pending')
                                <form action="{{ route('admin.members.approve', $member) }}" method="POST" style="display:inline;">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="action-btn approve" title="Approve">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.members.reject', $member) }}" method="POST" style="display:inline;">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="action-btn reject" title="Tolak" 
                                            onclick="return confirm('Tolak pendaftaran {{ $member->name }}?')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            @endif
                            <button class="action-btn edit" title="Lihat Detail" 
                                    onclick="viewMemberDetail({{ $member->id }})">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:40px;color:var(--gray);">
                        <i class="fas fa-user-slash" style="font-size:2rem;margin-bottom:10px;display:block;"></i>
                        Tidak ada member ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if(isset($members) && method_exists($members, 'hasPages') && $members->hasPages())
    <div style="padding:16px 20px;border-top:1px solid var(--gray-light);">
        {{ $members->withQueryString()->links() }}
    </div>
    @endif
</div>

<!-- Member Detail Modal -->
<div class="modal" id="memberDetailModal">
    <div class="modal-content" style="max-width:500px;">
        <div class="modal-header">
            <h4 class="modal-title">📋 Detail Member</h4>
            <button class="modal-close" onclick="closeModal('memberDetailModal')">&times;</button>
        </div>
        <div class="modal-body" id="memberDetailContent">
            <div style="text-align:center;padding:30px;">
                <i class="fas fa-spinner fa-spin" style="font-size:2rem;color:var(--primary);"></i>
                <p style="margin-top:10px;">Memuat detail...</p>
            </div>
        </div>
    </div>
</div>

<script>
// Search functionality
function searchMembers() {
    const query = document.getElementById('searchMember').value.toLowerCase();
    document.querySelectorAll('#membersTable tbody tr').forEach(row => {
        const name = row.dataset.name || '';
        const email = row.dataset.email || '';
        row.style.display = (name.includes(query) || email.includes(query)) ? '' : 'none';
    });
}

// View member detail via AJAX
function viewMemberDetail(id) {
    openModal('memberDetailModal');
    
    fetch(`/admin/members/${id}/detail`)
        .then(res => res.json())
        .then(data => {
            document.getElementById('memberDetailContent').innerHTML = `
                <div style="display:grid;gap:12px;">
                    <div><strong>Nama:</strong> ${data.name}</div>
                    <div><strong>Email:</strong> ${data.email}</div>
                    <div><strong>No. HP:</strong> ${data.phone || '-'}</div>
                    <div><strong>Status:</strong> 
                        <span class="status-badge status-${data.status}">${data.status}</span>
                    </div>
                    <div><strong>Tanggal Daftar:</strong> ${data.created_at}</div>
                    ${data.notes ? `<div><strong>Catatan:</strong><br>${data.notes}</div>` : ''}
                </div>
                ${data.status === 'pending' ? `
                    <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end;">
                        <form action="/admin/members/${id}/approve" method="POST" style="display:inline;">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-success">✅ Approve</button>
                        </form>
                        <form action="/admin/members/${id}/reject" method="POST" style="display:inline;">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Tolak member ini?')">❌ Tolak</button>
                        </form>
                    </div>
                ` : ''}
            `;
        })
        .catch(err => {
            document.getElementById('memberDetailContent').innerHTML = 
                '<p style="color:var(--danger);text-align:center;">Gagal memuat detail</p>';
            console.error(err);
        });
}

// Modal handlers (from layout)
function openModal(modalId) {
    document.getElementById(modalId).classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
    document.body.style.overflow = '';
}
document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal(modal.id);
        }
    });
});
</script>
@endsection