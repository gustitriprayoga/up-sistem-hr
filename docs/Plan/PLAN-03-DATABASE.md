# Database HR Kampus — Laravel Migrations

Struktur lengkap sistem HR kampus, terdiri dari **14 modul utama** dengan total **40+ tabel**.

---

## Urutan Migrasi (jalankan sesuai urutan)

```
1. Master Data (referensi)
2. Pegawai & Kepegawaian
3. Presensi & Jadwal
4. Penggajian
5. Cuti & Izin
6. Kinerja
7. Pelatihan & Pengembangan
8. Dokumen & SK
9. Sistem & Pengguna
```

---

## 1. Master Data

### `create_agama_table`
```php
Schema::create('agama', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('nama', 50);
    $table->timestamps();
});
```

### `create_golongan_table`
```php
Schema::create('golongan', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('kode', 10)->unique();       // I/a, II/b, dst
    $table->string('nama', 100);
    $table->string('pangkat', 100);             // Pengatur Muda, dst
    $table->decimal('gaji_pokok_min', 15, 2)->default(0);
    $table->decimal('gaji_pokok_max', 15, 2)->default(0);
    $table->timestamps();
});
```

### `create_unit_kerja_table`
```php
Schema::create('unit_kerja', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('kode', 20)->unique();
    $table->string('nama', 150);
    $table->enum('jenis', ['rektorat', 'fakultas', 'jurusan', 'lembaga', 'upt', 'biro'])->default('biro');
    $table->uuid('parent_id')->nullable();      // Self-referential (hirarki)
    $table->uuid('kepala_unit_id')->nullable(); // FK ke pegawai (set belakangan)
    $table->string('telepon', 20)->nullable();
    $table->string('email', 100)->nullable();
    $table->text('alamat')->nullable();
    $table->boolean('aktif')->default(true);
    $table->timestamps();

    $table->foreign('parent_id')->references('id')->on('unit_kerja')->nullOnDelete();
});
```

### `create_jabatan_table`
```php
Schema::create('jabatan', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('kode', 20)->unique();
    $table->string('nama', 150);
    $table->enum('jenis', ['struktural', 'fungsional', 'dosen', 'tendik'])->default('tendik');
    $table->integer('level')->default(1);       // 1 = tertinggi (rektor)
    $table->decimal('tunjangan', 15, 2)->default(0);
    $table->text('deskripsi')->nullable();
    $table->boolean('aktif')->default(true);
    $table->timestamps();
});
```

### `create_status_kepegawaian_table`
```php
Schema::create('status_kepegawaian', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('kode', 20)->unique();
    // PNS, PPPK, Honor Tetap, Honor Tidak Tetap, Kontrak, Outsourcing
    $table->string('nama', 100);
    $table->text('deskripsi')->nullable();
    $table->timestamps();
});
```

### `create_pendidikan_table`
```php
Schema::create('pendidikan', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('kode', 10)->unique();       // SD, SMP, SMA, D3, S1, S2, S3
    $table->string('nama', 50);
    $table->integer('urutan');                  // untuk sorting
    $table->timestamps();
});
```

### `create_bank_table`
```php
Schema::create('bank', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('kode', 10)->unique();
    $table->string('nama', 100);
    $table->timestamps();
});
```

---

## 2. Pegawai & Kepegawaian

