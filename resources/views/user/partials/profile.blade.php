<div style="margin-bottom:24px;">
    <h2 style="font-size:20px;font-weight:700;color:#0f172a;">Profil Saya</h2>
    <p style="color:#64748b;font-size:13px;margin-top:2px;">Perbarui informasi akun Anda</p>
</div>

<div style="background:white;border-radius:12px;border:1px solid #f1f5f9;padding:24px;max-width:480px;">
    <form id="user-profile-form">
        @csrf
        <input type="hidden" name="_method" value="PUT">

        <div style="margin-bottom:16px;">
            <label style="display:block;font-size:12px;font-weight:500;color:#374151;margin-bottom:5px;">Nama</label>
            <input type="text" name="name" value="{{ auth()->user()->name }}" required
                style="width:100%;padding:9px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;outline:none;box-sizing:border-box;">
        </div>
        <div style="margin-bottom:16px;">
            <label style="display:block;font-size:12px;font-weight:500;color:#374151;margin-bottom:5px;">Email</label>
            <input type="email" name="email" value="{{ auth()->user()->email }}" required
                style="width:100%;padding:9px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;outline:none;box-sizing:border-box;">
        </div>
        <div style="margin-bottom:16px;">
            <label style="display:block;font-size:12px;font-weight:500;color:#374151;margin-bottom:5px;">
                Password baru <span style="color:#94a3b8;font-weight:400;">(kosongkan jika tidak diubah)</span>
            </label>
            <input type="password" name="password"
                style="width:100%;padding:9px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;outline:none;box-sizing:border-box;">
        </div>
        <div style="margin-bottom:20px;">
            <label style="display:block;font-size:12px;font-weight:500;color:#374151;margin-bottom:5px;">Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                style="width:100%;padding:9px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;outline:none;box-sizing:border-box;">
        </div>

        <div id="uprofile-errors" style="display:none;margin-bottom:14px;padding:10px 14px;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;font-size:12px;color:#dc2626;"></div>

        <button type="submit" id="uprofile-btn"
            style="padding:9px 20px;background:#1d4ed8;color:white;border:none;border-radius:8px;font-size:13px;font-weight:500;cursor:pointer;">
            Simpan Perubahan
        </button>
    </form>
</div>

<script>
document.getElementById('user-profile-form').addEventListener('submit', function(e) {
    e.preventDefault();
    document.getElementById('uprofile-btn').textContent = 'Menyimpan...';
    document.getElementById('uprofile-btn').disabled = true;
    document.getElementById('uprofile-errors').style.display = 'none';

    fetch('/ajax/user/profile', {
        method: 'POST',
        body: new FormData(this),
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': CSRF_TOKEN }
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('uprofile-btn').textContent = 'Simpan Perubahan';
        document.getElementById('uprofile-btn').disabled = false;

        if (data.success) {
            showToast(data.message, 'success');
        } else {
            if (data.errors) {
                const errBox = document.getElementById('uprofile-errors');
                errBox.innerHTML = Object.values(data.errors).flat().join('<br>');
                errBox.style.display = 'block';
            }
        }
    });
});
</script>