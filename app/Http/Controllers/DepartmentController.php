<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::query()
            ->withCount('employees')
            ->orderBy('name')
            ->paginate(12);

        return view('departments.index', [
            'departments' => $departments,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('departments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:departments,name'],
        ]);

        Department::create($validated);

        return redirect()
            ->route('departments.index')
            ->with('status', 'Department created.');
    }

    /**
     * Display the specified resource.
     */
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $department = Department::query()->findOrFail($id);

        return view('departments.edit', [
            'department' => $department,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $department = Department::query()->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:departments,name,'.$department->id],
        ]);

        $department->update($validated);

        return redirect()
            ->route('departments.index')
            ->with('status', 'Department updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $department = Department::query()->withCount('employees')->findOrFail($id);

        if ($department->employees_count > 0) {
            return redirect()
                ->route('departments.index')
                ->with('status', 'Department has employees. Move them first.');
        }

        $department->delete();

        return redirect()
            ->route('departments.index')
            ->with('status', 'Department deleted.');
    }
}
