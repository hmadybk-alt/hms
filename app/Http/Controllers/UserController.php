<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchScope;
use App\Models\Doctor;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::with(['branch', 'doctor.branch', 'roles'])->latest()->paginate(15);

        return view('users.index', ['users' => $users]);
    }

    public function create(): View
    {
        return view('users.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);

        $user = User::create([
            'branch_id' => $this->branchId($request, $validated),
            'doctor_id' => $this->doctorId($request, $validated),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'is_super_admin' => $request->boolean('is_super_admin'),
        ]);

        $user->roles()->sync($validated['roles'] ?? []);

        return redirect()->route('users.index')->with('success', __('alerts.add_success'));
    }

    public function show(User $user): View
    {
        $user->load(['branch', 'doctor.branch', 'roles.permissions']);

        return view('users.show', ['user' => $user]);
    }

    public function edit(User $user): View
    {
        $user->load('roles');

        return view('users.edit', $this->formData($user));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validatedData($request, $user);

        $userData = [
            'branch_id' => $this->branchId($request, $validated),
            'doctor_id' => $this->doctorId($request, $validated),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_super_admin' => $request->boolean('is_super_admin'),
        ];

        if ($request->filled('password')) {
            $userData['password'] = $validated['password'];
        }

        $user->update($userData);

        $user->roles()->sync($validated['roles'] ?? []);

        return redirect()->route('users.index')->with('success', __('alerts.edit_success'));
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()->route('users.index')->with('success', __('alerts.delete_success'));
    }

    /**
     * @return array{user: ?User, roles: Collection<int, Role>, branches: Collection<int, Branch>, doctors: Collection<int, Doctor>}
     */
    private function formData(?User $user = null): array
    {
        $branches = Branch::query()
            ->where('status', 'active')
            ->when($user?->branch_id, fn ($query, int $branchId) => $query->orWhereKey($branchId))
            ->orderBy('name')
            ->get();

        return [
            'user' => $user,
            'roles' => Role::orderBy('display_name')->get(),
            'branches' => $branches,
            'doctors' => Doctor::withoutGlobalScope(BranchScope::class)->active()->orderBy('name')->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?User $user = null): array
    {
        $branchIsRequired = ! $request->boolean('is_super_admin') && ! $this->hasDoctorRole($request);

        return $request->validate([
            'branch_id' => [Rule::requiredIf($branchIsRequired), 'nullable', 'integer', 'exists:branches,id'],
            'doctor_id' => [Rule::requiredIf($this->hasDoctorRole($request) && ! $request->boolean('is_super_admin')), 'nullable', 'integer', Rule::unique('users', 'doctor_id')->ignore($user?->id), 'exists:doctors,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
            'is_super_admin' => ['nullable', 'boolean'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'exists:roles,id'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function branchId(Request $request, array $validated): ?int
    {
        if ($request->boolean('is_super_admin') || $this->hasDoctorRole($request)) {
            return null;
        }

        return (int) $validated['branch_id'];
    }

    /** @param array<string, mixed> $validated */
    private function doctorId(Request $request, array $validated): ?int
    {
        return ! $request->boolean('is_super_admin') && $this->hasDoctorRole($request)
            ? (int) $validated['doctor_id']
            : null;
    }

    private function hasDoctorRole(Request $request): bool
    {
        return Role::query()
            ->whereKey($request->input('roles', []))
            ->where('name', 'doctor')
            ->exists();
    }
}
