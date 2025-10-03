<?php

namespace App\Services\Activities;

use App\Models\Activity;
use Illuminate\Support\Collection;

class ActivityService
{
    /**
     * Tambah aktivitas baru.
     */
    public static function add(string $type, string $title, $subject = null, ?int $userId = null): Activity
    {
        // ✅ Pastikan userId valid, kalau kosong/0 → jadikan null
        $finalUserId = ($userId && $userId > 0) ? $userId : (auth()->check() ? auth()->id() : null);

        return Activity::create([
            'type'         => $type,
            'title'        => $title,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject->id ?? null,
            'user_id'      => $finalUserId,
        ]);
    }

    /**
     * Ambil semua aktivitas terbaru (untuk Admin).
     */
    public static function getAllActivities(int $limit = 10): Collection
    {
        return Activity::latest('created_at')
            ->take($limit)
            ->get();
    }

    /**
     * Ambil aktivitas berdasarkan user_id.
     * (untuk Marketing/Staff → hanya lihat aktivitasnya sendiri)
     */
    public static function getUserActivities(int $userId, int $limit = 10): Collection
    {
        return Activity::where('user_id', $userId)
            ->latest('created_at')
            ->take($limit)
            ->get();
    }
}
