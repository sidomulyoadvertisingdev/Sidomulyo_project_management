<?php

namespace App\Enums;

class RoleEnum
{
    public const SUPER_ADMIN = 'Super Admin';
    public const ADMIN = 'Admin';
    public const MANAGER = 'Manager';
    public const STAFF = 'Staff';
    public const KEUANGAN = 'Keuangan';
    public const PRODUKSI = 'Produksi';
    public const MARKETING = 'Marketing';
    public const KELAYEN = 'Kelayen';
    public const MANPOWER = 'Manpower';
    public const RESELLER = 'Reseller'; // ✅ role baru ditambahkan

    /**
     * Ambil semua role yang tersedia
     */
    public static function all(): array
    {
        return [
            self::SUPER_ADMIN,
            self::ADMIN,
            self::MANAGER,
            self::STAFF,
            self::KEUANGAN,
            self::PRODUKSI,
            self::MARKETING,
            self::KELAYEN,
            self::MANPOWER,
            self::RESELLER, // ✅ tambahkan ke daftar enum
        ];
    }
}
