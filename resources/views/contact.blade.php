@extends('layouts.app')

@section('title', 'Contacto: pide tu página web | SMsoftware')
@section('description', 'Escríbenos por WhatsApp o déjanos un mensaje para tu página web o tu servicio técnico. Respondemos en menos de 24 horas y atendemos clientes en toda Colombia.')

@php
    $whatsapp = 'https://wa.me/573105341232?text='.rawurlencode('Hola, quiero información sobre una página web para mi negocio');
    // El primer campo con error recibe el foco al volver del servidor
    $primerError = collect(['name', 'phone', 'email', 'service_interest', 'message', 'privacy'])->first(fn ($campo) => $errors->has($campo));
    $campo = fn (string $nombre): string => 'w-full px-4 py-3 rounded-lg border bg-slate-800 text-white outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-400/60 '
        .($errors->has($nombre) ? 'border-red-400' : 'border-slate-700');
@endphp

@section('content')
<div class="container mx-auto px-6 py-16 max-w-2xl">

    <div class="text-center mb-10">
        <h1 class="text-4xl font-bold text-white mb-4 text-balance">Escríbenos</h1>
        <p class="text-slate-400 text-lg text-pretty">Cuéntanos qué página web o servicio técnico necesitas. Te respondemos en menos de 24 horas y atendemos clientes en toda Colombia.</p>
    </div>

    @if(session('success'))
        <div role="status" class="mb-8 rounded-2xl border border-green-700/60 bg-green-950/40 p-6 text-center">
            <p class="font-semibold text-green-300">{{ session('success') }}</p>
            <p class="mt-2 text-sm text-slate-300">Si es urgente, escríbenos ya por WhatsApp.</p>
            <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-600 transition">
                <x-icon name="whatsapp" class="h-5 w-5" />Escribir por WhatsApp
            </a>
        </div>
    @endif

    {{-- WhatsApp primero: es por donde se cierran las ventas --}}
    <div class="mb-10 rounded-2xl border border-slate-800 bg-slate-900 p-6 text-center">
        <p class="text-white font-semibold">La forma más rápida</p>
        <a href="{{ $whatsapp }}" target="_blank" rel="noopener"
           class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-green-700 px-6 py-4 font-semibold text-white hover:bg-green-600 transition sm:w-auto">
            <x-icon name="whatsapp" class="h-6 w-6" />Escríbenos por WhatsApp
        </a>
        <p class="mt-3 text-sm text-slate-400">+57 310 534 1232 · o déjanos un mensaje aquí abajo</p>
    </div>

    <div class="bg-slate-900 rounded-2xl border border-slate-800 p-8">
        <form action="{{ route('contact.store') }}" method="POST" class="space-y-6" data-contact-form>
            @csrf

            @if ($errors->any())
                <div data-error-summary role="alert" class="rounded-xl border border-red-500/50 bg-red-950/40 p-4 text-sm text-red-200">
                    <p class="font-semibold">Revisa estos campos:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach ($errors->keys() as $campoConError)
                            <li><a href="#{{ $campoConError }}" class="underline underline-offset-2 hover:text-white">{{ $errors->first($campoConError) }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Nombre --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-300 mb-2">
                    Nombre <span class="text-red-400" aria-hidden="true">*</span>
                </label>
                <input type="text" id="name" name="name" autocomplete="name" value="{{ old('name') }}" required maxlength="100"
                       placeholder="Ej: Carlos Gómez" class="{{ $campo('name') }}"
                       @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                       @if($primerError === 'name') autofocus @endif>
                @error('name')
                    <p id="name-error" class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- WhatsApp + Correo --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-300 mb-2">
                        WhatsApp <span class="text-red-400" aria-hidden="true">*</span>
                    </label>
                    <input type="tel" id="phone" name="phone" autocomplete="tel" inputmode="tel" value="{{ old('phone') }}" required maxlength="20"
                           placeholder="310 534 1232" class="{{ $campo('phone') }}"
                           @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror
                           @if($primerError === 'phone') autofocus @endif>
                    @error('phone')
                        <p id="phone-error" class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-300 mb-2">
                        Correo <span class="text-slate-400 font-normal">(opcional)</span>
                    </label>
                    <input type="email" id="email" name="email" autocomplete="email" inputmode="email" value="{{ old('email') }}" maxlength="150"
                           placeholder="tucorreo@ejemplo.com" class="{{ $campo('email') }}"
                           @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                           @if($primerError === 'email') autofocus @endif>
                    @error('email')
                        <p id="email-error" class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Servicio --}}
            <div>
                <label for="service_interest" class="block text-sm font-semibold text-slate-300 mb-2">
                    ¿Qué servicio te interesa? <span class="text-red-400" aria-hidden="true">*</span>
                </label>
                <select id="service_interest" name="service_interest" required class="{{ $campo('service_interest') }}"
                        @error('service_interest') aria-invalid="true" aria-describedby="service_interest-error" @enderror
                        @if($primerError === 'service_interest') autofocus @endif>
                    <option value="">Selecciona una opción...</option>
                    <optgroup label="Página web">
                        <option value="diseno_basico" @selected(old('service_interest') === 'diseno_basico')>Plan Básico ($499.000)</option>
                        <option value="diseno_intermedio" @selected(old('service_interest') === 'diseno_intermedio')>Plan Intermedio ($799.000)</option>
                        <option value="diseno_premium" @selected(old('service_interest') === 'diseno_premium')>Plan Premium ($1.199.000)</option>
                        <option value="diseno" @selected(old('service_interest') === 'diseno')>No sé cuál plan me sirve</option>
                    </optgroup>
                    <option value="ciberseguridad" {{ old('service_interest') === 'ciberseguridad' ? 'selected' : '' }}>Ciberseguridad</option>
                    <option value="servicios_tecnicos" {{ old('service_interest') === 'servicios_tecnicos' ? 'selected' : '' }}>Servicios Técnicos</option>
                    <option value="otro"           {{ old('service_interest') === 'otro'           ? 'selected' : '' }}>Otro / No sé aún</option>
                </select>
                @error('service_interest')
                    <p id="service_interest-error" class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Mensaje --}}
            <div>
                <label for="message" class="block text-sm font-semibold text-slate-300 mb-2">
                    Mensaje <span class="text-red-400" aria-hidden="true">*</span>
                </label>
                <textarea id="message" name="message" rows="5" required minlength="10" maxlength="2000"
                          placeholder="Cuéntanos brevemente tu proyecto o necesidad..." class="{{ $campo('message') }} resize-none"
                          @error('message') aria-invalid="true" aria-describedby="message-error" @enderror
                          @if($primerError === 'message') autofocus @endif>{{ old('message') }}</textarea>
                @error('message')
                    <p id="message-error" class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <x-privacy-consent />

            <button type="submit" data-sending-label="Enviando…"
                    class="w-full bg-blue-600 hover:bg-blue-500 text-white font-semibold py-3 rounded-lg transition disabled:opacity-70 disabled:cursor-wait focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-300 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-900">
                Enviar mensaje →
            </button>
        </form>
    </div>
</div>

<script>
    // Evita el doble envío y muestra que el mensaje se está enviando
    document.querySelector('[data-contact-form]')?.addEventListener('submit', function () {
        const boton = this.querySelector('button[type="submit"]');
        boton.disabled = true;
        boton.textContent = boton.dataset.sendingLabel;
    });
</script>
@endsection
