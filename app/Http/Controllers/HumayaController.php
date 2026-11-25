<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HumayaController extends Controller
{
    // 1. Página principal
    public function index()
    {
        $sitio = [
            'nombre' => 'Jardines del Humaya',
            'ciudad' => 'Culiacán, Sinaloa',
            'resumen' => 'Espacio de áreas verdes, monumentos y recorridos conmemorativos en Culiacán.',
        ];

        $secciones = [
            [
                'titulo' => 'Áreas verdes y andadores',
                'detalle' => 'Zonas arboladas y senderos para caminatas tranquilas.',
            ],
            [
                'titulo' => 'Arquitectura y monumentos',
                'detalle' => 'Capillas, mausoleos y estructuras representativas del recinto.',
            ],
            [
                'titulo' => 'Visitas y orientación',
                'detalle' => 'Información general para ubicar áreas y planear visitas.',
            ],
        ];

        // Envía $sitio y $secciones a resources/views/humaya/index.blade.php
        return view('humaya.index', compact('sitio', 'secciones'));
    }

    // 2. Muestra el formulario de opinión
    public function opinion()
    {
        // Abre resources/views/humaya/opinion.blade.php
        return view('humaya.opinion');
    }

    // 3. Recibe y valida los datos enviados por el formulario
    public function guardarOpinion(Request $request)
    {
        // Revisa que 'nombre' y 'comentario' no vayan vacíos y respeten el límite de caracteres
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'comentario' => 'required|string|max:500',
        ]);

        // Regresa a la página de opinión con un mensaje flash de éxito
        return redirect()
            ->route('humaya.opinion')
            ->with('exito', '¡Gracias por compartir tu comentario, ' . $datos['nombre'] . '!');
    }
}