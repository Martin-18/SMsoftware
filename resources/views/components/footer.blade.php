<footer class="bg-slate-950 text-slate-400 pt-14 pb-28 md:pb-8">
    <div class="container mx-auto px-6">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-10">

            {{-- Marca --}}
            <div>
                <a href="{{ route('home') }}" class="text-2xl font-bold text-slate-100">
                    SM<span class="text-blue-500">software</span>
                </a>
                <p class="mt-4 text-sm leading-relaxed text-slate-400">
                    Páginas web para negocios de toda Colombia, 100 % remoto.<br>
                    Soporte técnico a domicilio en Armenia, Quindío.
                </p>
            </div>

            {{-- Servicios --}}
            <div>
                <p class="text-slate-100 font-semibold mb-4 text-sm uppercase tracking-wider">Servicios</p>
                <ul class="space-y-1 text-sm">
                    <li><a href="{{ route('design') }}" class="inline-flex min-h-11 items-center hover:text-slate-200 transition md:min-h-8">Diseño Web</a></li>
                    <li><a href="{{ route('cybersecurity') }}" class="inline-flex min-h-11 items-center hover:text-slate-200 transition md:min-h-8">Ciberseguridad</a></li>
                    <li><a href="{{ route('technical.services') }}" class="inline-flex min-h-11 items-center hover:text-slate-200 transition md:min-h-8">Servicios Técnicos</a></li>
                    <li><a href="{{ route('contact') }}" class="inline-flex min-h-11 items-center hover:text-slate-200 transition md:min-h-8">Contacto</a></li>
                </ul>
            </div>

            {{-- Contacto --}}
            <div>
                <p class="text-slate-100 font-semibold mb-4 text-sm uppercase tracking-wider">Contacto</p>
                <ul class="space-y-1 text-sm">
                    <li>
                        <a href="mailto:{{ config('mail.from.address') }}" class="inline-flex min-h-11 items-center hover:text-slate-200 transition md:min-h-8">
                            {{ config('mail.from.address') }}
                        </a>
                    </li>
                    <li>
                        <a href="https://wa.me/573105341232" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center hover:text-slate-200 transition md:min-h-8">
                            +57 310 534 1232
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-slate-800 pt-6 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-slate-400">
            <p>&copy; {{ date('Y') }} SMsoftware. Todos los derechos reservados.</p>
            <nav aria-label="Documentos legales" class="flex flex-wrap justify-center gap-x-4 gap-y-2">
                <a href="{{ route('terms') }}" class="inline-flex min-h-11 items-center hover:text-slate-200 transition md:min-h-8">Términos del servicio</a>
                <a href="{{ route('privacy') }}" class="inline-flex min-h-11 items-center hover:text-slate-200 transition md:min-h-8">Política de tratamiento de datos</a>
            </nav>
            <p>Hecho con ❤️ en el Quindío</p>
        </div>
    </div>
</footer>
