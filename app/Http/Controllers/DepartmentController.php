<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('users')->orderBy('code', 'asc')->get();

        return view('admin.departments.index', compact('departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:departments,code'],
            'name' => ['required', 'string', 'max:120'],
        ], [
            'code.required' => 'សូមបញ្ចូលកូដដេប៉ាតឺម៉ង់ (ឧ. IT, HR)',
            'code.unique' => 'កូដដេប៉ាតឺម៉ង់នេះមានរួចហើយ។',
            'name.required' => 'សូមបញ្ចូលឈ្មោះដេប៉ាតឺម៉ង់។',
        ]);

        Department::create([
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
        ]);

        return redirect()->route('admin.departments.index')
            ->with('success', 'បានបន្ថែមដេប៉ាតឺម៉ង់ថ្មីដោយជោគជ័យ!');
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:departments,code,'.$department->id],
            'name' => ['required', 'string', 'max:120'],
        ]);

        $department->update([
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
        ]);

        return redirect()->route('admin.departments.index')
            ->with('success', 'បានកែប្រែព័ត៌មានដេប៉ាតឺម៉ង់ដោយជោគជ័យ!');
    }

    public function destroy(Department $department): RedirectResponse
    {
        if ($department->users()->count() > 0) {
            return redirect()->route('admin.departments.index')
                ->with('error', 'មិនអាចលុបដេប៉ាតឺម៉ង់ដែលកំពុងមានបុគ្គលិកបានទេ!');
        }

        $department->delete();

        return redirect()->route('admin.departments.index')
            ->with('success', 'បានលុបដេប៉ាតឺម៉ង់ដោយជោគជ័យ!');
    }
}
