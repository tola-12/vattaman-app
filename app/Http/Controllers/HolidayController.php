<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HolidayController extends Controller
{
    /**
     * Display a listing of public holidays.
     */
    public function index(Request $request): View
    {
        $selectedYear = (int) $request->input('year', Carbon::now('Asia/Phnom_Penh')->year);

        $holidays = Holiday::whereYear('holiday_date', $selectedYear)
            ->orderBy('holiday_date', 'asc')
            ->get();

        $totalHolidays = $holidays->count();

        return view('admin.holidays.index', compact('holidays', 'selectedYear', 'totalHolidays'));
    }

    /**
     * Store a newly created holiday.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'holiday_date' => ['required', 'date', 'unique:holidays,holiday_date'],
            'title' => ['required', 'string', 'max:255'],
        ], [
            'holiday_date.required' => 'សូមជ្រើសរើសកាលបរិច្ឆេទនៃថ្ងៃបុណ្យ',
            'holiday_date.unique' => 'កាលបរិច្ឆេទថ្ងៃបុណ្យនេះត្រូវបានបញ្ចូលរួចហើយ',
            'title.required' => 'សូមបញ្ចូលឈ្មោះថ្ងៃបុណ្យ ឬពិធីបុណ្យជាតិ',
        ]);

        Holiday::create($validated);

        $year = Carbon::parse($validated['holiday_date'])->year;

        return redirect()->route('admin.holidays.index', ['year' => $year])
            ->with('success', 'បានបញ្ចូលថ្ងៃបុណ្យជាតិថ្មីដោយជោគជ័យ!');
    }

    /**
     * Remove the specified holiday.
     */
    public function destroy(Holiday $holiday): RedirectResponse
    {
        $holiday->delete();

        return redirect()->route('admin.holidays.index')
            ->with('success', 'បានលុបថ្ងៃបុណ្យដោយជោគជ័យ!');
    }
}
