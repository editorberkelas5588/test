@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Halo, {{ auth()->user()->name }}! 👋</h1>
    <p class="text-gray-500 text-sm">Selamat datang di dashboard Anda</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <h2 class="font-semibold text-gray-800 mb-3">Informasi Akun</h2>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between py-1 border-b border-gray-50">
                <span class="text-gray-500">Nama</span>
                <span class="font-medium text-gray-800">{{ auth()->user()->name }}</span>
            </div>
            <div class="flex justify-between py-1 border-b border-gray-50">
                <span class="text-gray-500">Email</span>
                <span class="font-medium text-gray-800">{{ auth()->user()->email }}</span>
            </div>
            <div class="flex justify-between py-1">
                <span class="text-gray-500">Role</span>
                <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">User</span>
            </div>
        </div>
        <a href="{{ route('user.profile') }}"
            class="mt-4 inline-block text-sm text-blue-600 hover:underline">Edit profil →</a>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <h2 class="font-semibold text-gray-800 mb-3">Akses Anda</h2>
        <ul class="space-y-2 text-sm">
            <li class="flex items-center gap-2 text-gray-700">
                <span class="text-green-500 font-bold">✓</span> Lihat dashboard pribadi
            </li>
            <li class="flex items-center gap-2 text-gray-700">
                <span class="text-green-500 font-bold">✓</span> Edit profil sendiri
            </li>
            <li class="flex items-center gap-2 text-gray-400">
                <span class="text-red-400 font-bold">✗</span> Kelola user lain
            </li>
            <li class="flex items-center gap-2 text-gray-400">
                <span class="text-red-400 font-bold">✗</span> Akses panel admin
            </li>
        </ul>
    </div>
</div>
@endsection