@extends('errors.layout')

@section('title', 'Akses Terbatas')
@section('code', '403')
@section('visual')
<div class="relative">
    <div class="absolute inset-0 bg-red-200 rounded-full blur-3xl opacity-20 animate-pulse"></div>
    <svg xmlns="http://www.w3.org/2000/svg" class="w-48 h-48 text-red-600 relative z-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
        <circle cx="12" cy="16" r="1" class="animate-ping"></circle>
    </svg>
</div>
@endsection
@section('message', 'Maaf, Anda tidak memiliki izin untuk melihat halaman ini. Hak akses admin atau peran khusus diperlukan.')
