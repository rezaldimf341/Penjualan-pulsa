@extends('layouts.admin')

@section('breadcrumb', 'Persetujuan Member')

@section('content')
<h1 class="page-title">👥 Persetujuan Member Baru</h1>

<!-- Stats -->
<div class="stats-grid" style="margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-hourglass-half"></i></div>
        <div class="stat-info">
            <h4>{{ $pendingCount }}</h4>
            <p>Menunggu</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <h4>{{ $approvedCount }}</h4>
            <p>Disetujui</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <h4>{{ $totalCount }}</h4>
            <p>Total Member</p>
        </div>
    </div>
</div>

<!-- Filter Tabs -->
<div class="card" style="margin-bottom:20px;">
    <div style="display:flex;gap:8px;padding:12px 20px;border-bottom:1px solid var(--gray-light);overflow-x:auto;">
        <a href="{{ route('admin.members.index', ['status' => 'all']) }}" 
           class="btn {{ request('status') == 'all' || !request('status') ? 'btn-primary' : 'btn-outline' }}">
            Semua
        </a>
        <a href="{{ route('admin.members.index', ['status' => 'pending']) }}" 
           class="btn {{ request('status') == 'pending' ? 'btn-warning' : 'btn-outline' }}">
            ⏳ Pending ({{ $pendingCount }})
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
                    <th><input type="checkbox" id="selectAll" onchange="toggleAll(this)"></th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>KTP/ID</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr data-name="{{ strtolower($member->name) }}" data-email="{{ strtolower($member->email) }}">
                    <td><input type="checkbox" name="members[]" value="{{ $member->id }}" class="member-checkbox"></td>
                    <td>
                        <strong>{{ $member->name }}</strong>
                        @if($member->notes)
                            <br><small style="color:var(--gray);">{{ Str::limit($member->notes, 30) }}</small>
                        @endif
                    </td>
                    <td>{{ $member->email }}</td>
                    <td>{{ $member->phone }}</td>
                    <td>
                        @if($member->id_document)
                            <a href="{{ asset('storage/' . $member->id_document) }}" target="_blank" 
                               style="color:var(--primary);text-decoration:none;">
                                <i class="fas fa-file-alt"></i> Lihat
                            </a>
                        @else
                            <span style="color:var(--gray);">-</span>
                        @endif
                    </td>
                    <td>{{ $member->created_at->format('d/m/Y') }}</td>
                    <td>
                        <span class="status-badge 
                            {{ $member->status === 'pending' ? 'status-pending' : 
                               ($member->status === 'approved' ? 'status-approved' : 'status-rejected') }}">
                            {{ ucfirst($member->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="action-btns">
                            @if($member->status === 'pending')
                                <form action="{{ route('admin.members.approve', $member) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="action-btn approve" title="Approve & Aktifkan">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.members.reject', $member) }}" method="POST">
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
                <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--gray);">
                    <i class="fas fa-user-slash" style="font-size:2rem;margin-bottom:10px;display:block;"></i>
                    Tidak ada member ditemukan
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Bulk Actions -->
    @if($members->count() > 0 && request('status') == 'pending')
    <div style="padding:12px 20px;border-top:1px solid var(--gray-light);display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
        <span style="font-size:0.9rem;color:var(--gray);">Pilih:</span>
        <button type="button" class="btn btn-success btn-sm" onclick="bulkAction('approve')">
            <i class="fas fa-check"></i> Approve Terpilih
        </button>
        <button type="button" class="btn btn-danger btn-sm" onclick="bulkAction('reject')">
            <i class="fas fa-times"></i> Tolak Terpilih
        </button>
        <span id="selectedCount" style="font-size:0.9rem;color:var(--primary);display:none;">
            <strong><span id="count">0</span></strong> dipilih
        </span>
    </div>
    @endif
</div>

<!-- Pagination -->
@if($members->hasPages())
<div style="display:flex;justify-content:center;">
    {{ $members->withQueryString()->links() }}
</div>
@endif

<!-- Member Detail Modal -->
<div class="modal" id="memberDetailModal">
    <div class="modal-content" style="max-width:600px;">
        <div class="modal-header">
            <h4 class="modal-title">📋 Detail Member</h4>
            <button class="modal-close" onclick="closeModal('memberDetailModal')">&times;</button>
        </div>
        <div class="modal-body" id="memberDetailContent">
            <!-- Loaded via AJAX -->
            <div style="text-align:center;padding:30px;">
                <i class="fas fa-spinner fa-spin" style="font-size:2rem;color:var(--primary);"></i>
                <p style="margin-top:10px;">Memuat detail...</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Search functionality
function searchMembers() {
    const query = document.getElementById('searchMember').value.toLowerCase();
    document.querySelectorAll('#membersTable tbody tr').forEach(row => {
        const name = row.dataset.name;
        const email = row.dataset.email;
        row.style.display = (name?.includes(query) || email?.includes(query)) ? '' : 'none';
    });
}

// Select all checkboxes
function toggleAll(source) {
    document.querySelectorAll('.member-checkbox').forEach(cb => cb.checked = source.checked);
    updateSelectedCount();
}

// Update selected count
document.querySelectorAll('.member-checkbox')?.forEach(cb => {
    cb.addEventListener('change', updateSelectedCount);
});

function updateSelectedCount() {
    const count = document.querySelectorAll('.member-checkbox:checked').length;
    const el = document.getElementById('selectedCount');
    const countEl = document.getElementById('count');
    if(el && countEl) {
        el.style.display = count > 0 ? 'inline' : 'none';
        countEl.textContent = count;
    }
}

// Bulk action
function bulkAction(action) {
    const selected = document.querySelectorAll('.member-checkbox:checked');
    if(selected.length === 0) {
        alert('Pilih member terlebih dahulu');
        return;
    }
    
    const message = action === 'approve' 
        ? `Approve ${selected.length} member?` 
        : `Tolak ${selected.length} member?`;
    
    if(!confirm(message)) return;
    
    const ids = Array.from(selected).map(cb => cb.value);
    
    // Submit via form
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/members/bulk-${action}`;
    form.innerHTML = `
        @csrf
        @method('PATCH')
        ${ids.map(id => `<input type="hidden" name="ids[]" value="${id}">`).join('')}
    `;
    document.body.appendChild(form);
    form.submit();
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
                    <div><strong>No. HP:</strong> ${data.phone}</div>
                    <div><strong>Status:</strong> 
                        <span class="status-badge status-${data.status}">${data.status}</span>
                    </div>
                    <div><strong>Tanggal Daftar:</strong> ${data.created_at}</div>
                    ${data.notes ? `<div><strong>Catatan:</strong><br>${data.notes}</div>` : ''}
                    ${data.id_document ? `
                        <div>
                            <strong>Dokumen:</strong><br>
                            <a href="${data.id_document}" target="_blank" style="color:var(--primary);">
                                <i class="fas fa-external-link-alt"></i> Buka Dokumen
                            </a>
                        </div>
                    ` : ''}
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

// Close modal reset
document.querySelector('#memberDetailModal .modal-close')?.addEventListener('click', () => {
    document.getElementById('memberDetailContent').innerHTML = '';
});
</script>
@endpush
@endsection