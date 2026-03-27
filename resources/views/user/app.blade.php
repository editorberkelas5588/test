@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadPage('user.dashboard', document.querySelector('[data-page="user.dashboard"]'));
    });
</script>
@endsection