### `create_pegawai_table`
```php
Schema::create('pegawai', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('nip', 30)->unique()->nullable();        // NIP resmi / NRK
    $table->string('nik', 20)->unique()->nullable();        // NIK KTP
    $table->string('npwp', 20)->nullable();
    $table->string('bpjs_kes', 30)->nullable();
    $table->string('bpjs_tk', 30)->nullable();

    // Identitas
    $table->string('nama_lengkap', 150);
    $table->string('nama_panggilan', 50)->nullable();
    $table->enum('jenis_kelamin', ['L', 'P']);
    $table->date('tanggal_lahir');
    $table->string('tempat_lahir', 100);
    $table->uuid('agama_id')->nullable();
    $table->enum('status_perkawinan', ['belum_kawin', 'kawin', 'cerai_hidup', 'cerai_mati'])->default('belum_kawin');
    $table->integer('jumlah_tanggungan')->default(0);

    // Kontak
    $table->text('alamat_ktp')->nullable();
    $table->text('alamat_domisili')->nullable();
    $table->string('kode_pos', 10)->nullable();
    $table->string('no_telepon', 20)->nullable();
    $table->string('no_hp', 20)->nullable();
    $table->string('email', 100)->nullable();
    $table->string('email_kampus', 100)->nullable();

    // Kepegawaian
    $table->uuid('jabatan_id')->nullable();
    $table->uuid('unit_kerja_id')->nullable();
    $table->uuid('golongan_id')->nullable();
    $table->uuid('status_kepegawaian_id')->nullable();
    $table->date('tanggal_masuk');
    $table->date('tanggal_pengangkatan')->nullable();
    $table->date('tanggal_pensiun')->nullable();
    $table->date('tanggal_keluar')->nullable();
    $table->enum('alasan_keluar', ['pensiun', 'mengundurkan_diri', 'dipecat', 'meninggal', 'kontrak_habis'])->nullable();

    // Rekening
    $table->uuid('bank_id')->nullable();
    $table->string('no_rekening', 30)->nullable();
    $table->string('nama_rekening', 150)->nullable();

    // Media
    $table->string('foto')->nullable();
    $table->string('tanda_tangan')->nullable();

    $table->boolean('aktif')->default(true);
    $table->timestamps();
    $table->softDeletes();

    $table->foreign('agama_id')->references('id')->on('agama')->nullOnDelete();
    $table->foreign('jabatan_id')->references('id')->on('jabatan')->nullOnDelete();
    $table->foreign('unit_kerja_id')->references('id')->on('unit_kerja')->nullOnDelete();
    $table->foreign('golongan_id')->references('id')->on('golongan')->nullOnDelete();
    $table->foreign('status_kepegawaian_id')->references('id')->on('status_kepegawaian')->nullOnDelete();
    $table->foreign('bank_id')->references('id')->on('bank')->nullOnDelete();
});
```

### `create_riwayat_pendidikan_table`
```php
Schema::create('riwayat_pendidikan', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pegawai_id');
    $table->uuid('pendidikan_id');              // FK ke tabel pendidikan
    $table->string('nama_institusi', 200);
    $table->string('jurusan', 150)->nullable();
    $table->string('gelar', 50)->nullable();    // S.Kom, M.T, dr., dst
    $table->year('tahun_masuk')->nullable();
    $table->year('tahun_lulus')->nullable();
    $table->decimal('ipk', 4, 2)->nullable();
    $table->boolean('pendidikan_terakhir')->default(false);
    $table->string('ijazah_file')->nullable();
    $table->timestamps();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
    $table->foreign('pendidikan_id')->references('id')->on('pendidikan');
});
```

### `create_riwayat_jabatan_table`
```php
Schema::create('riwayat_jabatan', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pegawai_id');
    $table->uuid('jabatan_id');
    $table->uuid('unit_kerja_id');
    $table->date('tanggal_mulai');
    $table->date('tanggal_selesai')->nullable(); // null = masih menjabat
    $table->string('no_sk', 100)->nullable();
    $table->date('tanggal_sk')->nullable();
    $table->string('file_sk')->nullable();
    $table->text('keterangan')->nullable();
    $table->timestamps();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
    $table->foreign('jabatan_id')->references('id')->on('jabatan');
    $table->foreign('unit_kerja_id')->references('id')->on('unit_kerja');
});
```

### `create_riwayat_golongan_table`
```php
Schema::create('riwayat_golongan', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pegawai_id');
    $table->uuid('golongan_id');
    $table->enum('jenis_kenaikan', ['reguler', 'pilihan', 'istimewa'])->nullable();
    $table->date('tanggal_mulai');
    $table->date('tanggal_selesai')->nullable();
    $table->string('no_sk', 100)->nullable();
    $table->date('tanggal_sk')->nullable();
    $table->string('file_sk')->nullable();
    $table->timestamps();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
    $table->foreign('golongan_id')->references('id')->on('golongan');
});
```

