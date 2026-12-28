<?php

namespace App\Http\Controllers;

use App\Models\AttendanceAdjustment;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use App\Models\UserScheduleAssignment;
use App\Models\WorkSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    // ១. បង្ហាញបញ្ជីបុគ្គលិក ជាមួយ Search & Filter
    public function index(Request $request)
    {
        $search = $request->input('search');
        $departmentId = $request->input('department_id');
        $employmentType = $request->input('employment_type');

        $users = User::with(['role', 'department'])
            ->withCount('attendanceRecords')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('employee_code', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($departmentId, function ($query, $departmentId) {
                $query->where('department_id', $departmentId);
            })
            ->when($employmentType, function ($query, $employmentType) {
                $query->where('employment_type', $employmentType);
            })
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $departments = Department::all();

        return view('admin.staff.index', compact('users', 'departments', 'search', 'departmentId', 'employmentType'));
    }

    // ២. បង្ហាញ Form បង្កើតបុគ្គលិកថ្មី
    public function create()
    {
        $roles = Auth::user()?->isSystemAdmin()
            ? Role::all()
            : Role::where('name', '!=', 'system_admin')->get();
        $departments = Department::all();
        $schedules = WorkSchedule::where('is_active', true)->get();

        return view('admin.staff.create', compact('roles', 'departments', 'schedules'));
    }

    // ៣. រក្សាទុកបុគ្គលិកថ្មីចូល Database ជាមួយ Transaction
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_code' => ['required', 'string', 'max:50', 'unique:users,employee_code'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6'],
            'role_id' => ['required', 'exists:roles,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'employment_type' => ['required', Rule::in(['FULL_TIME', 'PART_TIME', 'INTERN'])],
            'work_schedule_id' => ['required', 'exists:work_schedules,id'],
        ], [
            'employee_code.required' => 'សូមបញ្ចូលកូដសម្គាល់បុគ្គលិក',
            'employee_code.unique' => 'កូដបុគ្គលិកនេះមានក្នុងប្រព័ន្ធរួចហើយ',
            'name.required' => 'សូមបញ្ចូលឈ្មោះបុគ្គលិក',
            'email.required' => 'សូមបញ្ចូលអាសយដ្ឋានអ៊ីមែល',
            'email.unique' => 'អ៊ីមែលនេះត្រូវបានប្រើប្រាស់រួចហើយ',
            'password.min' => 'ពាក្យសម្ងាត់ត្រូវមានយ៉ាងតិច ៦ តួអក្សរ',
            'employment_type.required' => 'សូមជ្រើសរើសប្រភេទការងារ (ពេញម៉ោង ឬ ក្រៅម៉ោង)',
        ]);

        $targetRole = Role::findOrFail($validated['role_id']);
        if ($targetRole->name === 'system_admin' && ! Auth::user()?->isSystemAdmin()) {
            abort(403, 'អ្នកមិនមានសិទ្ធិបង្កើតគណនី System Admin ទេ។');
        }

        DB::transaction(function () use ($validated) {
            // បង្កើត User
            $user = User::create([
                'employee_code' => $validated['employee_code'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone_number' => $validated['phone_number'],
                'password' => Hash::make($validated['password']),
                'role_id' => $validated['role_id'],
                'department_id' => $validated['department_id'],
                'employment_type' => $validated['employment_type'],
                'is_active' => true,
            ]);

            // ភ្ជាប់កាលវិភាគការងារភ្លាមៗ (Effective ពីថ្ងៃនេះតទៅ)
            UserScheduleAssignment::create([
                'user_id' => $user->id,
                'work_schedule_id' => $validated['work_schedule_id'],
                'effective_date' => now()->toDateString(),
            ]);
        });

        return redirect()->route('admin.staff.index')->with('success', 'បានបង្កើតគណនីបុគ្គលិកថ្មីដោយជោគជ័យ!');
    }

    // ៤. បង្ហាញ Form កែសម្រួលព័ត៌មានបុគ្គលិក
    public function edit(User $staff)
    {
        if ($staff->isSystemAdmin() && ! Auth::user()?->isSystemAdmin()) {
            abort(403, 'អ្នកមិនមានសិទ្ធិកែប្រែគណនី System Admin ទេ។');
        }

        $roles = Auth::user()?->isSystemAdmin()
            ? Role::all()
            : Role::where('name', '!=', 'system_admin')->get();
        $departments = Department::all();
        $schedules = WorkSchedule::where('is_active', true)->get();
        $currentSchedule = $staff->scheduleAssignments()->latest('effective_date')->latest('id')->first();

        return view('admin.staff.edit', compact('staff', 'roles', 'departments', 'schedules', 'currentSchedule'));
    }

    // ៥. Update ព័ត៌មានបុគ្គលិក
    public function update(Request $request, User $staff)
    {
        $validated = $request->validate([
            'employee_code' => ['required', 'string', 'max:50', Rule::unique('users')->ignore($staff->id)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($staff->id)],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:6'],
            'role_id' => ['required', 'exists:roles,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'employment_type' => ['required', Rule::in(['FULL_TIME', 'PART_TIME', 'INTERN'])],
            'work_schedule_id' => ['required', 'exists:work_schedules,id'],
            'is_active' => ['required', 'boolean'],
        ]);

        $targetRole = Role::findOrFail($validated['role_id']);
        if (($targetRole->name === 'system_admin' || $staff->isSystemAdmin()) && ! Auth::user()?->isSystemAdmin()) {
            abort(403, 'អ្នកមិនមានសិទ្ធិកែប្រែគណនី ឬដំឡើងសិទ្ធិ System Admin ទេ។');
        }

        DB::transaction(function () use ($staff, $validated) {
            $dataToUpdate = [
                'employee_code' => $validated['employee_code'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone_number' => $validated['phone_number'],
                'role_id' => $validated['role_id'],
                'department_id' => $validated['department_id'],
                'employment_type' => $validated['employment_type'],
                'is_active' => $validated['is_active'],
            ];

            if (! empty($validated['password'])) {
                $dataToUpdate['password'] = Hash::make($validated['password']);
            }

            $staff->update($dataToUpdate);

            // ពិនិត្យមើលថាតើមានការផ្លាស់ប្តូរកាលវិភាគការងារដែរឬទេ
            $latestAssignment = $staff->scheduleAssignments()->latest('effective_date')->latest('id')->first();
            if (! $latestAssignment || $latestAssignment->work_schedule_id != $validated['work_schedule_id']) {
                UserScheduleAssignment::create([
                    'user_id' => $staff->id,
                    'work_schedule_id' => $validated['work_schedule_id'],
                    'effective_date' => now()->toDateString(),
                ]);
            }
        });

        return redirect()->route('admin.staff.index')->with('success', 'ព័ត៌មានបុគ្គលិកត្រូវបានកែប្រែដោយជោគជ័យ!');
    }

    // ៦. បិទ ឬបើកដំណើរការគណនី (Toggle Status)
    public function toggleStatus(User $staff)
    {
        // ការពារកុំឱ្យ Admin បិទគណនីខ្លួនឯង
        if ($staff->id === Auth::id()) {
            return back()->with('error', 'លោកអ្នកមិនអាចបិទដំណើរការគណនីផ្ទាល់ខ្លួនបានឡើយ!');
        }

        // ការពារកុំឱ្យ HR Admin ផ្អាក ឬបើកគណនី System Admin
        if ($staff->isSystemAdmin() && ! Auth::user()?->isSystemAdmin()) {
            abort(403, 'អ្នកមិនមានសិទ្ធិផ្អាក ឬបើកដំណើរការគណនី System Admin ទេ។');
        }

        $staff->update(['is_active' => ! $staff->is_active]);
        $statusText = $staff->is_active ? 'បើកដំណើរការ' : 'ផ្អាកដំណើរការ';

        return back()->with('success', "គណនីបុគ្គលិកត្រូវបាន {$statusText} រួចរាល់!");
    }

    // ៧. លុបគណនីបុគ្គលិក (Smart Delete)
    public function destroy(Request $request, User $staff)
    {
        // ការពារកុំឱ្យ Admin លុបគណនីខ្លួនឯង
        if ($staff->id === Auth::id()) {
            return back()->with('error', 'លោកអ្នកមិនអាចលុបគណនីផ្ទាល់ខ្លួនបានឡើយ!');
        }

        // ការពារកុំឱ្យលុប System Admin ផ្សេងទៀត ប្រសិនបើអ្នកធ្វើសកម្មភាពមិនមែនជា System Admin
        if ($staff->isSystemAdmin() && ! Auth::user()->isSystemAdmin()) {
            return back()->with('error', 'លោកអ្នកមិនមានសិទ្ធិលុបគណនី System Admin ឡើយ!');
        }

        // ពិនិត្យមើលថាតើបុគ្គលិកនេះមានប្រវត្តិវត្តមានដែរឬទេ
        $attendanceCount = $staff->attendanceRecords()->count();
        if ($attendanceCount > 0) {
            return back()->with('error', "មិនអាចលុបគណនីបុគ្គលិក [{$staff->name}] បានទេ ព្រោះមានទិន្នន័យវត្តមានចំនួន {$attendanceCount} ថ្ងៃក្នុងប្រព័ន្ធ។ សូមប្រើប៊ូតុង «ផ្អាក» (Suspend) ជំនួសវិញ ដើម្បីរក្សាទុកប្រវត្តិទិន្នន័យ!");
        }

        // ពិនិត្យមើលថាតើគណនីនេះធ្លាប់បានកែសម្រួលវត្តមាន (Attendance Adjustment) ដល់បុគ្គលិកផ្សេងទៀតដែរឬទេ
        if (AttendanceAdjustment::where('adjusted_by_user_id', $staff->id)->exists()) {
            return back()->with('error', "មិនអាចលុបគណនី [{$staff->name}] បានទេ ព្រោះគណនីនេះធ្លាប់បានកែសម្រួលវត្តមាន (Attendance Adjustment) ក្នុងប្រព័ន្ធ។ សូមប្រើប៊ូតុង «ផ្អាក» (Suspend) ជំនួសវិញ!");
        }

        DB::transaction(function () use ($staff, $request) {
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'USER_DELETED',
                'entity_type' => User::class,
                'entity_id' => $staff->id,
                'old_values' => [
                    'employee_code' => $staff->employee_code,
                    'name' => $staff->name,
                    'email' => $staff->email,
                    'role' => $staff->role?->name,
                    'department' => $staff->department?->name,
                ],
                'new_values' => null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $staff->delete();
        });

        return redirect()->route('admin.staff.index')->with('success', "បានលុបគណនីបុគ្គលិក [{$staff->name}] ដោយជោគជ័យ!");
    }
}
