<div>
    <div class="mb-12 max-w-xl mx-auto">
        <div class="relative group">
            <i class="fas fa-search absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-bio-blue-dark transition-colors text-lg"></i>
            <input 
                wire:model.live.debounce.300ms="search"
                type="text" 
                placeholder="Buscar estudio por nombre..." 
                class="w-full pl-14 pr-6 py-4 rounded-2xl bg-white shadow-xl shadow-slate-200/50 border border-slate-100 focus:border-bio-blue-dark focus:ring-4 focus:ring-bio-blue-dark/10 outline-none transition-all text-slate-700 placeholder:text-slate-400 font-medium"
            />
        </div>
    </div>

    @if ($labTests->isEmpty())
        <div class="text-center py-16 bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 mb-10">
            <i class="fas fa-search text-5xl text-slate-200 mb-4"></i>
            <h3 class="text-2xl font-bold text-bio-blue-dark mb-2">Sin resultados</h3>
        </div>
    @else
        <div class="grid md:grid-cols-3 gap-10">
            @foreach ($labTests as $labTest)
                <div wire:key="{{ $labTest->id }}" class="group bg-white rounded-[2.5rem] overflow-hidden shadow-xl shadow-slate-200/50 hover:-translate-y-4 transition-all duration-500 card-zoom flex flex-col">
                    <div class="h-64 overflow-hidden relative shrink-0">
                        <img src="http://localhost:9000{{ $labTest->featured_image }}" class="w-full h-full object-cover transition-transform duration-700" alt="{{ $labTest->name }}" />
                        <div class="absolute inset-0 bg-gradient-to-t from-bio-blue-dark/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <div class="p-8 flex flex-col grow">
                        <h3 class="text-2xl font-bold text-bio-blue-dark mb-3">{{ $labTest->name }}</h3>
                        <p class="text-slate-500 mb-6 grow">{{ $labTest->short_description }}</p>
                        <a
                            href="/estudio/{{ $labTest->slug }}"
                            class="block text-center w-full py-3 rounded-2xl bg-slate-100 font-bold text-bio-blue-dark group-hover:bg-bio-green group-hover:text-white transition-colors cursor-pointer mt-auto"
                        >Ver Detalles</a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $labTests->links('livewire.custom-pagination', data: ['scrollTo' => false]) }}
        </div>
    @endif
</div>
