<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MensajeController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $mensajesRecibidos = Mensaje::with('remitente')
            ->where(function($query) use ($user) {
                $query->where('destinatario_id', $user->id)
                      ->orWhere('es_global', true);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $mensajesEnviados = Mensaje::with('destinatario')
            ->where('remitente_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Mensajes/Index', [
            'mensajesRecibidos' => $mensajesRecibidos,
            'mensajesEnviados' => $mensajesEnviados
        ]);
    }

    public function create()
    {
        $usuarios = User::where('id', '!=', auth()->id())
            ->where('habilitado', true)
            ->get(['id', 'name', 'email', 'role']);

        return Inertia::render('Mensajes/Create', [
            'usuarios' => $usuarios
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'contenido' => 'required|string',
            'destinatario_id' => 'nullable|exists:users,id',
            'es_global' => 'boolean'
        ]);

        if ($validated['es_global'] ?? false) {
            if (!auth()->user()->isPropietario()) {
                return back()->withErrors(['error' => 'Solo el propietario puede enviar mensajes globales']);
            }
            $validated['destinatario_id'] = null;
        } else {
            if (!isset($validated['destinatario_id'])) {
                return back()->withErrors(['destinatario_id' => 'Debe seleccionar un destinatario']);
            }
        }

        auth()->user()->mensajesEnviados()->create($validated);

        return redirect()->route('mensajes.index')
            ->with('success', 'Mensaje enviado exitosamente');
    }

    public function marcarLeido(Mensaje $mensaje)
    {
        $user = auth()->user();

        if ($mensaje->destinatario_id !== $user->id && !$mensaje->es_global) {
            abort(403, 'No autorizado');
        }

        $mensaje->update(['leido' => true]);

        return back()->with('success', 'Mensaje marcado como leído');
    }

    public function destroy(Mensaje $mensaje)
    {
        if ($mensaje->remitente_id !== auth()->id()) {
            abort(403, 'No autorizado');
        }

        $mensaje->delete();

        return redirect()->route('mensajes.index')
            ->with('success', 'Mensaje eliminado exitosamente');
    }
}
