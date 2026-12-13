<?php

namespace App\Livewire\Admin;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Users')]
class Users extends Component
{
    public ?int $editingId = null;

    public string $name = '';

    public string $email = '';

    public string $role = 'staff';

    public string $password = '';

    public function edit(User $user): void
    {
        $this->resetValidation();
        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role->value;
        $this->password = '';
    }

    public function cancel(): void
    {
        $this->reset('editingId', 'name', 'email', 'role', 'password');
        $this->resetValidation();
    }

    public function save(): void
    {
        $data = $this->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users')->ignore($this->editingId)],
            'role' => ['required', Rule::enum(Role::class)],
            // Required on create; on edit, blank means "keep current password".
            'password' => [$this->editingId ? 'nullable' : 'required', Password::min(8)],
        ]);

        if ($this->editingId === auth()->id() && $data['role'] !== Role::Admin->value) {
            $this->addError('role', 'You cannot remove your own admin role.');

            return;
        }
        if (! $data['password']) {
            unset($data['password']);
        }

        User::updateOrCreate(['id' => $this->editingId], $data);
        $this->cancel();
    }

    public function toggleActive(User $user): void
    {
        if ($user->is(auth()->user())) {
            return;
        }
        $user->update(['is_active' => ! $user->is_active]);
    }

    public function render()
    {
        return view('livewire.admin.users', ['users' => User::orderBy('name')->get()]);
    }
}
