<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DemoController extends Controller
{
    /**
     * Demos hechas para clientes posibles: privadas, solo con la sesión de admin.
     */
    public function index(): View
    {
        return view('admin.demos', ['demos' => config('portafolio.demos')]);
    }
}
