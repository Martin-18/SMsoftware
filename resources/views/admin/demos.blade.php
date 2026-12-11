@extends('layouts.app')

@section('title', 'Demos | Panel SMsoftware')
@section('description', 'Demos de páginas web hechas para clientes posibles de SMsoftware.')

@section('content')
<div class="container mx-auto px-6 py-12">
    <x-admin-nav />

    {{-- Aviso: las demos usan fotos de clientes posibles; solo se ven con la sesión de admin --}}
    <p class="max-w-3xl mx-auto mb-10 rounded-xl border border-amber-500/40 bg-amber-500/10 px-5 py-3 text-center text-sm text-amber-200">
        🔒 Vista privada: solo la ves porque iniciaste sesión como administrador. No aparece en el menú ni en Google.
    </p>

    <section class="mb-14 text-center">
        <h1 class="text-4xl font-bold mb-6 text-white">Demos</h1>
        <p class="text-lg text-slate-400 max-w-2xl mx-auto">
            Páginas de muestra que hicimos para odontólogos y médicos de Armenia, Quindío. No se publican sin su permiso.
        </p>
    </section>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach ($demos as $demo)
            <article class="group bg-slate-900 rounded-2xl border border-slate-800 overflow-hidden hover:border-blue-600 transition">
                <a href="{{ $demo['url'] }}" target="_blank" rel="noopener" class="block overflow-hidden">
                    <img src="{{ asset($demo['imagen']) }}" alt="Página web de {{ $demo['nombre'] }}"
                         width="800" height="500" @if (! $loop->first) loading="lazy" @endif decoding="async"
                         class="w-full aspect-[8/5] object-cover object-top transition duration-300 group-hover:scale-[1.02]">
                </a>
                <div class="p-6">
                    <p class="text-xs font-semibold text-blue-400">Demo {{ $loop->iteration }}</p>
                    <h2 class="mt-1 text-lg font-bold text-white">{{ $demo['nombre'] }}</h2>
                    <p class="text-sm text-slate-400 mt-1">{{ $demo['especialidad'] }}</p>
                    <a href="{{ $demo['url'] }}" target="_blank" rel="noopener"
                       class="inline-block mt-4 text-sm font-semibold text-blue-400 hover:underline">
                        Ver demo
                    </a>
                </div>
            </article>
        @endforeach
    </div>

</div>
@endsection