### `create_keluarga_pegawai_table`
```php
Schema::create('keluarga_pegawai', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pegawai_id');
    $table->string('nama', 150);
    $table->string('nik', 20)->nullable();
    $table->enum('hubungan', ['suami', 'istri', 'anak', 'orang_tua', 'mertua']);
    $table->enum('jenis_kelamin', ['L', 'P']);
    $table->date('tanggal_lahir')->nullable();
    $table->string('pekerjaan', 100)->nullable();
    $table->boolean('tanggungan')->default(false); // tanggungan pajak
    $table->timestamps();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
});
```

### `create_kontak_darurat_table`
```php
Schema::create('kontak_darurat', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pegawai_id');
    $table->string('nama', 150);
    $table->string('hubungan', 50);
    $table->string('no_hp', 20);
    $table->text('alamat')->nullable();
    $table->timestamps();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
});
```

---

## 3. Presensi & Jadwal

### `create_jadwal_kerja_table`
```php
Schema::create('jadwal_kerja', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('nama', 100);
    $table->time('jam_masuk');
    $table->time('jam_keluar');
    $table->time('toleransi_terlambat')->default('00:15:00'); // 15 menit
    $table->integer('total_jam_kerja');          // dalam menit
    $table->boolean('aktif')->default(true);
    $table->timestamps();
});
```

### `create_jadwal_pegawai_table`
```php
// Penugasan jadwal ke pegawai per hari (bisa shift)
Schema::create('jadwal_pegawai', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pegawai_id');
    $table->uuid('jadwal_kerja_id');
    $table->date('tanggal');
    $table->enum('hari', ['senin','selasa','rabu','kamis','jumat','sabtu','minggu'])->nullable();
    $table->boolean('libur')->default(false);
    $table->timestamps();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
    $table->foreign('jadwal_kerja_id')->references('id')->on('jadwal_kerja');
    $table->unique(['pegawai_id', 'tanggal']);
});
```

### `create_hari_libur_table`
```php
Schema::create('hari_libur', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('nama', 150);
    $table->date('tanggal');
    $table->enum('jenis', ['nasional', 'kampus', 'cuti_bersama'])->default('nasional');
    $table->integer('tahun');
    $table->timestamps();

    $table->index(['tanggal', 'tahun']);
});
```

### `create_presensi_table`
```php
Schema::create('presensi', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pegawai_id');
    $table->date('tanggal');
    $table->time('jam_masuk')->nullable();
    $table->time('jam_keluar')->nullable();
    $table->decimal('latitude_masuk', 10, 8)->nullable();
    $table->decimal('longitude_masuk', 11, 8)->nullable();
    $table->decimal('latitude_keluar', 10, 8)->nullable();
    $table->decimal('longitude_keluar', 11, 8)->nullable();
    $table->string('foto_masuk')->nullable();
    $table->string('foto_keluar')->nullable();
    $table->enum('metode', ['fingerprint', 'rfid', 'face_recognition', 'manual', 'mobile'])->default('manual');
    $table->integer('terlambat')->default(0);    // dalam menit
    $table->integer('pulang_awal')->default(0);  // dalam menit
    $table->enum('status', [
        'hadir', 'terlambat', 'alpha', 'cuti', 'izin',
        'sakit', 'dinas_luar', 'libur', 'wfh'
    ])->default('alpha');
    $table->text('keterangan')->nullable();
    $table->boolean('diverifikasi')->default(false);
    $table->uuid('diverifikasi_oleh')->nullable();
    $table->timestamps();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
    $table->unique(['pegawai_id', 'tanggal']);
    $table->index(['tanggal', 'status']);
});
```

