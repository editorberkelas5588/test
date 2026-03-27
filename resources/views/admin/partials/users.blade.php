<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div>
        <h2 style="font-size:20px;font-weight:700;color:#0f172a;">Kelola User</h2>
        <p style="color:#64748b;font-size:13px;margin-top:2px;">Total {{ $users->total() }} akun terdaftar</p>
    </div>
    <button onclick="showUserModal()"
        style="background:#1d4ed8;color:white;border:none;padding:9px 18px;border-radius:8px;font-size:13px;font-weight:500;cursor:pointer;">
        + Tambah User
    </button>
</div>

<!-- Tabel -->
<div style="background:white;border-radius:12px;border:1px solid #f1f5f9;overflow:hidden;">
    <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
            <tr style="background:#f8fafc;">
                <th style="padding:12px 20px;text-align:left;font-weight:500;color:#64748b;">Nama</th>
                <th style="padding:12px 20px;text-align:left;font-weight:500;color:#64748b;">Email</th>
                <th style="padding:12px 20px;text-align:left;font-weight:500;color:#64748b;">Role</th>
                <th style="padding:12px 20px;text-align:left;font-weight:500;color:#64748b;">Bergabung</th>
                <th style="padding:12px 20px;text-align:right;font-weight:500;color:#64748b;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr style="border-top:1px solid #f8fafc;" id="user-row-{{ $user->id }}">
                <td style="padding:13px 20px;font-weight:500;color:#0f172a;">{{ $user->name }}</td>
                <td style="padding:13px 20px;color:#64748b;">{{ $user->email }}</td>
                <td style="padding:13px 20px;">
                    <span style="padding:2px 10px;border-radius:20px;font-size:11px;font-weight:600;
                        {{ $user->role === 'admin' ? 'background:#fee2e2;color:#dc2626;' : 'background:#dbeafe;color:#2563eb;' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>
                <td style="padding:13px 20px;color:#94a3b8;">{{ $user->created_at->format('d M Y') }}</td>
                <td style="padding:13px 20px;text-align:right;">
                    <button onclick='showUserModal({
                            id: {{ $user->id }},
                            name: {{ json_encode($user->name) }},
                            email: {{ json_encode($user->email) }},
                            role: {{ json_encode($user->role) }}
                        })'
                        style="color:#2563eb;background:none;border:none;cursor:pointer;font-size:13px;font-weight:500;margin-right:12px;">
                        Edit
                    </button>
                    @if($user->id !== auth()->id())
                    <button onclick="deleteUser({{ $user->id }}, {{ json_encode($user->name) }})"
                        style="color:#dc2626;background:none;border:none;cursor:pointer;font-size:13px;font-weight:500;">
                        Hapus
                    </button>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($users->hasPages())
    <div style="padding:14px 20px;border-top:1px solid #f8fafc;display:flex;gap:6px;align-items:center;">
        @if($users->onFirstPage())
            <span style="padding:5px 12px;border-radius:6px;font-size:12px;color:#cbd5e1;">← Prev</span>
        @else
            <button onclick="loadUsersPage({{ $users->currentPage() - 1 }})"
                style="padding:5px 12px;border-radius:6px;font-size:12px;background:#f1f5f9;border:none;cursor:pointer;color:#475569;">← Prev</button>
        @endif

        @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
            <button onclick="loadUsersPage({{ $page }})"
                style="padding:5px 10px;border-radius:6px;font-size:12px;border:none;cursor:pointer;
                {{ $page == $users->currentPage() ? 'background:#1d4ed8;color:white;' : 'background:#f1f5f9;color:#475569;' }}">
                {{ $page }}
            </button>
        @endforeach

        @if($users->hasMorePages())
            <button onclick="loadUsersPage({{ $users->currentPage() + 1 }})"
                style="padding:5px 12px;border-radius:6px;font-size:12px;background:#f1f5f9;border:none;cursor:pointer;color:#475569;">Next →</button>
        @else
            <span style="padding:5px 12px;border-radius:6px;font-size:12px;color:#cbd5e1;">Next →</span>
        @endif
    </div>
    @endif
</div>

