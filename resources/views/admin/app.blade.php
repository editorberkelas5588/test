@extends('layouts.app')
@section('title', 'Admin Panel')
@section('content')
{{-- Konten awal dimuat via AJAX setelah halaman load --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadPage('admin.dashboard', document.querySelector('[data-page="admin.dashboard"]'));
    });
</script>
@endsection