### `create_rekapitulasi_presensi_table`
```php
// Rekapitulasi bulanan (di-generate otomatis)
Schema::create('rekapitulasi_presensi', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pegawai_id');
    $table->integer('bulan');
    $table->integer('tahun');
    $table->integer('hadir')->default(0);
    $table->integer('terlambat')->default(0);
    $table->integer('alpha')->default(0);
    $table->integer('cuti')->default(0);
    $table->integer('izin')->default(0);
    $table->integer('sakit')->default(0);
    $table->integer('dinas_luar')->default(0);
    $table->integer('wfh')->default(0);
    $table->integer('total_menit_terlambat')->default(0);
    $table->integer('hari_kerja_efektif')->default(0);
    $table->timestamps();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
    $table->unique(['pegawai_id', 'bulan', 'tahun']);
});
```

---

## 4. Cuti & Izin

### `create_jenis_cuti_table`
```php
Schema::create('jenis_cuti', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('kode', 20)->unique();
    $table->string('nama', 100);               // Tahunan, Besar, Sakit, Bersalin, Alasan Penting
    $table->integer('maks_hari')->nullable();   // null = tak terbatas
    $table->boolean('berbayar')->default(true);
    $table->boolean('perlu_dokumen')->default(false);
    $table->text('keterangan')->nullable();
    $table->timestamps();
});
```

### `create_kuota_cuti_table`
```php
Schema::create('kuota_cuti', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pegawai_id');
    $table->uuid('jenis_cuti_id');
    $table->integer('tahun');
    $table->integer('kuota');                   // total hari yang berhak
    $table->integer('terpakai')->default(0);
    $table->integer('sisa')->storedAs('kuota - terpakai'); // computed column
    $table->timestamps();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
    $table->foreign('jenis_cuti_id')->references('id')->on('jenis_cuti');
    $table->unique(['pegawai_id', 'jenis_cuti_id', 'tahun']);
});
```

### `create_pengajuan_cuti_table`
```php
Schema::create('pengajuan_cuti', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('no_pengajuan', 50)->unique();
    $table->uuid('pegawai_id');
    $table->uuid('jenis_cuti_id');
    $table->date('tanggal_mulai');
    $table->date('tanggal_selesai');
    $table->integer('jumlah_hari');
    $table->text('alasan');
    $table->string('dokumen_pendukung')->nullable();
    $table->uuid('pejabat_pengganti_id')->nullable(); // pegawai pengganti
    $table->enum('status', ['draft', 'diajukan', 'disetujui', 'ditolak', 'dibatalkan'])->default('draft');
    $table->uuid('disetujui_oleh')->nullable();
    $table->datetime('disetujui_pada')->nullable();
    $table->text('catatan_atasan')->nullable();
    $table->timestamps();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
    $table->foreign('jenis_cuti_id')->references('id')->on('jenis_cuti');
    $table->foreign('pejabat_pengganti_id')->references('id')->on('pegawai')->nullOnDelete();
});
```

---

## 5. Penggajian

### `create_komponen_gaji_table`
```php
Schema::create('komponen_gaji', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('kode', 20)->unique();
    $table->string('nama', 100);
    $table->enum('jenis', ['pendapatan', 'potongan']);
    $table->enum('tipe', ['tetap', 'variabel', 'persentase'])->default('tetap');
    $table->decimal('nilai_default', 15, 2)->default(0);
    $table->boolean('kena_pajak')->default(false);
    $table->boolean('kena_bpjs')->default(false);
    $table->integer('urutan')->default(0);       // urutan tampil di slip gaji
    $table->boolean('aktif')->default(true);
    $table->timestamps();
});
```

### `create_konfigurasi_gaji_pegawai_table`
```php
// Komponen gaji yang berlaku untuk pegawai tertentu
Schema::create('konfigurasi_gaji_pegawai', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pegawai_id');
    $table->uuid('komponen_gaji_id');
    $table->decimal('nilai', 15, 2)->default(0);
    $table->date('berlaku_mulai');
    $table->date('berlaku_sampai')->nullable();
    $table->boolean('aktif')->default(true);
    $table->timestamps();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
    $table->foreign('komponen_gaji_id')->references('id')->on('komponen_gaji');
});
```