<!-- Modal Tambah/Edit User -->
<div id="user-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:100;align-items:center;justify-content:center;">
    <div style="background:white;border-radius:14px;padding:28px;width:420px;max-width:90vw;box-shadow:0 20px 60px rgba(0,0,0,0.2);">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h3 id="modal-title" style="font-size:16px;font-weight:700;color:#0f172a;">Tambah User</h3>
            <button onclick="closeUserModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;">×</button>
        </div>

        <form id="user-form">
            @csrf
            <input type="hidden" id="user-id" name="_user_id" value="">
            <input type="hidden" id="form-method" name="_method" value="">

            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:12px;font-weight:500;color:#374151;margin-bottom:5px;">Nama</label>
                <input type="text" name="name" id="field-name" required
                    style="width:100%;padding:9px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;outline:none;box-sizing:border-box;">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:12px;font-weight:500;color:#374151;margin-bottom:5px;">Email</label>
                <input type="email" name="email" id="field-email" required
                    style="width:100%;padding:9px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;outline:none;box-sizing:border-box;">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:12px;font-weight:500;color:#374151;margin-bottom:5px;">
                    Password <span id="password-hint" style="color:#94a3b8;font-weight:400;"></span>
                </label>
                <input type="password" name="password" id="field-password"
                    style="width:100%;padding:9px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;outline:none;box-sizing:border-box;">
            </div>
            <div style="margin-bottom:14px;">
                <label style="display:block;font-size:12px;font-weight:500;color:#374151;margin-bottom:5px;">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="field-password-confirm"
                    style="width:100%;padding:9px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;outline:none;box-sizing:border-box;">
            </div>
            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:12px;font-weight:500;color:#374151;margin-bottom:5px;">Role</label>
                <select name="role" id="field-role"
                    style="width:100%;padding:9px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;outline:none;box-sizing:border-box;">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div id="form-errors" style="display:none;margin-bottom:14px;padding:10px 14px;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;font-size:12px;color:#dc2626;"></div>

            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <button type="button" onclick="closeUserModal()"
                    style="padding:9px 18px;border-radius:8px;border:1px solid #e5e7eb;background:white;font-size:13px;cursor:pointer;color:#374151;">
                    Batal
                </button>
                <button type="submit" id="submit-btn"
                    style="padding:9px 18px;border-radius:8px;background:#1d4ed8;color:white;border:none;font-size:13px;font-weight:500;cursor:pointer;">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showUserModal(user = null) {
    const modal = document.getElementById('user-modal');
    const form = document.getElementById('user-form');
    form.querySelectorAll('input:not([name="_method"]):not([name="_user_id"]), select').forEach(el => el.value = '');
    document.getElementById('form-errors').style.display = 'none';

    if (user) {
        document.getElementById('modal-title').textContent = 'Edit User';
        document.getElementById('user-id').value = user.id;
        document.getElementById('form-method').value = 'PUT';
        document.getElementById('field-name').value = user.name;
        document.getElementById('field-email').value = user.email;
        document.getElementById('field-role').value = user.role;
        document.getElementById('password-hint').textContent = '(kosongkan jika tidak diubah)';
        form.dataset.url = `/ajax/admin/users/${user.id}`;
    } else {
        document.getElementById('modal-title').textContent = 'Tambah User';
        document.getElementById('user-id').value = '';
        document.getElementById('form-method').value = '';
        document.getElementById('password-hint').textContent = '';
        document.getElementById('field-password').required = true;
        form.dataset.url = '/ajax/admin/users';
    }

    modal.style.display = 'flex';
}

function closeUserModal() {
    document.getElementById('user-modal').style.display = 'none';
}

function loadUsersPage(page) {
    const loading = document.getElementById('loading');
    loading.classList.add('show');

    fetch(`/ajax/admin/users?page=${page}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': CSRF_TOKEN }
    })
    .then(r => r.text())
    .then(html => {
        document.getElementById('page-content').innerHTML = html;
        loading.classList.remove('show');
    });
}

document.getElementById('user-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const url = this.dataset.url;
    const method = document.getElementById('form-method').value || 'POST';
    const formData = new FormData(this);
    if (method === 'PUT') formData.set('_method', 'PUT');

    document.getElementById('form-errors').style.display = 'none';
    document.getElementById('submit-btn').textContent = 'Menyimpan...';
    document.getElementById('submit-btn').disabled = true;

    fetch(url, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': CSRF_TOKEN,
        }
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('submit-btn').textContent = 'Simpan';
        document.getElementById('submit-btn').disabled = false;

        if (data.success) {
            closeUserModal();
            showToast(data.message, 'success');
            loadPage('admin.users', document.querySelector('[data-page="admin.users"]'));
        } else {
            if (data.errors) {
                const errBox = document.getElementById('form-errors');
                errBox.innerHTML = Object.values(data.errors).flat().join('<br>');
                errBox.style.display = 'block';
            } else {
                showToast(data.message || 'Terjadi kesalahan.', 'error');
            }
        }
    });
});
</script>