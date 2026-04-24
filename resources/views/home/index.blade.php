@extends('layout.app-layout')

@section('content')
    @include('home.partials.hero')
    @include('home.partials.about')
    @include('home.partials.team')
    @include('home.partials.mission-vision')
    <x-home.lab-tests />
    @include('home.partials.location')
    @include('home.partials.contact')
    {{-- Mensaje generico para WhatsApp para preguntar por los estudios y precios --}}
    <a 
        href="https://wa.me/{{ env('WA_URL') }}?text=Hola,%20buen%20dia,%20me%20gustaria%20saber%20el%20precio%20de%20los%20estudios%20de%20laboratorio." 
        target="_blank" 
        rel="noreferrer" 
        class="fixed bottom-8 right-8 bg-green-500 text-white w-16 h-16 rounded-full flex items-center justify-center text-3xl shadow-2xl shadow-green-500/40 hover:-translate-y-2 hover:bg-green-400 transition-all z-50 group"
    >
        <i class="fab fa-whatsapp"></i>
        <span class="absolute right-full top-1/2 -translate-y-1/2 mr-4 bg-white text-slate-700 text-sm font-bold px-4 py-2 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap shadow-xl pointer-events-none">
            ¿Necesitas ayuda?
            <div class="absolute top-1/2 -right-2 -translate-y-1/2 border-8 border-transparent border-l-white"></div>
        </span>
    </a>
@endsection