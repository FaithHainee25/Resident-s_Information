<div class="space-y-4">
    <h1 class="text-lg font-medium text-zinc-100">Households</h1>

    <form wire:submit="save" class="panel flex flex-wrap items-end gap-3 p-4">
        <div>
            <label for="household_no" class="label">Household no. *</label>
            <input id="household_no" wire:model="household_no" class="input" placeholder="HH-0001">
            @error('household_no') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="hh_purok" class="label">Purok / zone</label>
            <input id="hh_purok" wire:model="purok" class="input">
            @error('purok') <p class="error">{{ $message }}</p> @enderror
        </div>
        <button class="btn-primary">{{ $editingId ? 'Update' : 'Add household' }}</button>
        @if ($editingId) <button type="button" wire:click="cancel" class="btn">Cancel</button> @endif
    </form>

    <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search household no…" class="input max-w-xs">

    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Household no.</th><th>Head</th><th>Purok</th><th>Members</th><th></th></tr></thead>
            <tbody>
                @forelse ($households as $h)
                    <tr wire:key="h-{{ $h->id }}">
                        <td>{{ $h->household_no }}</td>
                        <td>
                            @if ($h->head) <a href="{{ route('residents.show', $h->head) }}" wire:navigate class="link">{{ $h->head->full_name }}</a>
                            @else <span class="text-zinc-500">—</span>
                            @endif
                        </td>
                        <td>{{ $h->purok }}</td>
                        <td class="tabular-nums">{{ $h->members_count }}</td>
                        <td class="whitespace-nowrap text-right">
                            <button wire:click="edit({{ $h->id }})" class="text-zinc-400 hover:text-zinc-200">Edit</button>
                            <button wire:click="delete({{ $h->id }})" wire:confirm="Delete household {{ $h->household_no }}? Members are kept but unassigned." class="ml-3 text-red-400 hover:text-red-300">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-zinc-500">No households yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $households->links('components.pagination') }}
</div>
