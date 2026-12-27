<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WorkSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WorkScheduleController extends Controller
{
    public function index()
    {
        $schedules = WorkSchedule::with('sessions')->latest()->get();
        $staffMembers = User::where('is_active', true)
            ->whereHas('role', fn ($q) => $q->where('name', 'staff'))
            ->with(['department', 'scheduleAssignments.workSchedule'])
            ->orderBy('name')
            ->get();

        return view('admin.schedules.index', compact('schedules', 'staffMembers'));
    }

    // បង្កើតកាលវិភាគម៉ោងធ្វើការថ្មី (ឧ. 7am-11am, 1pm-5pm)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'has_morning' => ['nullable'],
            'morning_start' => ['required_with:has_morning', 'nullable', 'date_format:H:i'],
            'morning_end' => ['required_with:has_morning', 'nullable', 'date_format:H:i', 'after:morning_start'],
            'has_afternoon' => ['nullable'],
            'afternoon_start' => ['required_with:has_afternoon', 'nullable', 'date_format:H:i'],
            'afternoon_end' => ['required_with:has_afternoon', 'nullable', 'date_format:H:i', 'after:afternoon_start'],
        ], [
            'name.required' => 'សូមបញ្ចូលឈ្មោះកាលវិភាគ (ឧ. វេនព្រឹក 7am-11am, រសៀល 1pm-5pm)',
        ]);

        if (! $request->has('has_morning') && ! $request->has('has_afternoon')) {
            return back()->withErrors(['error' => 'សូមជ្រើសរើសយ៉ាងហោចណាស់ ១ វេន (ព្រឹក ឬ រសៀល)។']);
        }

        DB::transaction(function () use ($request, $validated) {
            $scheduleData = ['name' => $validated['name']];
            if (Schema::hasColumn('work_schedules', 'is_active')) {
                $scheduleData['is_active'] = true;
            }

            $schedule = WorkSchedule::create($scheduleData);

            if ($request->has('has_morning')) {
                $start = Carbon::createFromFormat('H:i', $validated['morning_start']);
                $end = Carbon::createFromFormat('H:i', $validated['morning_end']);

                $schedule->sessions()->create([
                    'session_type' => 'MORNING',
                    'start_time' => $start->format('H:i:s'),
                    'end_time' => $end->format('H:i:s'),
                    'scan_start_time' => $start->copy()->subMinutes(30)->format('H:i:s'),
                    'scan_end_time' => $end->copy()->addMinutes(30)->format('H:i:s'),
                ]);
            }

            if ($request->has('has_afternoon')) {
                $start = Carbon::createFromFormat('H:i', $validated['afternoon_start']);
                $end = Carbon::createFromFormat('H:i', $validated['afternoon_end']);

                $schedule->sessions()->create([
                    'session_type' => 'AFTERNOON',
                    'start_time' => $start->format('H:i:s'),
                    'end_time' => $end->format('H:i:s'),
                    'scan_start_time' => $start->copy()->subMinutes(30)->format('H:i:s'),
                    'scan_end_time' => $end->copy()->addMinutes(30)->format('H:i:s'),
                ]);
            }
        });

        return back()->with('success', 'បានបង្កើតកាលវិភាគម៉ោងធ្វើការថ្មីដោយជោគជ័យ!');
    }

    // កំណត់វេនធ្វើការឱ្យបុគ្គលិក (Assign Schedule to Staff)
    public function assignToStaff(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'work_schedule_id' => ['required', 'exists:work_schedules,id'],
            'effective_date' => ['required', 'date'],
        ]);

        $user = User::findOrFail($validated['user_id']);

        // បិទកាលវិភាគចាស់ដែលកំពុងប្រើ (ប្រសិនបើមាន)
        $user->scheduleAssignments()
            ->whereNull('end_date')
            ->update(['end_date' => now()->subDay()->toDateString()]);

        // បង្កើតការកំណត់ថ្មី
        $user->scheduleAssignments()->create([
            'work_schedule_id' => $validated['work_schedule_id'],
            'effective_date' => $validated['effective_date'],
            'end_date' => null,
        ]);

        return back()->with('success', "បានកំណត់ម៉ោងធ្វើការថ្មីជូន {$user->name} ដោយជោគជ័យ!");
    }
}
