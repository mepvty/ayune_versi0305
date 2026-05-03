<?php

namespace App\Enums;

enum ProductStatus: string
{
    case Draft         = 'draft';
    case UnderReview   = 'under_review';
    case Aktif         = 'aktif';
    case Nonaktif      = 'nonaktif';
    case Terjual       = 'terjual';
    case PerluDitinjau = 'perlu_ditinjau';  // admin tolak → seller harus revisi/hapus

    public function label(): string
    {
        return match($this) {
            self::Draft         => 'Draft',
            self::UnderReview   => 'Sedang Diperiksa',
            self::Aktif         => 'Live',
            self::Nonaktif      => 'Diarsipkan',
            self::Terjual       => 'Terjual',
            self::PerluDitinjau => 'Perlu Ditinjau',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Draft         => 'badge-secondary',
            self::UnderReview   => 'badge-warning',
            self::Aktif         => 'badge-success',
            self::Nonaktif      => 'badge-danger',
            self::Terjual       => 'badge-info',
            self::PerluDitinjau => 'badge-danger',
        };
    }
}