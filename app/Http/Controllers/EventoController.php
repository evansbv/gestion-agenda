<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EventoController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $eventos = Evento::with(['creador', 'participantes'])
            ->where(function($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhereHas('participantes', function($q) use ($user) {
                          $q->where('user_id', $user->id);
                      });
            })
            ->orderBy('fecha_inicio', 'desc')
            ->get();

        return Inertia::render('Eventos/Index', [
            'eventos' => $eventos
        ]);
    }

    public function create()
    {
        $amigos = User::where('role', 'amigo')
            ->where('habilitado', true)
            ->get(['id', 'name', 'email']);

        return Inertia::render('Eventos/Create', [
            'amigos' => $amigos
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo' => 'required|in:reunion,conferencia,cita,fiesta,otro',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'ubicacion' => 'nullable|string|max:255',
            'participantes' => 'nullable|array',
            'participantes.*' => 'exists:users,id'
        ]);

        $evento = auth()->user()->eventosCreados()->create([
            'titulo' => $validated['titulo'],
            'descripcion' => $validated['descripcion'],
            'tipo' => $validated['tipo'],
            'fecha_inicio' => $validated['fecha_inicio'],
            'fecha_fin' => $validated['fecha_fin'],
            'ubicacion' => $validated['ubicacion'],
        ]);

        if (isset($validated['participantes'])) {
            $evento->participantes()->attach($validated['participantes']);
        }

        return redirect()->route('eventos.index')
            ->with('success', 'Evento creado exitosamente');
    }

    public function show(Evento $evento)
    {
        //$this->authorize('view', $evento);

        $evento->load(['creador', 'participantes']);

        return Inertia::render('Eventos/Show', [
            'evento' => $evento
        ]);
    }

    public function edit(Evento $evento)
    {
        //$this->authorize('update', $evento);

        $amigos = User::where('role', 'amigo')
            ->where('habilitado', true)
            ->get(['id', 'name', 'email']);

        $evento->load('participantes');

        return Inertia::render('Eventos/Edit', [
            'evento' => $evento,
            'amigos' => $amigos
        ]);
    }

    public function update(Request $request, Evento $evento)
    {
        //$this->authorize('update', $evento);

        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo' => 'required|in:reunion,conferencia,cita,fiesta,otro',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'ubicacion' => 'nullable|string|max:255',
            'participantes' => 'nullable|array',
            'participantes.*' => 'exists:users,id'
        ]);

        $evento->update([
            'titulo' => $validated['titulo'],
            'descripcion' => $validated['descripcion'],
            'tipo' => $validated['tipo'],
            'fecha_inicio' => $validated['fecha_inicio'],
            'fecha_fin' => $validated['fecha_fin'],
            'ubicacion' => $validated['ubicacion'],
        ]);

        if (isset($validated['participantes'])) {
            $evento->participantes()->sync($validated['participantes']);
        }

        return redirect()->route('eventos.index')
            ->with('success', 'Evento actualizado exitosamente');
    }

    public function destroy(Evento $evento)
    {
        $this->authorize('delete', $evento);

        $evento->delete();

        return redirect()->route('eventos.index')
            ->with('success', 'Evento eliminado exitosamente');
    }
}
