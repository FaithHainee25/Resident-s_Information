@php
    $r = $resident;
    $yes = fn ($b) => $b ? 'Yes' : 'No';
    $sections = [
        'Identity' => [
            'Full name' => trim("{$r->first_name} {$r->middle_name} {$r->last_name} {$r->suffix}"),
            'Sex' => $r->sex,
            'Birthdate' => $r->birthdate->format('F j, Y'),
            'Age' => $r->age.($r->is_senior ? ' (senior citizen)' : ''),
            'Civil status' => $r->civil_status,
        ],
        'Contact & address' => [
            'Phone' => $r->phone,
            'Email' => $r->email,
            'Address' => collect([$r->house_no, $r->street, $r->purok])->filter()->implode(', '),
        ],
        'Socio-economic' => [
            'Occupation' => $r->occupation,
            'Registered voter' => $yes($r->is_voter),
            'PWD' => $yes($r->is_pwd),
            '4Ps beneficiary' => $yes($r->is_4ps),
            'Indigent' => $yes($r->is_indigent),
        ],
    ];
@endphp

<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h1 class="text-lg font-medium text-zinc-100">{{ $r->full_name }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('residents.index') }}" wire:navigate class="btn">Back</a>
            <a href="{{ route('residents.edit', $r) }}" wire:navigate class="btn-primary">Edit</a>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        @foreach ($sections as $title => $rows)
            <section class="panel">
                <h2 class="border-b border-zinc-800 px-3 py-2 text-zinc-300">{{ $title }}</h2>
                <dl class="divide-y divide-zinc-800/60">
                    @foreach ($rows as $k => $v)
                        <div class="grid grid-cols-3 gap-2 px-3 py-2">
                            <dt class="text-zinc-500">{{ $k }}</dt>
                            <dd class="col-span-2">{{ filled($v) ? $v : '—' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        @endforeach

        <section class="panel">
            <h2 class="border-b border-zinc-800 px-3 py-2 text-zinc-300">
                Household {{ $r->household ? '· '.$r->household->household_no : '' }}
            </h2>
            @if ($r->household)
                <table class="table">
                    <tbody>
                        @foreach ($r->household->members->sortBy(fn ($m) => $m->relationship_to_head !== 'Head') as $m)
                            <tr>
                                <td>
                                    @if ($m->is($r)) {{ $m->full_name }}
                                    @else <a href="{{ route('residents.show', $m) }}" wire:navigate class="link">{{ $m->full_name }}</a>
                                    @endif
                                </td>
                                <td class="text-zinc-400">{{ $m->relationship_to_head }}</td>
                                <td class="text-right tabular-nums text-zinc-400">{{ $m->age }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="px-3 py-2 text-zinc-500">Not assigned to a household.</p>
            @endif
        </section>
    </div>
</div>
