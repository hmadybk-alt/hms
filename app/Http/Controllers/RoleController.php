<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount(['users', 'permissions'])
            ->latest()
            ->paginate(15);

        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $this->validatedData($request);

        $role = Role::create(collect($validated)->except('permissions')->all());
        $role->permissions()->sync($validated['permissions'] ?? []);

        return redirect()->route('roles.index')->with('success', 'تم إنشاء الدور بنجاح.');
    }

    public function show(Role $role)
    {
        $role->load('permissions');

        return view('roles.show', compact('role'));
    }

    public function edit(Role $role)
    {
        $role->load('permissions');

        return view('roles.edit', $this->formData($role));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $this->validatedData($request, $role);

        $role->update(collect($validated)->except('permissions')->all());
        $role->permissions()->sync($validated['permissions'] ?? []);

        return redirect()->route('roles.index')->with('success', 'تم تحديث الدور بنجاح.');
    }

    public function destroy(Role $role)
    {
        if ($role->is_system) {
            return back()->with('error', 'لا يمكن حذف دور نظامي.');
        }

        $role->delete();

        return redirect()->route('roles.index')->with('success', 'تم حذف الدور بنجاح.');
    }

    private function formData(?Role $role = null): array
    {
        return [
            'role' => $role,
            'permissionGroups' => Permission::orderBy('group')
                ->orderBy('display_name')
                ->get()
                ->groupBy('group'),
        ];
    }

    private function validatedData(Request $request, ?Role $role = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('roles')->ignore($role?->id)],
            'display_name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);
    }
}
