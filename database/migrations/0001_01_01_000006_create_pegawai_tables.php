<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nip', 30)->unique()->nullable();
            $table->string('nik', 20)->unique()->nullable();
            $table->string('nidn', 20)->unique()->nullable();
            $table->string('npwp', 20)->nullable();
            $table->string('bpjs_kes', 30)->nullable();
            $table->string('bpjs_tk', 30)->nullable();

            $table->string('nama_lengkap', 150);
            $table->string('nama_panggilan', 50)->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->uuid('agama_id')->nullable();
            $table->enum('status_perkawinan', ['belum_kawin', 'kawin', 'cerai_hidup', 'cerai_mati'])->default('belum_kawin');
            $table->integer('jumlah_tanggungan')->default(0);

            $table->text('alamat_ktp')->nullable();
            $table->text('alamat_domisili')->nullable();
            $table->string('kode_pos', 10)->nullable();
            $table->string('no_telepon', 20)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('email_kampus', 100)->nullable();

            $table->uuid('jabatan_id')->nullable();
            $table->uuid('fakultas_id')->nullable();
            $table->uuid('prodi_id')->nullable();
            $table->string('unit_kerja_non_akademik', 150)->nullable();
            $table->string('divisi', 150)->nullable();
            $table->uuid('golongan_id')->nullable();
            $table->uuid('status_kepegawaian_id')->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->date('tanggal_pengangkatan')->nullable();
            $table->date('tanggal_pensiun')->nullable();
            $table->date('tanggal_keluar')->nullable();
            $table->enum('alasan_keluar', ['pensiun', 'mengundurkan_diri', 'dipecat', 'meninggal', 'kontrak_habis'])->nullable();

            $table->uuid('bank_id')->nullable();
            $table->string('no_rekening', 30)->nullable();
            $table->string('nama_rekening', 150)->nullable();

            $table->string('foto')->nullable();
            $table->string('tanda_tangan')->nullable();

            $table->boolean('aktif')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('agama_id')->references('id')->on('agama')->nullOnDelete();
            $table->foreign('jabatan_id')->references('id')->on('jabatan')->nullOnDelete();
            $table->foreign('fakultas_id')->references('id')->on('fakultas')->nullOnDelete();
            $table->foreign('prodi_id')->references('id')->on('prodi')->nullOnDelete();
            $table->foreign('golongan_id')->references('id')->on('golongan')->nullOnDelete();
            $table->foreign('status_kepegawaian_id')->references('id')->on('status_kepegawaian')->nullOnDelete();
            $table->foreign('bank_id')->references('id')->on('bank')->nullOnDelete();
        });

        Schema::create('riwayat_pendidikan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('pegawai_id');
            $table->uuid('pendidikan_id');
            $table->string('nama_institusi', 200);
            $table->string('jurusan', 150)->nullable();
            $table->string('gelar', 50)->nullable();
            $table->year('tahun_masuk')->nullable();
            $table->year('tahun_lulus')->nullable();
            $table->decimal('ipk', 4, 2)->nullable();
            $table->boolean('pendidikan_terakhir')->default(false);
            $table->string('ijazah_file')->nullable();
            $table->timestamps();

            $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
            $table->foreign('pendidikan_id')->references('id')->on('pendidikan');
        });

        Schema::create('riwayat_jabatan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('pegawai_id');
            $table->uuid('jabatan_id');
            $table->uuid('fakultas_id')->nullable();
            $table->uuid('prodi_id')->nullable();
            $table->string('unit_kerja_non_akademik')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->string('no_sk', 100)->nullable();
            $table->date('tanggal_sk')->nullable();
            $table->string('file_sk')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
            $table->foreign('jabatan_id')->references('id')->on('jabatan');
            $table->foreign('fakultas_id')->references('id')->on('fakultas')->nullOnDelete();
            $table->foreign('prodi_id')->references('id')->on('prodi')->nullOnDelete();
        });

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

        Schema::create('keluarga_pegawai', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('pegawai_id');
            $table->string('nama', 150);
            $table->string('nik', 20)->nullable();
            $table->enum('hubungan', ['suami', 'istri', 'anak', 'orang_tua', 'mertua']);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir')->nullable();
            $table->string('pekerjaan', 100)->nullable();
            $table->boolean('tanggungan')->default(false);
            $table->timestamps();

            $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
        });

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
    }

    public function down(): void
    {
        Schema::dropIfExists('kontak_darurat');
        Schema::dropIfExists('keluarga_pegawai');
        Schema::dropIfExists('riwayat_golongan');
        Schema::dropIfExists('riwayat_jabatan');
        Schema::dropIfExists('riwayat_pendidikan');
        Schema::dropIfExists('pegawai');
    }
};