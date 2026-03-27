<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; display: flex; height: 100vh; overflow: hidden; }

        /* Sidebar freeze */
        #sidebar {
            width: 240px;
            min-width: 240px;
            height: 100vh;
            overflow-y: auto;
            position: fixed;
            left: 0; top: 0;
            background: #0f172a;
            display: flex;
            flex-direction: column;
            z-index: 50;
        }

        /* Main area */
        #main-wrapper {
            margin-left: 240px;
            flex: 1;
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* Topbar freeze */
        #topbar {
            height: 56px;
            min-height: 56px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            padding: 0 24px;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        /* Content area — satu-satunya yang scroll */
        #content-area {
            flex: 1;
            overflow-y: auto;
            padding: 28px;
            background: #f8fafc;
        }

        /* Sidebar nav item */
        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            border-radius: 8px;
            margin: 2px 10px;
            color: #94a3b8;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
        }
        .nav-item:hover { background: #1e293b; color: #e2e8f0; }
        .nav-item.active { background: #1d4ed8; color: white; }
        .nav-item .icon { font-size: 16px; width: 20px; text-align: center; }

        /* Loading overlay */
        #loading {
            display: none;
            position: absolute;
            inset: 0;
            background: rgba(248,250,252,0.7);
            z-index: 30;
            align-items: center;
            justify-content: center;
        }
        #loading.show { display: flex; }

        /* Fade in animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeIn 0.2s ease forwards; }

        /* Toast notification */
        #toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 999;
            transform: translateY(80px);
            opacity: 0;
            transition: all 0.3s ease;
        }
        #toast.show {
            transform: translateY(0);
            opacity: 1;
        }
    </style>
</head>
<body class="bg-slate-50 font-sans">

{{-- ========== SIDEBAR (FREEZE) ========== --}}
<aside id="sidebar">
    {{-- Logo --}}
    <div style="padding: 20px 16px 16px; border-bottom: 1px solid #1e293b;">
        <div style="display:flex; align-items:center; gap:10px;">
            <div style="width:34px;height:34px;background:#1d4ed8;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;">
                ⚡
            </div>
            <div>
                <div style="color:white;font-weight:700;font-size:14px;">n8n</div>
                <div style="color:#475569;font-size:11px;">Management System</div>
            </div>
        </div>
    </div>

    {{-- User info --}}
    <div style="padding: 14px 16px; border-bottom: 1px solid #1e293b;">
        <div style="display:flex; align-items:center; gap:10px;">
            <div style="width:32px;height:32px;background:#1e293b;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:13px;font-weight:600;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div style="flex:1;min-width:0;">
                <div style="color:#e2e8f0;font-size:13px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ auth()->user()->name }}
                </div>
                <div style="display:flex;align-items:center;gap:4px;margin-top:1px;">
                    <span style="width:6px;height:6px;background:#22c55e;border-radius:50%;display:inline-block;"></span>
                    <span style="color:#64748b;font-size:11px;">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav style="flex:1; padding: 10px 0;">
        @if(auth()->user()->isAdmin())
            <div style="padding: 8px 16px 4px; color:#334155; font-size:10px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase;">
                Menu Utama
            </div>
            <a href="#" class="nav-item active" data-page="admin.dashboard" onclick="loadPage('admin.dashboard', this); return false;">
                <span class="icon">🏠</span> Dashboard
            </a>
            <a href="#" class="nav-item" data-page="admin.users" onclick="loadPage('admin.users', this); return false;">
                <span class="icon">👥</span> Kelola User
            </a>

            <div style="padding: 12px 16px 4px; color:#334155; font-size:10px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase; margin-top:8px;">
                Akun
            </div>
            <a href="#" class="nav-item" data-page="admin.profile" onclick="loadPage('admin.profile', this); return false;">
                <span class="icon">👤</span> Profil Saya
            </a>
        @else
            <div style="padding: 8px 16px 4px; color:#334155; font-size:10px; font-weight:600; letter-spacing:0.08em; text-transform:uppercase;">
                Menu
            </div>
            <a href="#" class="nav-item active" data-page="user.dashboard" onclick="loadPage('user.dashboard', this); return false;">
                <span class="icon">🏠</span> Dashboard
            </a>
            <a href="#" class="nav-item" data-page="user.profile" onclick="loadPage('user.profile', this); return false;">
                <span class="icon">👤</span> Profil Saya
            </a>
        @endif
    </nav>

    {{-- Logout --}}
    <div style="padding: 12px 10px; border-top: 1px solid #1e293b;">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-item" style="width:100%;border:none;background:transparent;text-align:left;">
                <span class="icon">🚪</span> Logout
            </button>
        </form>
    </div>
</aside>

