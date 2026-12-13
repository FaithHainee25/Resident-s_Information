<?php

namespace App\Livewire\Residents;

use App\Models\Resident;
use Livewire\Component;

class Show extends Component
{
    public Resident $resident;

    public function render()
    {
        $this->resident->load('household.members');

        return view('livewire.residents.show')->title($this->resident->full_name);
    }
}
