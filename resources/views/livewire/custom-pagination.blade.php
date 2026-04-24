@if ($paginator->hasPages())
    @php
        if (! isset($scrollTo)) {
            $scrollTo = 'body';
        }

        $scrollIntoViewJsSnippet = ($scrollTo !== false)
            ? <<<JS
               (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
            JS
            : '';
    @endphp

    <div class="flex justify-center items-center gap-4">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <button disabled class="bg-bio-blue-dark text-white px-6 py-3 rounded-xl font-bold disabled:opacity-50 transition-all cursor-not-allowed">
                <i class="fas fa-chevron-left"></i>
            </button>
        @else
            <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" x-on:click="{!! $scrollIntoViewJsSnippet !!}" class="bg-bio-blue-dark text-white px-6 py-3 rounded-xl font-bold hover:bg-opacity-90 transition-all cursor-pointer">
                <i class="fas fa-chevron-left"></i>
            </button>
        @endif

        {{-- Pagination Elements --}}
        <div class="flex items-center gap-2">
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-bio-blue-dark bg-transparent">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <button type="button" class="w-10 h-10 rounded-full flex items-center justify-center font-bold transition-all cursor-default bg-bio-blue-dark text-white shadow-md shadow-bio-blue-dark/20">
                                {{ $page }}
                            </button>
                        @else
                            <button type="button" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" x-on:click="{!! $scrollIntoViewJsSnippet !!}" class="w-10 h-10 rounded-full flex items-center justify-center font-bold transition-all cursor-pointer bg-slate-200 text-bio-blue-dark hover:bg-slate-300">
                                {{ $page }}
                            </button>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" x-on:click="{!! $scrollIntoViewJsSnippet !!}" class="bg-bio-blue-dark text-white px-6 py-3 rounded-xl font-bold hover:bg-opacity-90 transition-all cursor-pointer">
                <i class="fas fa-chevron-right"></i>
            </button>
        @else
            <button disabled class="bg-bio-blue-dark text-white px-6 py-3 rounded-xl font-bold disabled:opacity-50 transition-all cursor-not-allowed">
                <i class="fas fa-chevron-right"></i>
            </button>
        @endif
    </div>
@endif
