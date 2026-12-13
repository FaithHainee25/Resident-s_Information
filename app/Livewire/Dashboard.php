<?php

namespace App\Livewire;

use App\Models\Household;
use App\Models\Resident;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.dashboard', [
            'stats' => [
                'Residents' => Resident::count(),
                'Households' => Household::count(),
                'Male' => Resident::where('sex', 'Male')->count(),
                'Female' => Resident::where('sex', 'Female')->count(),
                'Senior citizens' => Resident::seniors()->count(),
                'Registered voters' => Resident::where('is_voter', true)->count(),
                'PWD' => Resident::where('is_pwd', true)->count(),
                '4Ps beneficiaries' => Resident::where('is_4ps', true)->count(),
            ],
            'puroks' => Resident::selectRaw('purok, count(*) as total')
                ->whereNotNull('purok')->groupBy('purok')->orderBy('purok')->pluck('total', 'purok'),
            'recent' => Resident::latest()->take(5)->get(),
        ]);
    }
}
