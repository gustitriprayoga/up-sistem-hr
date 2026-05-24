<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

#[Fillable(['name', 'username', 'email', 'password', 'user_detail_id', 'aktif', 'last_login_at', 'last_login_ip'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasUuids, HasRoles, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function userDetail()
    {
        return $this->belongsTo(UserDetail::class, 'user_detail_id');
    }

    /**
     * Check if user profile is complete
     */
    public function isProfileComplete(): bool
    {
        if (!$this->user_detail_id || !$this->userDetail) {
            return false;
        }

        $detail = $this->userDetail;
        $mandatoryFields = [
            'nama_lengkap', 
            'nik', 
            'tempat_lahir', 
            'tanggal_lahir', 
            'jenis_kelamin', 
            'agama_id', 
            'no_hp', 
            'alamat_ktp',
            'bank_id', 
            'no_rekening'
        ];

        foreach ($mandatoryFields as $field) {
            if (empty($detail->$field)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Determine if the user needs to complete their profile
     * Only enforced for dosen, pegawai, and mahasiswa
     */
    public function needsProfileCompletionCheck(): bool
    {
        // Jika admin atau pimpinan, lewati pengecekan ini
        if ($this->hasAnyRole(['admin', 'pimpinan_hr', 'keuangan'])) {
            return false;
        }

        // Hanya untuk dosen, pegawai, dan mahasiswa
        if ($this->hasAnyRole(['dosen', 'pegawai', 'mahasiswa'])) {
            return !$this->isProfileComplete();
        }

        return false;
    }
}
