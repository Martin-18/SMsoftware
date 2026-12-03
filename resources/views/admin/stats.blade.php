@extends('layouts.app')

@section('title', 'Estadísticas | Panel SMsoftware')

@php
    $pageNames = [
        '/' => 'Inicio',
        '/diseno' => 'Diseño Web',
        '/ciberseguridad' => 'Ciberseguridad',
        '/servicios-tecnicos' => 'Servicios Técnicos',
        '/contacto' => 'Contacto',
        '/politica-de-datos' => 'Política de datos',
    ];
    $sourceNames = [
        'directo' => 'Directo o desde una app',
        'google' => 'Google',
        'whatsapp' => 'WhatsApp',
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'otro' => 'Otros sitios',
    ];
    $deviceNames = ['mobile' => '📱 Celular', 'desktop' => '💻 Computador'];
    $maxPerDay = max(1, ...array_values($visitsPerDay));
    $totalDevices = max(1, array_sum($devices));
@endphp

@section('content')
<div class="container mx-auto px-6 py-12">
    <x-admin-nav />

    <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">Estadísticas</h1>
            <p class="text-sm text-slate-400 mt-1">Datos anónimos: sin cookies ni direcciones IP. Tus visitas como administrador no se cuentan.</p>
        </div>

        <div class="flex gap-2 text-sm font-semibold">
            @foreach($periods as $period)
                <a href="{{ route('admin.stats', ['dias' => $period]) }}"
                   class="px-4 py-2 rounded-lg transition {{ $period === $days ? 'bg-blue-600 text-white' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                    {{ $period }} días
                </a>
            @endforeach
        </div>
    </div>

    {{-- Totales --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @foreach([
            ['Visitas', $totals['visits'], 'Páginas abiertas'],
            ['Visitantes', $totals['visitors'], 'Personas distintas por día'],
            ['Clics en WhatsApp', $totals['whatsapp'], 'Posibles clientes'],
            ['Avísame', $totals['avisame'], 'Interesados en ciberseguridad'],
        ] as [$label, $value, $hint])
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                <p class="text-sm text-slate-400">{{ $label }}</p>
                <p class="text-3xl font-black text-white mt-1">{{ number_format($value, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $hint }}</p>
            </div>
        @endforeach
    </div>

    {{-- Visitas por día --}}
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 mb-8">
        <h2 class="text-lg font-bold text-white mb-4">Visitas por día</h2>
        <div class="flex items-end gap-px sm:gap-1 h-40">
            @foreach($visitsPerDay as $date => $count)
                <div class="flex-1 h-full flex items-end" title="{{ \Illuminate\Support\Carbon::parse($date)->format('d/m') }}: {{ $count }} {{ $count === 1 ? 'visita' : 'visitas' }}">
                    <div class="w-full rounded-t bg-blue-500/80 hover:bg-blue-400 transition {{ $count === 0 ? 'opacity-20' : '' }}"
                         style="height: {{ max(2, round($count / $maxPerDay * 100)) }}%"></div>
                </div>
            @endforeach
        </div>
        <div class="flex justify-between text-xs text-slate-500 mt-2">
            <span>{{ \Illuminate\Support\Carbon::parse(array_key_first($visitsPerDay))->format('d/m/Y') }}</span>
            <span>Hoy</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Páginas más vistas --}}
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white mb-4">Páginas más vistas</h2>
            @forelse($topPages as $path => $count)
                <div class="flex justify-between gap-4 py-2 border-b border-slate-800 last:border-0 text-sm">
                    <span class="text-slate-300 truncate">{{ $pageNames[$path] ?? $path }}</span>
                    <span class="text-white font-semibold">{{ $count }}</span>
                </div>
            @empty
                <p class="text-sm text-slate-500">Aún no hay visitas en este periodo.</p>
            @endforelse
        </div>

        {{-- De dónde llegan --}}
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white">De dónde llegan</h2>
            <p class="text-xs text-slate-500 mb-4">Cómo entró cada persona al sitio (no cuenta su navegación entre páginas).</p>
            @forelse($sources as $source => $count)
                <div class="flex justify-between gap-4 py-2 border-b border-slate-800 last:border-0 text-sm">
                    <span class="text-slate-300">{{ $sourceNames[$source] ?? $source }}</span>
                    <span class="text-white font-semibold">{{ $count }}</span>
                </div>
            @empty
                <p class="text-sm text-slate-500">Aún no hay visitas en este periodo.</p>
            @endforelse
        </div>

        {{-- Celular vs computador --}}
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white mb-4">Celular vs computador</h2>
            @forelse($devices as $device => $count)
                <div class="py-2">
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-slate-300">{{ $deviceNames[$device] ?? $device }}</span>
                        <span class="text-white font-semibold">{{ round($count / $totalDevices * 100) }}%</span>
                    </div>
                    <div class="h-2 bg-slate-800 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500 rounded-full" style="width: {{ round($count / $totalDevices * 100) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500">Aún no hay visitas en este periodo.</p>
            @endforelse
        </div>

        {{-- Clics de WhatsApp por página --}}
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white mb-4">Clics de WhatsApp por página</h2>
            @forelse($whatsappByPage as $path => $count)
                <div class="flex justify-between gap-4 py-2 border-b border-slate-800 last:border-0 text-sm">
                    <span class="text-slate-300 truncate">{{ $pageNames[$path] ?? $path }}</span>
                    <span class="text-green-400 font-semibold">{{ $count }}</span>
                </div>
            @empty
                <p class="text-sm text-slate-500">Aún no hay clics en este periodo.</p>
            @endforelse
        </div>

        {{-- Avísame por plan --}}
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 lg:col-span-2">
            <h2 class="text-lg font-bold text-white mb-4">"Avísame" de Ciberseguridad por plan</h2>
            @forelse($avisameByPlan as $plan => $count)
                <div class="flex justify-between gap-4 py-2 border-b border-slate-800 last:border-0 text-sm">
                    <span class="text-slate-300">🔒 {{ $plan }}</span>
                    <span class="text-blue-400 font-semibold">{{ $count }}</span>
                </div>
            @empty
                <p class="text-sm text-slate-500">Nadie ha pedido aviso todavía en este periodo.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
