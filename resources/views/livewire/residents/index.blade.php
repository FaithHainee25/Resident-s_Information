<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h1 class="text-lg font-medium text-zinc-100">Residents</h1>
        <a href="{{ route('residents.create') }}" wire:navigate class="btn-primary">Add resident</a>
    </div>

    <div class="flex flex-wrap gap-2">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search name…" class="input max-w-xs">
        <select wire:model.live="purok" class="input w-auto">
            <option value="">All puroks</option>
            @foreach ($puroks as $p) <option>{{ $p }}</option> @endforeach
        </select>
        <select wire:model.live="sex" class="input w-auto">
            <option value="">Any sex</option>
            @foreach (\App\Models\Resident::SEXES as $s) <option>{{ $s }}</option> @endforeach
        </select>
        <select wire:model.live="flag" class="input w-auto">
            <option value="">No filter</option>
            <option value="senior">Senior citizens</option>
            <option value="is_voter">Registered voters</option>
            <option value="is_pwd">PWD</option>
            <option value="is_4ps">4Ps</option>
            <option value="is_indigent">Indigent</option>
        </select>
    </div>

    <div class="panel overflow-x-auto">
        <table class="table">
            <thead>
                <tr><th>Name</th><th>Sex</th><th>Age</th><th>Civil status</th><th>Purok</th><th>Household</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($residents as $r)
                    <tr wire:key="r-{{ $r->id }}">
                        <td><a href="{{ route('residents.show', $r) }}" wire:navigate class="link">{{ $r->full_name }}</a></td>
                        <td>{{ $r->sex }}</td>
                        <td class="tabular-nums">{{ $r->age }}</td>
                        <td>{{ $r->civil_status }}</td>
                        <td>{{ $r->purok }}</td>
                        <td class="text-zinc-400">{{ $r->household?->household_no ?? '—' }}</td>
                        <td class="whitespace-nowrap text-right">
                            <a href="{{ route('residents.edit', $r) }}" wire:navigate class="text-zinc-400 hover:text-zinc-200">Edit</a>
                            <button wire:click="delete({{ $r->id }})" wire:confirm="Delete {{ $r->full_name }}?" class="ml-3 text-red-400 hover:text-red-300">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-zinc-500">No residents found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $residents->links('components.pagination') }}
</div>
