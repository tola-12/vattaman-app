<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\SystemSetting;
use App\Services\AttendanceService;
use App\Services\QrTokenService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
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

    public function showKiosk(Request $request): View
    {
        $rotationSeconds = max(5, (int) SystemSetting::get('qr.rotation_seconds', 30));
        $today = Carbon::now('Asia/Phnom_Penh')->toDateString();

        $todayCheckedInCount = AttendanceRecord::where('attendance_date', $today)
            ->whereIn('overall_status', ['PRESENT', 'LATE', 'HALF_DAY'])
            ->count();

        $viewData = [
            'rotationSeconds' => $rotationSeconds,
            'todayCheckedInCount' => $todayCheckedInCount,
        ];

        if ($request->query('mode') === 'tv') {
            return view('admin.qr.tv', $viewData);
        }

        return view('admin.qr.kiosk', $viewData);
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
        $validated = $request->validate([
            'qr_token' => ['required', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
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

        // ២. ផ្ទៀងផ្ទាត់ QR Token លើ Server
        $validation = $this->qrTokenService->validateToken($validated['qr_token']);
        if (! $validation['is_valid']) {
            return response()->json([
                'success' => false,
                'message' => $validation['message'],
            ], 422);
        }

        // ៣. ផ្ទៀងផ្ទាត់ទីតាំង GPS Geofencing (បើ Admin បានបើកដំណើរការ)
        if (SystemSetting::get('geofence.enabled', '0') === '1') {
            $officeLat = SystemSetting::get('geofence.office_lat');
            $officeLng = SystemSetting::get('geofence.office_lng');
            $radiusMeters = max(10, (int) SystemSetting::get('geofence.radius_meters', 150));

            if ($officeLat !== null && $officeLng !== null && $officeLat !== '' && $officeLng !== '') {
                if (! isset($validated['latitude'], $validated['longitude'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'សូមបើកសិទ្ធិទីតាំង (GPS / Location) លើឧបករណ៍របស់អ្នក ដើម្បីស្កេនវត្តមាន!',
                    ], 422);
                }

                $distanceMeters = $this->calculateDistanceMeters(
                    (float) $validated['latitude'],
                    (float) $validated['longitude'],
                    (float) $officeLat,
                    (float) $officeLng
                );

                if ($distanceMeters > $radiusMeters) {
                    $roundedDistance = (int) round($distanceMeters);

                    return response()->json([
                        'success' => false,
                        'message' => "អ្នកស្ថិតនៅឆ្ងាយពីការិយាល័យ ({$roundedDistance}m)។ សូមចូលក្នុងរង្វង់ {$radiusMeters}m ដើម្បីស្កេន!",
                    ], 422);
                }
            }
        }

        // ៤. ដំណើរការកត់ត្រាវត្តមានតាម Business Logic ក្នុង AttendanceService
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

    /**
     * គណនាចម្ងាយរវាងចំណុច GPS ២ ដោយប្រើរូបមន្ត Haversine (គិតជា ម៉ែត្រ)
     */
    private function calculateDistanceMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371000.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
