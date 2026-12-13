<?php

namespace App\Livewire\Households;

use App\Models\Household;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

/** Households are created/renamed here; members are assigned from the resident form. */
#[Title('Households')]
class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public ?int $editingId = null;

    public string $household_no = '';

    public string $purok = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function edit(Household $household): void
    {
        $this->editingId = $household->id;
        $this->household_no = $household->household_no;
        $this->purok = (string) $household->purok;
    }

    public function cancel(): void
    {
        $this->reset('editingId', 'household_no', 'purok');
        $this->resetValidation();
    }

    public function save(): void
    {
        $data = $this->validate([
            'household_no' => ['required', 'string', 'max:30', Rule::unique('households')->ignore($this->editingId)],
            'purok' => 'nullable|string|max:50',
        ]);

        Household::updateOrCreate(['id' => $this->editingId], $data);
        $this->cancel();
    }

    public function delete(Household $household): void
    {
        // Members are kept; their household_id is nulled by the FK.
        $household->members()->update(['relationship_to_head' => null]);
        $household->delete();
    }

    public function render()
    {
        return view('livewire.households.index', [
            'households' => Household::withCount('members')->with('head')
                ->when($this->search, fn ($q) => $q->where('household_no', 'like', "%{$this->search}%"))
                ->orderBy('household_no')->paginate(20),
        ]);
    }
}
