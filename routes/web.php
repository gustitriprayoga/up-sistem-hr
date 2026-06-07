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

// Modul Administrasi (Admin & Pimpinan HR)
Route::middleware(['role:admin|pimpinan_hr'])->prefix('admin')->group(function() {
    Route::get('/pegawai', \App\Livewire\Dashboard\Pegawai\Index::class)->name('admin.pegawai');
    Route::get('/pegawai/{user}', \App\Livewire\Dashboard\Pegawai\Show::class)->name('admin.pegawai.show');     
    Route::get('/pegawai/{user}/edit', \App\Livewire\Dashboard\Pegawai\Edit::class)->name('admin.pegawai.edit');
    Route::get('/logs', \App\Livewire\Dashboard\ActivityLog\Index::class)->name('admin.logs');
    Route::get('/security', \App\Livewire\Dashboard\Security\Dashboard::class)->name('admin.security');

    // Pengaturan Sistem (Admin Only)
    Route::middleware(['role:admin'])->prefix('pengaturan')->name('admin.pengaturan.')->group(function() {
        Route::get('/role', \App\Livewire\Dashboard\Pengaturan\Role\Index::class)->name('role');
        Route::get('/hak-akses', \App\Livewire\Dashboard\Pengaturan\HakAkses\Index::class)->name('hak-akses');
        Route::get('/presensi', \App\Livewire\Dashboard\Pengaturan\Presensi::class)->name('presensi');
        Route::get('/maintenance', \App\Livewire\Dashboard\Pengaturan\Maintenance::class)->name('maintenance');
        Route::get('/backup', \App\Livewire\Dashboard\Pengaturan\Backup::class)->name('backup');
    });

    // Master Data (Admin Only)
    Route::middleware(['role:admin'])->prefix('master')->name('admin.master.')->group(function() {
        Route::get('/fakultas', \App\Livewire\Dashboard\MasterData\Fakultas\Index::class)->name('fakultas');    
        Route::get('/prodi', \App\Livewire\Dashboard\MasterData\Prodi\Index::class)->name('prodi');
        Route::get('/jabatan', \App\Livewire\Dashboard\MasterData\Jabatan\Index::class)->name('jabatan');       
        Route::get('/golongan', \App\Livewire\Dashboard\MasterData\Golongan\Index::class)->name('golongan');
        Route::get('/unit-kerja', \App\Livewire\Dashboard\MasterData\UnitKerja\Index::class)->name('unit-kerja');
        Route::get('/status-kepegawaian', \App\Livewire\Dashboard\MasterData\StatusKepegawaian\Index::class)->name('status-kepegawaian');
        Route::get('/sync', \App\Livewire\Dashboard\MasterData\Sync::class)->name('sync');
        Route::get('/lokasi-absensi', \App\Livewire\Dashboard\MasterData\LokasiAbsensi\Index::class)->name('lokasi-absensi');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/profil', ProfilPage::class)->name('profil');
    Route::get('/profil/detail', \App\Livewire\Dashboard\Profil\Show::class)->name('profil.detail');
    Route::get('/profil/riwayat', \App\Livewire\Dashboard\Profil\Riwayat::class)->name('profil.riwayat');       
    Route::get('/profil/edit', \App\Livewire\Dashboard\Profil\Edit::class)->name('profil.edit');
    Route::get('/profil/face-enrollment', \App\Livewire\Dashboard\Profil\FaceEnrollmentComponent::class)->name('profil.face-enrollment');
    
    // Layanan Mandiri
    Route::prefix('presensi')->group(function() {
        Route::get('/', PresensiPage::class)->name('presensi');
        Route::get('/wajah', \App\Livewire\Dashboard\Presensi\FacePresensi::class)->name('presensi.wajah');
        Route::get('/riwayat', \App\Livewire\Dashboard\Presensi\Riwayat::class)->name('presensi.riwayat');
        Route::get('/izin', \App\Livewire\Dashboard\Presensi\Izin::class)->name('presensi.izin');
    });

    Route::prefix('payroll')->group(function() {
        Route::get('/slip', \App\Livewire\Dashboard\Payroll\SlipMandiriComponent::class)->name('payroll.slip');
    });

    // Admin Presensi (Admin & Pimpinan HR)
    Route::middleware(['role:admin|pimpinan_hr'])->prefix('admin/presensi')->group(function() {
        Route::get('/monitoring', \App\Livewire\Dashboard\Presensi\Monitoring::class)->name('admin.presensi.monitoring');
        Route::get('/approval', \App\Livewire\Dashboard\Presensi\Approval::class)->name('admin.presensi.approval');
        Route::get('/approval-wajah', \App\Livewire\Dashboard\Presensi\FaceEnrollmentApproval::class)->name('admin.presensi.face-approval');
        Route::get('/rekap-unit', \App\Livewire\Dashboard\Presensi\RekapPerUnit::class)->name('admin.presensi.rekap-unit');
        Route::get('/laporan-keterlambatan', \App\Livewire\Dashboard\Presensi\LaporanKeterlambatan::class)->name('admin.presensi.laporan-keterlambatan');
        
        // Export Routes
        Route::get('/export/csv', [\App\Http\Controllers\PresensiExportController::class, 'exportCsv'])->name('admin.presensi.export.csv');
        Route::get('/export/per-unit', [\App\Http\Controllers\PresensiExportController::class, 'exportPerUnit'])->name('admin.presensi.export.per-unit');
        Route::get('/export/laporan', [\App\Http\Controllers\PresensiExportController::class, 'exportLaporan'])->name('admin.presensi.export.laporan');
        
        // Pengaturan Jadwal (Admin Only)
        Route::middleware(['role:admin'])->group(function() {
            Route::get('/jadwal', \App\Livewire\Dashboard\MasterData\Shift\Index::class)->name('admin.presensi.jadwal');
            Route::get('/jadwal/pegawai', \App\Livewire\Dashboard\MasterData\Shift\Pegawai::class)->name('admin.presensi.jadwal.pegawai');
        });
    });

    // Modul Penggajian (Admin & Keuangan)
    Route::middleware(['role:admin|keuangan'])->prefix('admin/payroll')->group(function() {
        Route::get('/komponen', \App\Livewire\Dashboard\Payroll\KomponenGajiComponent::class)->name('admin.payroll.komponen');
        Route::get('/konfigurasi', \App\Livewire\Dashboard\Payroll\KonfigurasiGajiComponent::class)->name('admin.payroll.konfigurasi');
        Route::get('/proses', \App\Livewire\Dashboard\Payroll\PayrollProcessComponent::class)->name('admin.payroll.proses');
        Route::get('/proses/{id}', \App\Livewire\Dashboard\Payroll\PayrollDetailComponent::class)->name('admin.payroll.detail');
        Route::get('/bank-accounts', \App\Livewire\Dashboard\Payroll\BankAccountManagementComponent::class)->name('admin.payroll.bank-accounts');
        Route::get('/download-slip/{id}', [\App\Http\Controllers\PayrollController::class, 'downloadSlip'])->name('admin.payroll.download-slip');
        Route::get('/stream-slip/{id}', [\App\Http\Controllers\PayrollController::class, 'streamSlip'])->name('admin.payroll.stream-slip');
        Route::get('/export-excel/{id}', [\App\Http\Controllers\PayrollController::class, 'exportExcel'])->name('admin.payroll.export-excel');
        
        // Export Reports
        Route::get('/export-bpjs-kesehatan', [\App\Http\Controllers\PayrollReportController::class, 'exportBpjsKesehatan'])->name('admin.payroll.export-bpjs-kesehatan');
        Route::get('/export-bpjs-ketenagakerjaan', [\App\Http\Controllers\PayrollReportController::class, 'exportBpjsKetenagakerjaan'])->name('admin.payroll.export-bpjs-ketenagakerjaan');
        Route::get('/export-pph21', [\App\Http\Controllers\PayrollReportController::class, 'exportPph21'])->name('admin.payroll.export-pph21');
        Route::get('/export-bank-transfer', [\App\Http\Controllers\PayrollReportController::class, 'exportBankTransfer'])->name('admin.payroll.export-bank-transfer');
    });

    // Face Recognition API Routes
    Route::prefix('api/face-recognition')->name('face.')->group(function() {
        Route::get('/status', [\App\Http\Controllers\FaceRecognitionController::class, 'getStatus'])->name('status');
        Route::post('/accept-consent', [\App\Http\Controllers\FaceRecognitionController::class, 'acceptConsent'])->name('consent');
        Route::post('/enroll', [\App\Http\Controllers\FaceRecognitionController::class, 'enroll'])->name('enroll');
        Route::post('/verify', [\App\Http\Controllers\FaceRecognitionController::class, 'verify'])->name('verify');
        Route::delete('/delete', [\App\Http\Controllers\FaceRecognitionController::class, 'deleteFaceData'])->name('delete');
    });

    // Modul Kinerja (Admin & Pegawai)
    Route::prefix('admin/kinerja')->group(function() {
        Route::get('/skp', \App\Livewire\Dashboard\Kinerja\SkpComponent::class)->name('admin.kinerja.skp');
        Route::get('/evaluasi', \App\Livewire\Dashboard\Kinerja\EvaluasiComponent::class)->name('admin.kinerja.evaluasi');
    });

    // Modul Akademik (Admin & Dosen)
    Route::prefix('admin/akademik')->group(function() {
        Route::get('/beban-mengajar', \App\Livewire\Dashboard\Akademik\BebanMengajarComponent::class)->name('admin.akademik.beban-mengajar');
    });

    // Modul Rekrutmen
    Route::prefix('admin/rekrutmen')->group(function() {
        Route::get('/lowongan', \App\Livewire\Dashboard\Rekrutmen\LowonganComponent::class)->name('admin.rekrutmen.lowongan');
        Route::get('/pelamar', \App\Livewire\Dashboard\UnderDevelopment::class)->name('admin.rekrutmen.pelamar');
    });

    // Modul Pelatihan
    Route::prefix('admin/pelatihan')->group(function() {
        Route::get('/katalog', \App\Livewire\Dashboard\Pelatihan\KatalogComponent::class)->name('admin.pelatihan.katalog');
    });

    // Modul Laporan & BI
    Route::prefix('admin/laporan')->group(function() {
        Route::get('/analytics', \App\Livewire\Dashboard\Laporan\AnalyticsDashboard::class)->name('admin.laporan.analytics');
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