### `create_penggajian_table`
```php
// Header slip gaji per periode
Schema::create('penggajian', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->integer('bulan');
    $table->integer('tahun');
    $table->enum('status', ['draft', 'diproses', 'disetujui', 'dibayar'])->default('draft');
    $table->date('tanggal_bayar')->nullable();
    $table->uuid('dibuat_oleh')->nullable();
    $table->uuid('disetujui_oleh')->nullable();
    $table->timestamps();

    $table->unique(['bulan', 'tahun']);
});
```

### `create_detail_penggajian_table`
```php
// Slip gaji per pegawai per periode
Schema::create('detail_penggajian', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('penggajian_id');
    $table->uuid('pegawai_id');
    $table->decimal('gaji_pokok', 15, 2)->default(0);
    $table->decimal('total_pendapatan', 15, 2)->default(0);
    $table->decimal('total_potongan', 15, 2)->default(0);
    $table->decimal('gaji_bersih', 15, 2)->default(0);
    $table->decimal('pajak_pph21', 15, 2)->default(0);
    $table->decimal('potongan_bpjs_kes', 15, 2)->default(0);
    $table->decimal('potongan_bpjs_tk', 15, 2)->default(0);
    $table->boolean('sudah_ditransfer')->default(false);
    $table->string('no_rekening_tujuan', 30)->nullable();
    $table->string('bank_tujuan', 50)->nullable();
    $table->timestamps();

    $table->foreign('penggajian_id')->references('id')->on('penggajian')->cascadeOnDelete();
    $table->foreign('pegawai_id')->references('id')->on('pegawai');
    $table->unique(['penggajian_id', 'pegawai_id']);
});
```

### `create_item_penggajian_table`
```php
// Rincian setiap komponen dalam slip gaji
Schema::create('item_penggajian', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('detail_penggajian_id');
    $table->uuid('komponen_gaji_id');
    $table->string('nama_komponen', 100);        // snapshot nama saat proses
    $table->enum('jenis', ['pendapatan', 'potongan']);
    $table->decimal('nilai', 15, 2)->default(0);
    $table->timestamps();

    $table->foreign('detail_penggajian_id')->references('id')->on('detail_penggajian')->cascadeOnDelete();
    $table->foreign('komponen_gaji_id')->references('id')->on('komponen_gaji');
});
```

---

## 6. Kinerja (SKP / Penilaian)

### `create_periode_penilaian_table`
```php
Schema::create('periode_penilaian', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('nama', 100);
    $table->enum('jenis', ['tahunan', 'semesteran', 'triwulan'])->default('tahunan');
    $table->date('tanggal_mulai');
    $table->date('tanggal_selesai');
    $table->boolean('aktif')->default(false);
    $table->timestamps();
});
```

### `create_penilaian_kinerja_table`
```php
Schema::create('penilaian_kinerja', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pegawai_id');
    $table->uuid('periode_id');
    $table->uuid('penilai_id');                  // atasan langsung
    $table->decimal('nilai_skp', 5, 2)->nullable();        // 0-100
    $table->decimal('nilai_perilaku', 5, 2)->nullable();
    $table->decimal('nilai_akhir', 5, 2)->nullable();
    $table->enum('predikat', [
        'sangat_baik', 'baik', 'cukup', 'kurang', 'sangat_kurang'
    ])->nullable();
    $table->text('catatan_penilai')->nullable();
    $table->text('catatan_pegawai')->nullable();
    $table->enum('status', ['draft', 'diajukan', 'dinilai', 'selesai'])->default('draft');
    $table->timestamps();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
    $table->foreign('periode_id')->references('id')->on('periode_penilaian');
    $table->foreign('penilai_id')->references('id')->on('pegawai');
    $table->unique(['pegawai_id', 'periode_id']);
});
```

