<?php

namespace App\Http\Controllers;

use App\Services\AttendanceService;
use App\Services\QrTokenService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrAttendanceController extends Controller
{
    protected QrTokenService $qrTokenService;

    protected AttendanceService $attendanceService;

    // Inject ទាំង QrTokenService និង AttendanceService
    public function __construct(QrTokenService $qrTokenService, AttendanceService $attendanceService)
    {
        $this->qrTokenService = $qrTokenService;
        $this->attendanceService = $attendanceService;
    }

    public function showKiosk()
    {
        return view('admin.qr.kiosk');
    }

    public function getActiveToken(Request $request)
    {
        $tokenData = $this->qrTokenService->generateToken(auth()->id());

        $svgQrCode = base64_encode(
            QrCode::format('svg')
                ->size(320)
                ->errorCorrection('H')
                ->margin(1)
                ->generate($tokenData['raw_token'])
        );

        return response()->json([
            'qr_svg' => 'data:image/svg+xml;base64,'.$svgQrCode,
            'seconds_remaining' => $tokenData['seconds_remaining'],
            'expires_at' => $tokenData['expires_at'],
        ]);
    }

    public function verifyScan(Request $request)
    {
        $request->validate([
            'qr_token' => ['required', 'string'],
        ]);

        $user = auth()->user();

        // ១. Rate Limiting (អតិបរមា ១០ ដង/នាទី ក្នុងម្នាក់)
        $throttleKey = 'scan-attempt:'.$user->id;
        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return response()->json([
                'success' => false,
                'message' => "លោកអ្នកបានស្កេនញឹកញាប់ពេក។ សូមរង់ចាំ {$seconds} វិនាទីសិន។",
            ], 429);
        }
        RateLimiter::hit($throttleKey, 60);

        // ២. ផ្ទៀងផ្ទាត់ QR Token លើ Server[cite: 6]
        $validation = $this->qrTokenService->validateToken($request->qr_token);
        if (! $validation['is_valid']) {
            return response()->json([
                'success' => false,
                'message' => $validation['message'],
            ], 422);
        }

        // ៣. ដំណើរការកត់ត្រាវត្តមានតាម Business Logic ក្នុង AttendanceService[cite: 2]
        try {
            $attendanceResult = $this->attendanceService->recordAttendance(
                $user,
                $request->ip(),
                $request->userAgent()
            );

            return response()->json([
                'success' => true,
                'message' => $attendanceResult['message'],
                'data' => $attendanceResult,
                'staff_name' => $user->name,
                'timestamp' => now('Asia/Phnom_Penh')->format('H:i:s d-m-Y'),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
