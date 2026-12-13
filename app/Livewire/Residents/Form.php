<?php

namespace App\Livewire\Residents;

use App\Models\Household;
use App\Models\Resident;
use Illuminate\Validation\Rule;
use Livewire\Component;

/** Create and edit share this component; $resident->exists tells them apart. */
class Form extends Component
{
    public Resident $resident;

    public array $form = [];

    public function mount(?Resident $resident = null): void
    {
        $this->resident = $resident ?? new Resident;
        $this->form = array_merge(
            array_fill_keys($this->resident->getFillable(), ''),
            ['is_voter' => false, 'is_pwd' => false, 'is_4ps' => false, 'is_indigent' => false],
            $this->resident->exists
                ? array_merge($this->resident->only($this->resident->getFillable()), ['birthdate' => $this->resident->birthdate->toDateString()])
                : [],
        );
    }

    protected function rules(): array
    {
        return [
            'form.first_name' => 'required|string|max:100',
            'form.middle_name' => 'nullable|string|max:100',
            'form.last_name' => 'required|string|max:100',
            'form.suffix' => 'nullable|string|max:10',
            'form.sex' => ['required', Rule::in(Resident::SEXES)],
            'form.birthdate' => 'required|date|before_or_equal:today|after:1900-01-01',
            'form.civil_status' => ['required', Rule::in(Resident::CIVIL_STATUSES)],
            'form.phone' => 'nullable|string|max:20',
            'form.email' => 'nullable|email|max:255',
            'form.house_no' => 'nullable|string|max:20',
            'form.street' => 'nullable|string|max:255',
            'form.purok' => 'nullable|string|max:50',
            'form.occupation' => 'nullable|string|max:100',
            'form.is_voter' => 'boolean',
            'form.is_pwd' => 'boolean',
            'form.is_4ps' => 'boolean',
            'form.is_indigent' => 'boolean',
            'form.household_id' => 'nullable|exists:households,id',
            'form.relationship_to_head' => ['nullable', 'required_with:form.household_id', Rule::in(Resident::RELATIONSHIPS)],
        ];
    }

    protected function validationAttributes(): array
    {
        return collect($this->rules())->keys()
            ->mapWithKeys(fn ($k) => [$k => str_replace(['form.', '_'], ['', ' '], $k)])->all();
    }

    public function save()
    {
        $data = $this->validate()['form'];
        // Empty strings from blank inputs → NULL.
        $data = array_map(fn ($v) => $v === '' ? null : $v, $data);
        if (! $data['household_id']) {
            $data['relationship_to_head'] = null;
        }

        $this->resident->fill($data)->save();

        return $this->redirectRoute('residents.show', $this->resident, navigate: true);
    }

    public function render()
    {
        return view('livewire.residents.form', [
            'households' => Household::orderBy('household_no')->get(['id', 'household_no']),
        ])->title($this->resident->exists ? 'Edit resident' : 'Add resident');
    }
}
