<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    /**
     * Display a listing of departments.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $departments = Department::withCount('users')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->orderBy('name', 'asc')
            ->paginate(15);

        return view('admin.departments.index', compact('departments', 'search'));
    }

    /**
     * Store a newly created department.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:departments,name'],
            'code' => ['required', 'string', 'max:50', 'unique:departments,code'],
        ], [
            'name.required' => 'សូមបញ្ចូលឈ្មោះដេប៉ាតឺម៉ង់',
            'name.unique' => 'ឈ្មោះដេប៉ាតឺម៉ង់នេះមានរួចហើយក្នុងប្រព័ន្ធ',
            'code.required' => 'សូមបញ្ចូលកូដដេប៉ាតឺម៉ង់',
            'code.unique' => 'កូដដេប៉ាតឺម៉ង់នេះមានរួចហើយក្នុងប្រព័ន្ធ',
        ]);

        Department::create($validated);

        return back()->with('success', 'បានបង្កើតដេប៉ាតឺម៉ង់ថ្មីដោយជោគជ័យ!');
    }

    /**
     * Update the specified department.
     */
    public function update(Request $request, Department $department): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:departments,name,'.$department->id],
            'code' => ['required', 'string', 'max:50', 'unique:departments,code,'.$department->id],
        ], [
            'name.required' => 'សូមបញ្ចូលឈ្មោះដេប៉ាតឺម៉ង់',
            'name.unique' => 'ឈ្មោះដេប៉ាតឺម៉ង់នេះមានរួចហើយក្នុងប្រព័ន្ធ',
            'code.required' => 'សូមបញ្ចូលកូដដេប៉ាតឺម៉ង់',
            'code.unique' => 'កូដដេប៉ាតឺម៉ង់នេះមានរួចហើយក្នុងប្រព័ន្ធ',
        ]);

        $department->update($validated);

        return redirect()->route('admin.departments.index')
            ->with('success', 'បានកែសម្រួលដេប៉ាតឺម៉ង់ដោយជោគជ័យ!');
    }

    /**
     * Remove the specified department (Protected by Safeguard).
     */
    public function destroy(Department $department): RedirectResponse
    {
        if ($department->users()->exists()) {
            return redirect()->route('admin.departments.index')
                ->with('error', 'មិនអាចលុបដេប៉ាតឺម៉ង់នេះបានទេ! មានបុគ្គលិកចំនួន '.$department->users()->count().' នាក់កំពុងស្ថិតក្នុងដេប៉ាតឺម៉ង់នេះ។ សូមផ្លាស់ប្តូរដេប៉ាតឺម៉ង់របស់បុគ្គលិកជាមុនសិន។');
        }

        $department->delete();

        return redirect()->route('admin.departments.index')
            ->with('success', 'បានលុបដេប៉ាតឺម៉ង់ដោយជោគជ័យ!');
    }
}
