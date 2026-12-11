<footer class="bg-slate-950 text-slate-400 pt-14 pb-8">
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
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('design') }}" class="hover:text-slate-200 transition">Diseño Web</a></li>
                    <li><a href="{{ route('cybersecurity') }}" class="hover:text-slate-200 transition">Ciberseguridad</a></li>
                    <li><a href="{{ route('technical.services') }}" class="hover:text-slate-200 transition">Servicios Técnicos</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-slate-200 transition">Solicitar cotización</a></li>
                </ul>
            </div>

            {{-- Contacto --}}
            <div>
                <p class="text-slate-100 font-semibold mb-4 text-sm uppercase tracking-wider">Contacto</p>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="mailto:contacto@smsoftware.lat" class="hover:text-slate-200 transition">
                            contacto@smsoftware.lat
                        </a>
                    </li>
                    <li>
                        <a href="https://wa.me/573105341232" target="_blank" class="hover:text-slate-200 transition">
                            +57 310 534 1232
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-slate-800 pt-6 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-slate-600">
            <p>&copy; {{ date('Y') }} SMsoftware. Todos los derechos reservados.</p>
            <nav aria-label="Documentos legales" class="flex flex-wrap justify-center gap-x-4 gap-y-2">
                <a href="{{ route('terms') }}" class="hover:text-slate-300 transition">Términos del servicio</a>
                <a href="{{ route('privacy') }}" class="hover:text-slate-300 transition">Política de tratamiento de datos</a>
            </nav>
            <p>Hecho con ❤️ en el Quindío</p>
        </div>
    </div>
</footer>
