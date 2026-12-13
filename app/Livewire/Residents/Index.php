<?php

namespace App\Livewire\Residents;

use App\Models\Resident;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Residents')]
class Index extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $purok = '';

    #[Url]
    public string $sex = '';

    #[Url]
    public string $flag = '';

    public function updated(): void
    {
        $this->resetPage();
    }

    public function delete(Resident $resident): void
    {
        $resident->delete();
    }

    public function render()
    {
        $residents = Resident::query()
            ->search($this->search)
            ->when($this->purok, fn ($q) => $q->where('purok', $this->purok))
            ->when($this->sex, fn ($q) => $q->where('sex', $this->sex))
            ->when($this->flag === 'senior', fn ($q) => $q->seniors())
            ->when(in_array($this->flag, ['is_voter', 'is_pwd', 'is_4ps', 'is_indigent'], true), fn ($q) => $q->where($this->flag, true))
            ->with('household')
            ->orderBy('last_name')->orderBy('first_name')
            ->paginate(20);

        return view('livewire.residents.index', [
            'residents' => $residents,
            'puroks' => Resident::whereNotNull('purok')->distinct()->orderBy('purok')->pluck('purok'),
        ]);
    }
}
