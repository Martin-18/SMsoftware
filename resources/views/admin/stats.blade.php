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
    $maxPerBar = max(1, ...array_column($chartBars, 'count'));
    $byWeek = $days > 30;
    $totalDevices = max(1, array_sum($devices));
@endphp

@section('content')
<div class="container mx-auto px-6 py-12">
    <x-admin-nav />

    <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-white">Estadísticas</h1>
            <p class="text-sm text-slate-400 mt-1">Solo cuentan personas reales: la página tuvo que estar visible unos segundos o tener desplazamiento. Sin cookies ni direcciones IP.</p>
            <div class="mt-3 flex flex-wrap items-center gap-3 text-sm">
                <span id="estado-dispositivo" class="text-slate-400">Este dispositivo se cuenta en las visitas.</span>
                <button type="button" id="no-contar-dispositivo"
                        class="rounded-lg bg-slate-800 px-3 py-1.5 font-semibold text-slate-200 transition hover:bg-slate-700">
                    No contar este dispositivo
                </button>
            </div>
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

    {{-- Visitas por día (o por semana en 90 días): cada barra muestra su número --}}
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 mb-8">
        <div class="flex flex-wrap justify-between items-baseline gap-2 mb-4">
            <h2 class="text-lg font-bold text-white">{{ $byWeek ? 'Visitas por semana' : 'Visitas por día' }}</h2>
            <p class="text-xs text-slate-400">El número encima de cada barra son las visitas de ese {{ $byWeek ? 'periodo' : 'día' }}.</p>
        </div>
        {{-- En computador las barras se ajustan al ancho; en celular se desliza y arranca mostrando hoy --}}
        <div class="overflow-x-auto pb-2" data-grafica>
            <div class="flex items-end gap-1.5 lg:gap-1">
                @foreach($chartBars as $bar)
                    <div class="flex-1 flex flex-col items-center min-w-[2.2rem] lg:min-w-0" data-visitas="{{ $bar['count'] }}"
                         aria-label="{{ $bar['label'] }} {{ $bar['sublabel'] }}: {{ $bar['count'] }} {{ $bar['count'] === 1 ? 'visita' : 'visitas' }}">
                        <span class="text-xs font-bold mb-1 {{ $bar['count'] > 0 ? 'text-white' : 'text-slate-500' }}">{{ $bar['count'] }}</span>
                        <div class="w-full h-36 flex items-end">
                            <div class="w-full rounded-t {{ $bar['count'] > 0 ? 'bg-blue-500 hover:bg-blue-400' : 'bg-slate-700' }} transition"
                                 style="height: {{ $bar['count'] > 0 ? max(4, round($bar['count'] / $maxPerBar * 100)) : 2 }}%"></div>
                        </div>
                        <span class="text-[11px] font-semibold text-slate-300 mt-2 whitespace-nowrap">{{ $bar['label'] }}</span>
                        <span class="text-[10px] text-slate-400 whitespace-nowrap">{{ $bar['sublabel'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
        <script>
            document.querySelectorAll('[data-grafica]').forEach((grafica) => { grafica.scrollLeft = grafica.scrollWidth; });
        </script>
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

@push('scripts')
<script>
    // "No contar este dispositivo": guarda una marca solo en este navegador; las páginas públicas la leen y no avisan visitas.
    (function () {
        const boton = document.getElementById('no-contar-dispositivo');
        const estado = document.getElementById('estado-dispositivo');

        const pintar = function () {
            let excluido = false;
            try { excluido = localStorage.getItem('sm-no-contar') === '1'; } catch (error) {}
            estado.textContent = excluido ? 'Este dispositivo no se cuenta en las visitas.' : 'Este dispositivo se cuenta en las visitas.';
            boton.textContent = excluido ? 'Volver a contar este dispositivo' : 'No contar este dispositivo';
        };

        boton.addEventListener('click', function () {
            try {
                if (localStorage.getItem('sm-no-contar') === '1') {
                    localStorage.removeItem('sm-no-contar');
                } else {
                    localStorage.setItem('sm-no-contar', '1');
                }
            } catch (error) {}
            pintar();
        });

        pintar();
    })();
</script>
@endpush
