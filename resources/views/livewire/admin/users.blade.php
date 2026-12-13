<div class="space-y-4">
    <h1 class="text-lg font-medium text-zinc-100">Users</h1>

    <form wire:submit="save" class="panel grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5 lg:items-end">
        <div>
            <label for="u_name" class="label">Name *</label>
            <input id="u_name" wire:model="name" class="input">
            @error('name') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="u_email" class="label">Email *</label>
            <input id="u_email" type="email" wire:model="email" class="input">
            @error('email') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="u_role" class="label">Role *</label>
            <select id="u_role" wire:model="role" class="input">
                @foreach (\App\Enums\Role::cases() as $r) <option value="{{ $r->value }}">{{ ucfirst($r->value) }}</option> @endforeach
            </select>
            @error('role') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="u_password" class="label">{{ $editingId ? 'New password (blank = keep)' : 'Password *' }}</label>
            <x-password-input id="u_password" wire:model="password" autocomplete="new-password" />
            @error('password') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div class="flex gap-2">
            <button class="btn-primary">{{ $editingId ? 'Update' : 'Add user' }}</button>
            @if ($editingId) <button type="button" wire:click="cancel" class="btn">Cancel</button> @endif
        </div>
    </form>

    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @foreach ($users as $u)
                    <tr wire:key="u-{{ $u->id }}">
                        <td>{{ $u->name }}</td>
                        <td class="text-zinc-400">{{ $u->email }}</td>
                        <td>{{ ucfirst($u->role->value) }}</td>
                        <td class="{{ $u->is_active ? '' : 'text-zinc-500' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</td>
                        <td class="whitespace-nowrap text-right">
                            <button wire:click="edit({{ $u->id }})" class="text-zinc-400 hover:text-zinc-200">Edit</button>
                            @unless ($u->is(auth()->user()))
                                <button wire:click="toggleActive({{ $u->id }})" class="ml-3 text-zinc-400 hover:text-zinc-200">{{ $u->is_active ? 'Deactivate' : 'Activate' }}</button>
                            @endunless
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
