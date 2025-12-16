<?php

namespace App\Http\Controllers\Backend\Absensi;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    // Berapa lama QR dianggap valid (detik). Default 365 hari.
    protected int $defaultTtl = 365 * 24 * 60 * 60;

    protected function getAppKeyForHmac(): string
    {
        $key = config('app.key') ?? env('APP_KEY');

        // Jika APP_KEY diawali "base64:", decode
        if (str_starts_with($key, 'base64:')) {
            return base64_decode(substr($key, 7));
        }
        return $key;
    }

    protected function computeHmac(string $userId, string $month, string $issuedAt): string
    {
        $data = "{$userId}|{$month}|{$issuedAt}";
        $key = $this->getAppKeyForHmac();
        return hash_hmac('sha256', $data, $key);
    }

    public function verify(Request $request, $userId, $month, $issued, $hash)
    {
        // Sanity
        if (!is_numeric($issued)) {
            abort(400, 'Invalid issued timestamp');
        }

        // recompute signature
        $expected = $this->computeHmac($userId, $month, $issued);

        $isValid = hash_equals($expected, $hash);

        // Check expiry (optional)
        $issuedTs = (int) $issued;
        $now = time();
        $age = $now - $issuedTs;
        $ttl = (int) config('absensi.qr_ttl_seconds', $this->defaultTtl); // bisa set di config/absensi.php
        $isExpired = $age > $ttl;

        // Ambil data user & absensi (bulan terkait)
        $user = User::find($userId);
        $attendances = collect();
        if ($user) {
            $attendances = Attendance::where('user_id', $userId)
                ->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$month])
                ->orderBy('created_at')
                ->get();
        }

        return view('admin.absensi.verify', [
            'user' => $user,
            'month' => $month,
            'issued' => $issuedTs,
            'hash' => $hash,
            'isValid' => $isValid,
            'isExpired' => $isExpired,
            'ttl' => $ttl,
            'attendances' => $attendances,
            'verifiedAt' => now()->toDateTimeString()
        ]);
    }
}
