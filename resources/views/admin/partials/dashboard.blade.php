<div class="mb-6">
    <h2 style="font-size:20px;font-weight:700;color:#0f172a;">Selamat datang, {{ auth()->user()->name }} 👋</h2>
    <p style="color:#64748b;font-size:13px;margin-top:2px;">Berikut ringkasan sistem hari ini.</p>
</div>

<!-- Stats -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">
    <div style="background:white;border-radius:12px;padding:20px;border:1px solid #f1f5f9;">
        <div style="font-size:12px;color:#64748b;font-weight:500;">Total Admin</div>
        <div style="font-size:32px;font-weight:700;color:#dc2626;margin-top:4px;">{{ $stats['total_admins'] }}</div>
        <div style="font-size:11px;color:#94a3b8;margin-top:2px;">Akun Admin</div>
    </div>
    <div style="background:white;border-radius:12px;padding:20px;border:1px solid #f1f5f9;">
        <div style="font-size:12px;color:#64748b;font-weight:500;">Total User</div>
        <div style="font-size:32px;font-weight:700;color:#2563eb;margin-top:4px;">{{ $stats['total_users'] }}</div>
        <div style="font-size:11px;color:#94a3b8;margin-top:2px;">Akun Aktif</div>
    </div>
    <div style="background:white;border-radius:12px;padding:20px;border:1px solid #f1f5f9;">
        <div style="font-size:12px;color:#64748b;font-weight:500;">Daftar Hari Ini</div>
        <div style="font-size:32px;font-weight:700;color:#16a34a;margin-top:4px;">{{ $stats['new_today'] }}</div>
        <div style="font-size:11px;color:#94a3b8;margin-top:2px;">Akun Baru</div>
    </div>
    <div style="background:white;border-radius:12px;padding:20px;border:1px solid #f1f5f9;">
        <div style="font-size:12px;color:#64748b;font-weight:500;">Total Akun</div>
        <div style="font-size:32px;font-weight:700;color:#0f172a;margin-top:4px;">{{ $stats['total_all'] }}</div>
        <div style="font-size:11px;color:#94a3b8;margin-top:2px;">Semua Role</div>
    </div>
</div>

<!-- Recent Users -->
<div style="background:white;border-radius:12px;border:1px solid #f1f5f9;overflow:hidden;">
    <div style="padding:16px 20px;border-bottom:1px solid #f8fafc;display:flex;justify-content:space-between;align-items:center;">
        <span style="font-weight:600;color:#0f172a;font-size:14px;">User Terbaru</span>
        <button onclick="loadPage('admin.users', document.querySelector('[data-page=\'admin.users\']'))"
            style="font-size:12px;color:#2563eb;background:none;border:none;cursor:pointer;font-weight:500;">
            Lihat semua →
        </button>
    </div>
    <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
            <tr style="background:#f8fafc;">
                <th style="padding:10px 20px;text-align:left;font-weight:500;color:#64748b;">Nama</th>
                <th style="padding:10px 20px;text-align:left;font-weight:500;color:#64748b;">Email</th>
                <th style="padding:10px 20px;text-align:left;font-weight:500;color:#64748b;">Role</th>
                <th style="padding:10px 20px;text-align:left;font-weight:500;color:#64748b;">Bergabung</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentUsers as $user)
            <tr style="border-top:1px solid #f8fafc;">
                <td style="padding:12px 20px;font-weight:500;color:#0f172a;">{{ $user->name }}</td>
                <td style="padding:12px 20px;color:#64748b;">{{ $user->email }}</td>
                <td style="padding:12px 20px;">
                    <span style="padding:2px 10px;border-radius:20px;font-size:11px;font-weight:600;
                        {{ $user->role === 'admin' ? 'background:#fee2e2;color:#dc2626;' : 'background:#dbeafe;color:#2563eb;' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>
                <td style="padding:12px 20px;color:#94a3b8;">{{ $user->created_at->format('d M Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>