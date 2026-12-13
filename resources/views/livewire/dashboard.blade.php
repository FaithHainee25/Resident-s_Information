<div class="space-y-6">
    <h1 class="text-lg font-medium text-zinc-100">Dashboard</h1>

    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
        @foreach ($stats as $label => $value)
            <div class="panel p-4">
                <div class="text-xs text-zinc-500">{{ $label }}</div>
                <div class="mt-1 text-2xl text-zinc-100 tabular-nums">{{ number_format($value) }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <section class="panel">
            <h2 class="border-b border-zinc-800 px-3 py-2 text-zinc-300">Residents per purok</h2>
            <table class="table">
                <tbody>
                    @forelse ($puroks as $purok => $total)
                        <tr><td>{{ $purok }}</td><td class="text-right tabular-nums">{{ $total }}</td></tr>
                    @empty
                        <tr><td class="text-zinc-500">No data yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section class="panel">
            <h2 class="border-b border-zinc-800 px-3 py-2 text-zinc-300">Recently added</h2>
            <table class="table">
                <tbody>
                    @forelse ($recent as $r)
                        <tr>
                            <td><a href="{{ route('residents.show', $r) }}" wire:navigate class="link">{{ $r->full_name }}</a></td>
                            <td class="text-right text-zinc-500">{{ $r->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td class="text-zinc-500">No residents yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
</div>