### `create_target_kinerja_table`
```php
Schema::create('target_kinerja', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('penilaian_id');
    $table->string('uraian_kegiatan', 255);
    $table->string('satuan', 50);               // dokumen, kegiatan, jam, dll
    $table->decimal('target_kuantitas', 10, 2);
    $table->decimal('realisasi_kuantitas', 10, 2)->default(0);
    $table->decimal('nilai', 5, 2)->nullable();
    $table->timestamps();

    $table->foreign('penilaian_id')->references('id')->on('penilaian_kinerja')->cascadeOnDelete();
});
```

---

## 7. Pelatihan & Pengembangan

### `create_jenis_pelatihan_table`
```php
Schema::create('jenis_pelatihan', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('nama', 100);
    $table->enum('jenis', ['internal', 'eksternal', 'online', 'seminar', 'workshop'])->default('internal');
    $table->timestamps();
});
```

### `create_pelatihan_table`
```php
Schema::create('pelatihan', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('nama', 200);
    $table->uuid('jenis_pelatihan_id');
    $table->string('penyelenggara', 200)->nullable();
    $table->date('tanggal_mulai');
    $table->date('tanggal_selesai');
    $table->integer('jam_pelatihan')->nullable(); // JP (Jam Pelatihan)
    $table->string('tempat', 200)->nullable();
    $table->decimal('biaya', 15, 2)->default(0);
    $table->text('deskripsi')->nullable();
    $table->timestamps();

    $table->foreign('jenis_pelatihan_id')->references('id')->on('jenis_pelatihan');
});
```

### `create_peserta_pelatihan_table`
```php
Schema::create('peserta_pelatihan', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pelatihan_id');
    $table->uuid('pegawai_id');
    $table->enum('status', ['diusulkan', 'disetujui', 'mengikuti', 'lulus', 'tidak_lulus'])->default('diusulkan');
    $table->decimal('nilai', 5, 2)->nullable();
    $table->string('sertifikat_file')->nullable();
    $table->string('no_sertifikat', 100)->nullable();
    $table->timestamps();

    $table->foreign('pelatihan_id')->references('id')->on('pelatihan')->cascadeOnDelete();
    $table->foreign('pegawai_id')->references('id')->on('pegawai');
    $table->unique(['pelatihan_id', 'pegawai_id']);
});
```

---

## 8. Dokumen & SK

### `create_jenis_dokumen_table`
```php
Schema::create('jenis_dokumen', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('kode', 20)->unique();
    $table->string('nama', 100);
    // SK Pengangkatan, SK Kenaikan Pangkat, SK Pensiun, SK Tugas, dll
    $table->timestamps();
});
```

### `create_dokumen_pegawai_table`
```php
Schema::create('dokumen_pegawai', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pegawai_id');
    $table->uuid('jenis_dokumen_id');
    $table->string('no_dokumen', 100)->nullable();
    $table->string('judul', 200);
    $table->date('tanggal_dokumen')->nullable();
    $table->date('tanggal_berlaku')->nullable();
    $table->date('tanggal_kadaluarsa')->nullable();
    $table->string('file', 255)->nullable();
    $table->text('keterangan')->nullable();
    $table->timestamps();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
    $table->foreign('jenis_dokumen_id')->references('id')->on('jenis_dokumen');
    $table->index(['pegawai_id', 'jenis_dokumen_id']);
});
```

---

## 9. Penghargaan & Sanksi

### `create_penghargaan_table`
```php
Schema::create('penghargaan', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pegawai_id');
    $table->string('jenis', 100);               // Satyalancana, Pegawai Terbaik, dll
    $table->string('nama', 200);
    $table->string('pemberi', 150)->nullable();
    $table->date('tanggal');
    $table->string('file_sk')->nullable();
    $table->text('keterangan')->nullable();
    $table->timestamps();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
});
```