{{-- ========== MAIN WRAPPER ========== --}}
<div id="main-wrapper">

    {{-- Topbar (freeze) --}}
    <header id="topbar">
        <div style="display:flex;align-items:center;gap:8px;">
            <span id="page-title" style="font-weight:600;color:#0f172a;font-size:15px;">Dashboard</span>
            <span id="page-breadcrumb" style="color:#94a3b8;font-size:13px;"></span>
        </div>
        <div style="display:flex;align-items:center;gap:12px;">
            <span style="font-size:12px;color:#94a3b8;">{{ now()->format('d M Y') }}</span>
            <span style="padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;
                {{ auth()->user()->isAdmin() ? 'background:#fee2e2;color:#dc2626;' : 'background:#dbeafe;color:#2563eb;' }}">
                {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>
    </header>

    {{-- Content Area (satu-satunya yang scroll & refresh) --}}
    <div id="content-area" style="position:relative;">
        {{-- Loading spinner --}}
        <div id="loading">
            <div style="display:flex;flex-direction:column;align-items:center;gap:10px;">
                <div style="width:32px;height:32px;border:3px solid #e2e8f0;border-top-color:#1d4ed8;border-radius:50%;animation:spin 0.6s linear infinite;"></div>
                <span style="color:#64748b;font-size:13px;">Memuat...</span>
            </div>
        </div>

        {{-- Konten AJAX masuk ke sini --}}
        <div id="page-content" class="fade-in">
            @yield('content')
        </div>
    </div>
</div>

{{-- Toast Notification --}}
<div id="toast">
    <div id="toast-inner" style="padding:12px 18px;border-radius:10px;font-size:13px;font-weight:500;display:flex;align-items:center;gap:8px;box-shadow:0 4px 20px rgba(0,0,0,0.15);">
    </div>
</div>

<style>
@keyframes spin { to { transform: rotate(360deg); } }
</style>

<script>
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

const PAGE_URLS = {
    'admin.dashboard': '/ajax/admin/dashboard',
    'admin.users':     '/ajax/admin/users',
    'admin.profile':   '/ajax/admin/profile',
    'user.dashboard':  '/ajax/user/dashboard',
    'user.profile':    '/ajax/user/profile',
};

const PAGE_TITLES = {
    'admin.dashboard': { title: 'Dashboard',   breadcrumb: '' },
    'admin.users':     { title: 'Kelola User', breadcrumb: '/ Manajemen User' },
    'admin.profile':   { title: 'Profil Saya', breadcrumb: '/ Akun' },
    'user.dashboard':  { title: 'Dashboard',   breadcrumb: '' },
    'user.profile':    { title: 'Profil Saya', breadcrumb: '/ Akun' },
};

// Tentukan halaman default berdasarkan role
const DEFAULT_PAGE = '{{ auth()->user()->isAdmin() ? "admin.dashboard" : "user.dashboard" }}';

function loadPage(page, el = null) {
    const url = PAGE_URLS[page];
    if (!url) return;

    // Simpan state ke URL hash agar F5 kembali ke halaman ini
	if (window.location.hash !== '#' + page) {
		history.replaceState(null, '', '#' + page);
	}

    // Update active nav
    if (el) {
        document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
        el.classList.add('active');
    } else {
        // Kalau dipanggil tanpa el (misal dari hash), cari nav item yang cocok
        const navEl = document.querySelector(`[data-page="${page}"]`);
        if (navEl) {
            document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
            navEl.classList.add('active');
        }
    }

    // Update topbar
    const meta = PAGE_TITLES[page] || {};
    document.getElementById('page-title').textContent = meta.title || '';
    document.getElementById('page-breadcrumb').textContent = meta.breadcrumb || '';

    // Loading
    const loading = document.getElementById('loading');
    loading.classList.add('show');

    fetch(url, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': CSRF_TOKEN,
        }
    })
    .then(res => {
        if (!res.ok) throw new Error('Gagal memuat halaman');
        return res.text();
    })
    .then(html => {
        const content = document.getElementById('page-content');
        content.classList.remove('fade-in');
        content.innerHTML = html;
        void content.offsetWidth;
        content.classList.add('fade-in');
        loading.classList.remove('show');
        document.getElementById('content-area').scrollTop = 0;
    })
    .catch(err => {
        loading.classList.remove('show');
        showToast('Gagal memuat halaman: ' + err.message, 'error');
    });
}

// Toast
function showToast(msg, type = 'success') {
    const toast = document.getElementById('toast');
    const inner = document.getElementById('toast-inner');
    const isSuccess = type === 'success';
    inner.style.background = isSuccess ? '#f0fdf4' : '#fef2f2';
    inner.style.color      = isSuccess ? '#15803d' : '#dc2626';
    inner.style.border     = `1px solid ${isSuccess ? '#bbf7d0' : '#fecaca'}`;
    inner.innerHTML        = `<span>${isSuccess ? '✓' : '✗'}</span> ${msg}`;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3500);
}

function showFormErrors(formEl, errors) {
    formEl.querySelectorAll('.field-error').forEach(el => el.remove());
    for (const [field, messages] of Object.entries(errors)) {
        const input = formEl.querySelector(`[name="${field}"]`);
        if (input) {
            const err = document.createElement('p');
            err.className = 'field-error';
            err.style.cssText = 'color:#dc2626;font-size:12px;margin-top:4px;';
            err.textContent = messages[0];
            input.parentNode.appendChild(err);
        }
    }
}

function deleteUser(id, name) {
    if (!confirm(`Hapus user "${name}"?`)) return;

    fetch(`/ajax/admin/users/${id}`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': CSRF_TOKEN,
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ _method: 'DELETE' })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            loadPage('admin.users', document.querySelector('[data-page="admin.users"]'));
        } else {
            showToast(data.message, 'error');
        }
    });
}

// ==========================================
// Saat halaman pertama load / setelah F5
// Baca hash dari URL, load halaman yang sesuai
// ==========================================
document.addEventListener('DOMContentLoaded', function () {
    const hash = window.location.hash.replace('#', ''); // contoh: "admin.users"
    const page = PAGE_URLS[hash] ? hash : DEFAULT_PAGE;
    loadPage(page);
});
</script>

</body>
</html>