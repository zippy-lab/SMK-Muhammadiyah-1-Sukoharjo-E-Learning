<?php

namespace App\Domain\Identity\Enums;

enum RoleEnum: string
{
    case SUPER_ADMIN = 'super_admin';
    case SCHOOL_ADMIN = 'admin_sekolah';
    case PRINCIPAL = 'kepala_sekolah';
    case CURRICULUM_HEAD = 'wakasek_kurikulum';
    case VOCATIONAL_HEAD = 'kepala_program_keahlian';
    case TEACHER = 'guru';
    case HOMEROOM_TEACHER = 'wali_kelas';
    case STUDENT = 'siswa';
    case PARENT = 'orang_tua';

    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'Super Admin',
            self::SCHOOL_ADMIN => 'Admin Sekolah',
            self::PRINCIPAL => 'Kepala Sekolah',
            self::CURRICULUM_HEAD => 'Wakasek Kurikulum',
            self::VOCATIONAL_HEAD => 'Kepala Program Keahlian',
            self::TEACHER => 'Guru',
            self::HOMEROOM_TEACHER => 'Wali Kelas',
            self::STUDENT => 'Siswa',
            self::PARENT => 'Orang Tua / Wali',
        };
    }
}