### `create_sanksi_table`
```php
Schema::create('sanksi', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pegawai_id');
    $table->enum('jenis', [
        'teguran_lisan', 'teguran_tertulis', 'pernyataan_tidak_puas',
        'penundaan_kenaikan_gaji', 'penundaan_kenaikan_pangkat',
        'penurunan_pangkat', 'pembebasan_jabatan', 'pemberhentian'
    ]);
    $table->text('alasan');
    $table->string('no_sk', 100)->nullable();
    $table->date('tanggal_sk')->nullable();
    $table->date('tanggal_mulai');
    $table->date('tanggal_selesai')->nullable();
    $table->string('file_sk')->nullable();
    $table->timestamps();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
});
```

---

## 10. Sistem & Pengguna

### `create_users_table` *(extend default Laravel)*
```php
Schema::create('users', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('pegawai_id')->nullable()->unique(); // null = admin sistem
    $table->string('username', 50)->unique();
    $table->string('email', 100)->unique();
    $table->string('password');
    $table->boolean('aktif')->default(true);
    $table->datetime('last_login_at')->nullable();
    $table->string('last_login_ip', 45)->nullable();
    $table->rememberToken();
    $table->timestamps();
    $table->softDeletes();

    $table->foreign('pegawai_id')->references('id')->on('pegawai')->nullOnDelete();
});
```

### `create_roles_table`
```php
Schema::create('roles', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('nama', 100)->unique();
    // super_admin, admin_hr, kepala_unit, pegawai, keuangan
    $table->string('deskripsi')->nullable();
    $table->timestamps();
});
```

### `create_permissions_table`
```php
Schema::create('permissions', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('nama', 100)->unique();      // pegawai.create, gaji.view, dst
    $table->string('modul', 50);
    $table->timestamps();
});
```

### `create_role_user_table`
```php
Schema::create('role_user', function (Blueprint $table) {
    $table->uuid('user_id');
    $table->uuid('role_id');
    $table->primary(['user_id', 'role_id']);
    $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
    $table->foreign('role_id')->references('id')->on('roles')->cascadeOnDelete();
});
```

### `create_permission_role_table`
```php
Schema::create('permission_role', function (Blueprint $table) {
    $table->uuid('permission_id');
    $table->uuid('role_id');
    $table->primary(['permission_id', 'role_id']);
    $table->foreign('permission_id')->references('id')->on('permissions')->cascadeOnDelete();
    $table->foreign('role_id')->references('id')->on('roles')->cascadeOnDelete();
});
```

### `create_audit_logs_table`
```php
// Pencatatan semua aktivitas penting
Schema::create('audit_logs', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('user_id')->nullable();
    $table->string('model_type', 100)->nullable();  // App\Models\Pegawai
    $table->uuid('model_id')->nullable();
    $table->string('event', 50);                    // created, updated, deleted
    $table->json('nilai_lama')->nullable();
    $table->json('nilai_baru')->nullable();
    $table->string('ip_address', 45)->nullable();
    $table->string('user_agent')->nullable();
    $table->timestamp('created_at')->useCurrent();

    $table->index(['model_type', 'model_id']);
    $table->index(['user_id', 'created_at']);
});
```

---

## Tips Implementasi

**UUID sebagai Primary Key** — tambahkan trait berikut di setiap model:
```php
use Illuminate\Support\Str;

protected static function booted(): void
{
    static::creating(fn ($model) => $model->id = Str::uuid());
}

protected $keyType = 'string';
public $incrementing = false;
```

**Urutan `php artisan migrate`** — pastikan tabel referensi dibuat lebih dahulu:
```
agama → pendidikan → bank → golongan
→ status_kepegawaian → jabatan → unit_kerja
→ pegawai (kemudian update FK kepala_unit)
→ semua tabel turunan pegawai
→ users → roles → permissions
```

**Kepala Unit (circular FK)** — karena `unit_kerja.kepala_unit_id` merujuk `pegawai` dan `pegawai.unit_kerja_id` merujuk `unit_kerja`, buat tabel keduanya dulu tanpa FK satu sama lain, lalu tambahkan FK via migration terpisah:
```php
Schema::table('unit_kerja', function (Blueprint $table) {
    $table->foreign('kepala_unit_id')->references('id')->on('pegawai')->nullOnDelete();
});
```