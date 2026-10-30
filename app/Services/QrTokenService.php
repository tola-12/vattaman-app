<?php

namespace App\Services;

use App\Models\QrToken;
use App\Models\SystemSetting;
use Illuminate\Support\Str;

class QrTokenService
{
    /**
     * បង្កើត Dynamic Token ថ្មី (Raw Token បញ្ជូនទៅ UI, SHA-256 Hash រក្សាទុកក្នុង DB)
     */
    public function generateToken(?int $userId = null): array
    {
        // ១. បង្កើត Random String ដែលមាន Entropy ខ្ពស់ (64 តួអក្សរ = 256-bit)
        $rawToken = Str::random(64);

        // ២. Hash ជា SHA-256 មុននឹងរក្សាទុកក្នុង Database
        $tokenHash = hash('sha256', $rawToken);

        // ៣. ទាញយក Rotation/Expiration Seconds ពី System Settings (លំនាំដើម 30 វិនាទី)
        $rotationSeconds = (int) SystemSetting::get('qr.rotation_seconds', 30);
        $expiresAt = now()->addSeconds($rotationSeconds);

        // ៤. រក្សាទុកក្នុង DB
        $qrToken = QrToken::create([
            'token_hash' => $tokenHash,
            'created_by_user_id' => $userId,
            'expires_at' => $expiresAt,
            'is_consumed' => false,
        ]);

        return [
            'raw_token' => $rawToken,
            'expires_at' => $expiresAt->toIso8601String(),
            'seconds_remaining' => $rotationSeconds,
        ];
    }

    /**
     * ផ្ទៀងផ្ទាត់ភាពត្រឹមត្រូវនៃ Raw Token លើ Server-side
     */
    public function validateToken(string $rawToken): array
    {
        $tokenHash = hash('sha256', $rawToken);

        $qrToken = QrToken::where('token_hash', $tokenHash)->first();

        if (! $qrToken) {
            return [
                'is_valid' => false,
                'message' => 'កូដ QR មិនត្រឹមត្រូវឡើយ (Invalid QR Token)!',
            ];
        }

        if ($qrToken->isExpired()) {
            return [
                'is_valid' => false,
                'message' => 'កូដ QR បានផុតកំណត់សុពលភាពហើយ សូមស្កេនកូដថ្មីឡើងវិញ (Expired QR Token)!',
            ];
        }

        return [
            'is_valid' => true,
            'token_record' => $qrToken,
            'message' => 'Token ត្រឹមត្រូវ។',
        ];
    }
}
