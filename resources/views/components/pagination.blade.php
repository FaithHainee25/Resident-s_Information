{{-- Plain Livewire pager matching the zinc palette. Usage: {{ $items->links('components.pagination') }} --}}
@if ($paginator->hasPages())
    <nav class="flex items-center justify-between text-zinc-400">
        <span>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}</span>
        <span class="flex items-center gap-2">
            <button type="button" class="btn" wire:click="previousPage('{{ $paginator->getPageName() }}')" @disabled($paginator->onFirstPage())>Prev</button>
            <span class="tabular-nums">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
            <button type="button" class="btn" wire:click="nextPage('{{ $paginator->getPageName() }}')" @disabled(! $paginator->hasMorePages())>Next</button>
        </span>
    </nav>
@endif
