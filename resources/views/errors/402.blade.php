@extends('errors.layout')

@section('title', 'Pembayaran Diperlukan')
@section('code', '402')
@section('visual')
<div class="relative">
    <div class="absolute inset-0 bg-emerald-200 rounded-full blur-3xl opacity-20 animate-pulse"></div>
    <svg xmlns="http://www.w3.org/2000/svg" class="w-48 h-48 text-emerald-600 relative z-10 animate-bounce" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
        <rect x="2" y="5" width="20" height="14" rx="2"></rect>
        <line x1="2" y1="10" x2="22" y2="10"></line>
    </svg>
</div>
@endsection
@section('message', 'Akses ke halaman ini membutuhkan pembayaran atau langganan aktif. Silakan hubungi bagian administrasi.')
