<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Livewire\Frontend\HomePage;
use App\Livewire\Frontend\TentangPage;
use App\Livewire\Frontend\BantuanPage;
use App\Livewire\Auth\Login;
use App\Livewire\Dashboard\Index as Dashboard;
use App\Livewire\Dashboard\Profil\Index as ProfilPage;

Route::get('/', HomePage::class)->name('home');
Route::get('/login', Login::class)->name('login');
Route::get('/tentang', TentangPage::class)->name('tentang');
Route::get('/bantuan', BantuanPage::class)->name('bantuan');

Route::get('/coming-soon', \App\Livewire\Dashboard\UnderDevelopment::class)->name('coming-soon');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/profil', ProfilPage::class)->name('profil');
    Route::get('/profil/detail', \App\Livewire\Dashboard\Profil\Show::class)->name('profil.detail');
    Route::get('/profil/riwayat', \App\Livewire\Dashboard\Profil\Riwayat::class)->name('profil.riwayat');
    Route::get('/profil/edit', \App\Livewire\Dashboard\Profil\Edit::class)->name('profil.edit');
    
    Route::post('/logout', function(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});

// Artisan Dashboard (Admin Only)
Route::middleware(['auth'])->group(function () {
    Route::get('/artisan', \App\Livewire\Dashboard\ArtisanConsole::class)->name('artisan.console');
});
