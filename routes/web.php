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
use App\Livewire\Dashboard\Presensi\Index as PresensiPage;

Route::get('/', HomePage::class)->name('home');
Route::get('/login', Login::class)->name('login');
Route::get('/tentang', TentangPage::class)->name('tentang');
Route::get('/bantuan', BantuanPage::class)->name('bantuan');

Route::get('/coming-soon', \App\Livewire\Dashboard\UnderDevelopment::class)->name('coming-soon');

// Modul Administrasi (Admin Only)
Route::middleware(['role:admin'])->prefix('admin')->group(function() {
    Route::get('/pegawai', \App\Livewire\Dashboard\Pegawai\Index::class)->name('admin.pegawai');
    Route::get('/pegawai/{user}', \App\Livewire\Dashboard\Pegawai\Show::class)->name('admin.pegawai.show');     
    Route::get('/pegawai/{user}/edit', \App\Livewire\Dashboard\Pegawai\Edit::class)->name('admin.pegawai.edit');
    Route::get('/logs', \App\Livewire\Dashboard\ActivityLog\Index::class)->name('admin.logs');

    // Pengaturan Sistem
    Route::prefix('pengaturan')->name('admin.pengaturan.')->group(function() {
        Route::get('/role', \App\Livewire\Dashboard\Pengaturan\Role\Index::class)->name('role');
        Route::get('/hak-akses', \App\Livewire\Dashboard\Pengaturan\HakAkses\Index::class)->name('hak-akses');  
    });

    // Master Data
    Route::prefix('master')->name('admin.master.')->group(function() {
        Route::get('/fakultas', \App\Livewire\Dashboard\MasterData\Fakultas\Index::class)->name('fakultas');    
        Route::get('/prodi', \App\Livewire\Dashboard\MasterData\Prodi\Index::class)->name('prodi');
        Route::get('/jabatan', \App\Livewire\Dashboard\MasterData\Jabatan\Index::class)->name('jabatan');       
        Route::get('/golongan', \App\Livewire\Dashboard\MasterData\Golongan\Index::class)->name('golongan');    
        Route::get('/sync', \App\Livewire\Dashboard\MasterData\Sync::class)->name('sync');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/profil', ProfilPage::class)->name('profil');
    Route::get('/profil/detail', \App\Livewire\Dashboard\Profil\Show::class)->name('profil.detail');
    Route::get('/profil/riwayat', \App\Livewire\Dashboard\Profil\Riwayat::class)->name('profil.riwayat');       
    Route::get('/profil/edit', \App\Livewire\Dashboard\Profil\Edit::class)->name('profil.edit');
    
    // Layanan Mandiri
    Route::prefix('presensi')->group(function() {
        Route::get('/', PresensiPage::class)->name('presensi');
        Route::get('/riwayat', \App\Livewire\Dashboard\Presensi\Riwayat::class)->name('presensi.riwayat');
        Route::get('/izin', \App\Livewire\Dashboard\Presensi\Izin::class)->name('presensi.izin');
    });

    // Admin Presensi
    Route::middleware(['role:admin'])->prefix('admin/presensi')->group(function() {
        Route::get('/monitoring', \App\Livewire\Dashboard\Presensi\Monitoring::class)->name('admin.presensi.monitoring');
    });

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
