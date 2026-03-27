@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Dashboard Admin</h1>
    <p class="text-gray-500 text-sm">Selamat datang, {{ auth()->user()->name }}</p>
</div>

<!-- Statistik cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Total User</p>
        <p class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['total_users'] }}</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Total Admin</p>
        <p class="text-3xl font-bold text-red-500 mt-1">{{ $stats['total_admins'] }}</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Daftar Hari Ini</p>
        <p class="text-3xl font-bold text-green-500 mt-1">{{ $stats['new_today'] }}</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Semua Akun</p>
        <p class="text-3xl font-bold text-gray-700 mt-1">{{ $stats['total_all'] }}</p>
    </div>
</div>

<!-- Tabel user terbaru -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="p-5 border-b border-gray-100 flex justify-between items-center">
        <h2 class="font-semibold text-gray-800">User Terbaru</h2>
        <a href="{{ route('admin.users.index') }}" class="text-sm text-blue-600 hover:underline">Lihat semua →</a>
    </div>
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-500 bg-gray-50">
                <th class="px-5 py-3 font-medium">Nama</th>
                <th class="px-5 py-3 font-medium">Email</th>
                <th class="px-5 py-3 font-medium">Role</th>
                <th class="px-5 py-3 font-medium">Bergabung</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @foreach($recentUsers as $user)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $user->name }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $user->email }}</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        {{ $user->role === 'admin' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection