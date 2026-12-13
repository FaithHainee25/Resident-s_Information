@php
    use App\Models\Resident;
    $text = fn ($field, $label, $type = 'text') => compact('field', 'label', 'type');
@endphp

<div class="space-y-4">
    <h1 class="text-lg font-medium text-zinc-100">{{ $resident->exists ? 'Edit resident' : 'Add resident' }}</h1>

    <form wire:submit="save" class="space-y-4">
        @foreach ([
            'Identity' => [
                $text('first_name', 'First name *'), $text('middle_name', 'Middle name'),
                $text('last_name', 'Last name *'), $text('suffix', 'Suffix (Jr., III)'),
                ['field' => 'sex', 'label' => 'Sex *', 'options' => Resident::SEXES],
                $text('birthdate', 'Birthdate *', 'date'),
                ['field' => 'civil_status', 'label' => 'Civil status *', 'options' => Resident::CIVIL_STATUSES],
            ],
            'Contact & address' => [
                $text('phone', 'Phone', 'tel'), $text('email', 'Email', 'email'),
                $text('house_no', 'House no.'), $text('street', 'Street'), $text('purok', 'Purok / zone'),
            ],
            'Socio-economic' => [
                $text('occupation', 'Occupation'),
            ],
        ] as $legend => $fields)
            <fieldset class="panel p-4">
                <legend class="px-1 text-zinc-400">{{ $legend }}</legend>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($fields as $f)
                        <div>
                            <label for="{{ $f['field'] }}" class="label">{{ $f['label'] }}</label>
                            @isset($f['options'])
                                <select id="{{ $f['field'] }}" wire:model="form.{{ $f['field'] }}" class="input">
                                    <option value="">—</option>
                                    @foreach ($f['options'] as $o) <option>{{ $o }}</option> @endforeach
                                </select>
                            @else
                                <input id="{{ $f['field'] }}" type="{{ $f['type'] }}" wire:model="form.{{ $f['field'] }}" class="input">
                            @endisset
                            @error('form.'.$f['field']) <p class="error">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                    @if ($legend === 'Socio-economic')
                        <div class="flex flex-wrap items-end gap-x-5 gap-y-2 sm:col-span-2 lg:col-span-3">
                            @foreach (['is_voter' => 'Registered voter', 'is_pwd' => 'PWD', 'is_4ps' => '4Ps beneficiary', 'is_indigent' => 'Indigent'] as $flag => $label)
                                <label class="flex items-center gap-2 py-1.5 text-zinc-300">
                                    <input type="checkbox" wire:model="form.{{ $flag }}" class="accent-zinc-300"> {{ $label }}
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>
            </fieldset>
        @endforeach

        <fieldset class="panel p-4">
            <legend class="px-1 text-zinc-400">Household</legend>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="household_id" class="label">Household</label>
                    <select id="household_id" wire:model="form.household_id" class="input">
                        <option value="">None</option>
                        @foreach ($households as $h) <option value="{{ $h->id }}">{{ $h->household_no }}</option> @endforeach
                    </select>
                    @error('form.household_id') <p class="error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="relationship_to_head" class="label">Relationship to head</label>
                    <select id="relationship_to_head" wire:model="form.relationship_to_head" class="input">
                        <option value="">—</option>
                        @foreach (Resident::RELATIONSHIPS as $o) <option>{{ $o }}</option> @endforeach
                    </select>
                    @error('form.relationship_to_head') <p class="error">{{ $message }}</p> @enderror
                </div>
            </div>
        </fieldset>

        <div class="flex gap-2">
            <button class="btn-primary" wire:loading.attr="disabled">Save</button>
            <a href="{{ $resident->exists ? route('residents.show', $resident) : route('residents.index') }}" wire:navigate class="btn">Cancel</a>
        </div>
    </form>
</div>
