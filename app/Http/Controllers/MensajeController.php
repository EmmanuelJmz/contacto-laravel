<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MensajeController extends Controller
{
    public function guardar(Request $request)
    {
        $mensajeNuevo = [
            'nombre' => $request->nombre,
            'email' => $request->email,
            'mensaje' => $request->mensaje,
            'fecha' => date('Y-m-d H:i:s')
        ];

        if (Storage::exists('mensajes.json')) {
            $mensajes = json_decode(Storage::get('mensajes.json'), true);
        } else {
            $mensajes = [];
        }

        $mensajes[] = $mensajeNuevo;

        Storage::put('mensajes.json', json_encode($mensajes, JSON_PRETTY_PRINT));

        return response()->json(['ok' => true]);
    }

    public function registros()
    {
        $mensajes = [];

        if (Storage::exists('mensajes.json')) {
            $mensajes = json_decode(Storage::get('mensajes.json'), true);
        }

        return view('registros', compact('mensajes'));
    }
}
