@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-12">
    <x-admin-nav />

    <div class="max-w-2xl mx-auto bg-slate-900 p-8 rounded-2xl shadow-sm border border-slate-800">

        <a href="{{ route('admin.contacts') }}" class="text-blue-400 hover:underline mb-6 inline-block text-sm">
            ← Volver a mensajes
        </a>

        <div class="flex justify-between items-start mb-6">
            <h1 class="text-2xl font-bold text-white">{{ $contact->name }}</h1>
            <span class="text-xs font-semibold px-2 py-1 rounded-full
                {{ str_starts_with($contact->service_interest, 'diseno') ? 'bg-blue-900/30 text-blue-400' : ($contact->service_interest === 'ciberseguridad' ? 'bg-slate-800 text-slate-300' : 'bg-amber-900/30 text-amber-400') }}">
                {{ $contact->service_label }}
            </span>
        </div>

        <div class="space-y-4 text-sm text-slate-400 mb-8">
            @if($contact->phone)
            <div class="flex gap-2">
                <span class="font-semibold text-slate-300 w-24">WhatsApp:</span>
                <a href="https://wa.me/57{{ $contact->phone }}" target="_blank" rel="noopener" class="text-blue-400 hover:underline">{{ $contact->phone }}</a>
            </div>
            @endif
            @if($contact->email)
            <div class="flex gap-2">
                <span class="font-semibold text-slate-300 w-24">Correo:</span>
                <a href="mailto:{{ $contact->email }}" class="text-blue-400 hover:underline">{{ $contact->email }}</a>
            </div>
            @endif
            <div class="flex gap-2">
                <span class="font-semibold text-slate-300 w-24">Recibido:</span>
                <span>{{ $contact->created_at->format('d/m/Y \a \l\a\s H:i') }}</span>
            </div>
            <div class="flex gap-2">
                <span class="font-semibold text-slate-300 w-24">Datos:</span>
                @if($contact->privacy_accepted_at)
                    <span class="text-green-400">Autorizó el tratamiento el {{ $contact->privacy_accepted_at->format('d/m/Y H:i') }}</span>
                @else
                    <span class="text-amber-400">Sin autorización registrada (mensaje anterior a la política)</span>
                @endif
            </div>
        </div>

        <div class="bg-slate-800 rounded-xl p-6 border border-slate-700">
            <h3 class="font-semibold text-white mb-3">Mensaje:</h3>
            <p class="text-slate-300 leading-relaxed whitespace-pre-wrap">{{ $contact->message }}</p>
        </div>

        <div class="mt-8 flex gap-4">
            @if($contact->phone)
            <a href="https://wa.me/57{{ $contact->phone }}" target="_blank" rel="noopener"
               class="bg-green-700 text-white px-6 py-2 rounded-lg text-sm font-semibold hover:bg-green-600 transition">
                Responder por WhatsApp
            </a>
            @endif
            @if($contact->email)
            <a href="mailto:{{ $contact->email }}"
               class="bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-semibold hover:bg-blue-500 transition">
                Responder por correo
            </a>
            @endif
            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
                  onsubmit="return confirm('¿Eliminar este mensaje?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-semibold px-2 py-2">
                    Eliminar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection