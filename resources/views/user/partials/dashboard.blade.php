<div style="margin-bottom:24px;">
    <h2 style="font-size:20px;font-weight:700;color:#0f172a;">Halo, {{ auth()->user()->name }}! 👋</h2>
    <p style="color:#64748b;font-size:13px;margin-top:2px;">Selamat datang di dashboard Anda.</p>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
    <div style="background:white;border-radius:12px;padding:22px;border:1px solid #f1f5f9;">
        <h3 style="font-size:14px;font-weight:600;color:#0f172a;margin-bottom:14px;">Informasi Akun</h3>
        <div style="font-size:13px;">
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f8fafc;">
                <span style="color:#64748b;">Nama</span>
                <span style="font-weight:500;color:#0f172a;">{{ auth()->user()->name }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f8fafc;">
                <span style="color:#64748b;">Email</span>
                <span style="font-weight:500;color:#0f172a;">{{ auth()->user()->email }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;">
                <span style="color:#64748b;">Role</span>
                <span style="padding:2px 10px;border-radius:20px;font-size:11px;font-weight:600;background:#dbeafe;color:#2563eb;">User</span>
            </div>
        </div>
        <button onclick="loadPage('user.profile', document.querySelector('[data-page=\'user.profile\']'))"
            style="margin-top:14px;font-size:12px;color:#2563eb;background:none;border:none;cursor:pointer;font-weight:500;padding:0;">
            Edit profil →
        </button>
    </div>

    <div style="background:white;border-radius:12px;padding:22px;border:1px solid #f1f5f9;">
        <h3 style="font-size:14px;font-weight:600;color:#0f172a;margin-bottom:14px;">Akses Anda</h3>
        <ul style="list-style:none;padding:0;margin:0;font-size:13px;">
            <li style="padding:6px 0;display:flex;align-items:center;gap:8px;color:#374151;">
                <span style="color:#16a34a;font-weight:700;">✓</span> Lihat dashboard pribadi
            </li>
            <li style="padding:6px 0;display:flex;align-items:center;gap:8px;color:#374151;">
                <span style="color:#16a34a;font-weight:700;">✓</span> Edit profil sendiri
            </li>
            <li style="padding:6px 0;display:flex;align-items:center;gap:8px;color:#94a3b8;">
                <span style="color:#f87171;font-weight:700;">✗</span> Kelola user lain
            </li>
            <li style="padding:6px 0;display:flex;align-items:center;gap:8px;color:#94a3b8;">
                <span style="color:#f87171;font-weight:700;">✗</span> Akses panel admin
            </li>
        </ul>
    </div>
</div>