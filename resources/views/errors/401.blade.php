@extends('errors.layout')

@section('title', 'Akses Tidak Diizinkan')
@section('code', '401')
@section('visual')
<div class="relative">
    <div class="absolute inset-0 bg-indigo-200 rounded-full blur-3xl opacity-20 animate-pulse"></div>
    <svg xmlns="http://www.w3.org/2000/svg" class="w-48 h-48 text-indigo-600 relative z-10 animate-bounce" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
        <circle cx="12" cy="7" r="4"></circle>
        <rect x="15" y="11" width="6" height="6" rx="1" fill="currentColor" class="text-indigo-400 opacity-20"></rect>
    </svg>
</div>
@endsection
@section('message', 'Maaf, Anda memerlukan otentikasi untuk mengakses halaman ini. Silakan login kembali untuk melanjutkan.')
