@extends('errors.layout')

@section('title', 'Halaman Tidak Ditemukan')
@section('code', '404')
@section('visual')
<div class="relative">
    <div class="absolute inset-0 bg-indigo-200 rounded-full blur-3xl opacity-20 animate-pulse"></div>
    <svg xmlns="http://www.w3.org/2000/svg" class="w-48 h-48 text-indigo-600 relative z-10 animate-bounce" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"></circle>
        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        <line x1="11" y1="8" x2="11" y2="14"></line>
        <line x1="8" y1="11" x2="14" y2="11"></line>
    </svg>
</div>
@endsection
@section('message', 'Ups! Sepertinya halaman yang Anda cari telah dipindahkan atau tidak pernah ada. Pastikan alamat URL sudah benar.')
