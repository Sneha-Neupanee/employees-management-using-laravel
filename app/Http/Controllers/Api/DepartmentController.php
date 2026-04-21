<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            Department::query()->orderBy('name')->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorizeRole($request, ['admin']);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:departments,name'],
        ]);

        $department = Department::create($validated);

        return response()->json($department, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(
            Department::query()->findOrFail($id)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->authorizeRole($request, ['admin']);

        $department = Department::query()->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:departments,name,'.$department->id],
        ]);

        $department->update($validated);

        return response()->json($department);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $request = request();
        $this->authorizeRole($request, ['admin']);

        $department = Department::query()->findOrFail($id);
        $department->delete();

        return response()->json(['ok' => true]);
    }

    /**
     * @param  array<int, string>  $roles
     */
    private function authorizeRole(Request $request, array $roles): void
    {
        $user = $request->user();

        if (! $user || ! in_array((string) $user->role, $roles, true)) {
            abort(403);
        }
    }
}
