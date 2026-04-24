@extends('layout.app-layout')

@section('content')
    <main class="bg-slate-50 min-h-screen py-24">
        <div class="max-w-5xl mx-auto px-4">
            
            <Link href="/" class="inline-flex items-center gap-2 text-bio-blue-dark font-medium hover:text-bio-green transition-colors mb-8">
                <i class="fas fa-arrow-left"></i> Volver a inicio
            </Link>

            <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-2xl shadow-slate-200/50 mt-6">
                {{-- Hero Section --}}
                @if ($labTest->featured_image)
                    <div class="h-80 relative w-full">
                        <img 
                            src="http://localhost:9000{{ $labTest->featured_image }}" 
                            alt="{{ $labTest->name }}"
                            class="w-full h-full object-cover"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-bio-blue-dark/90 via-bio-blue-dark/40 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-10 md:p-14 w-full">
                            @if ($labTest->category)
                                <span class="inline-block px-4 py-1.5 rounded-full bg-bio-green/20 text-bio-green backdrop-blur-md font-bold text-sm mb-4">
                                    {{ $labTest->category }}
                                </span>
                            @endif
                            <h1 class="text-4xl md:text-5xl font-black text-white tracking-tight">{{ $labTest->name }}</h1>
                        </div>
                    </div>
                @endif

                {{-- Content --}}
                <div class="p-10 md:p-14">
                    
                    {{-- Header for when there is no image --}}
                    @if (! $labTest->featured_image)
                        <div class="mb-10 pb-10 border-b border-slate-100">
                            @if ($labTest->category)
                                <span class="inline-block px-4 py-1.5 rounded-full bg-bio-green/10 text-bio-green font-bold text-sm mb-4">
                                    {{ $labTest->category }}
                                </span>
                            @endif
                            <h1 class="text-4xl md:text-5xl font-black text-bio-blue-dark tracking-tight">{{ $labTest->name }}</h1>
                        </div>
                    @endif

                    <div class="grid md:grid-cols-3 gap-12">
                        {{-- Main Info --}}
                        <div class="md:col-span-2 space-y-10">
                            @if ($labTest->short_description)
                                <div>
                                    <p class="text-xl text-slate-600 font-medium leading-relaxed">
                                        {{ $labTest->short_description }}
                                    </p>
                                </div>
                            @endif

                            @if ($labTest->description)
                                <div>
                                    <h3 class="text-2xl font-bold text-bio-blue-dark mb-4 flex items-center gap-3">
                                        <i class="fas fa-info-circle text-bio-green"></i>
                                        Descripción Detallada
                                    </h3>
                                    <div 
                                        class="text-slate-600 leading-relaxed prose prose-lg" 
                                    >
                                    {{ $labTest->description }}
                                    </div>
                                </div>
                            @endif

                            @if ($labTest->preparation_instructions)
                                <div class="p-8 rounded-3xl bg-amber-50 border border-amber-100">
                                    <h3 class="text-lg font-bold text-amber-800 mb-3 flex items-center gap-3">
                                        <i class="fas fa-clipboard-list"></i>
                                        Instrucciones de Preparación
                                    </h3>
                                    <div 
                                        class="text-amber-700/80 prose prose-amber"
                                    >
                                    {{ $labTest->preparation_instructions }}
                                    </div>
                                </div>
                            @endif

                            @if ($labTest->contraindications)
                                <div class="p-8 rounded-3xl bg-red-50 border border-red-100">
                                    <h3 class="text-lg font-bold text-red-800 mb-3 flex items-center gap-3">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Contraindicaciones
                                    </h3>
                                    <div 
                                        class="text-red-700/80 prose prose-red"
                                    >
                                    {{ $labTest->contraindications }}
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Sidebar Info --}}
                        <div class="space-y-6">
                            <div class="p-8 rounded-3xl bg-slate-50 border border-slate-100 shadow-lg shadow-slate-200/20">
                                <h3 class="font-bold text-bio-blue-dark mb-6 text-lg">Detalles Rápidos</h3>
                                
                                <ul class="space-y-6">
                                    @if ($labTest->processing_time)
                                        <li class="flex items-start gap-4">
                                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                                                <i class="fas fa-clock"></i>
                                            </div>
                                            <div>
                                                <p class="text-sm text-slate-400 font-medium mb-1">Tiempo de entrega</p>
                                                <p class="font-bold text-bio-blue-dark">{{ $labTest->processing_time }}</p>
                                            </div>
                                        </li>
                                    @endif
                                </ul>

                                <div class="mt-8 pt-8 border-t border-slate-200">
                                    {{-- Mensaje con el nombre del estudio --}}
                                    <a target="_blank" href="https://wa.me/{{ env('WA_URL') }}?text=Hola,%20buen%20dia,%20me%20gustaria%20saber%20el%20precio%20del%20estudio%20{{ $labTest->name }}." class="block text-center w-full py-4 rounded-xl bg-bio-green text-white font-bold hover:bg-opacity-90 transition-all shadow-lg shadow-bio-green/30 cursor-pointer">
                                        <i class="fab fa-whatsapp mr-2"></i> Agendar estudio
                                    </a>
                                </div>
                            </div>

                            @if ($labTest->notes)
                                <div class="p-6 rounded-2xl bg-blue-50 border border-blue-100">
                                    <h4 class="text-sm font-bold text-blue-800 mb-2 flex items-center gap-2">
                                        <i class="fas fa-info-circle"></i> Notas Adicionales
                                    </h4>
                                    <div 
                                        class="text-sm text-blue-700 max-h-32 overflow-y-auto pr-2 custom-scrollbar"
                                    ></div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection