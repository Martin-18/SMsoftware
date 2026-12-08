<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PortfolioController extends Controller
{
    /**
     * Portafolio de trabajos; privado (ruta con sesión de admin) hasta tener proyectos finales.
     */
    public function index(): View
    {
        return view('portfolio', ['demos' => config('portafolio.demos')]);
    }
}
