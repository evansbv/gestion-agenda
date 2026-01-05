<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AmigoController extends Controller
{
    public function index()
    {
        $amigos = User::where('role', 'amigo')
            ->orderBy('habilitado', 'desc')
            ->orderBy('name')
            ->get();

        return Inertia::render('Amigos/Index', [
            'amigos' => $amigos
        ]);
    }

    public function habilitar(User $usuario)
    {
        if (!auth()->user()->isPropietario()) {
            abort(403, 'Solo el propietario puede habilitar usuarios');
        }

        if ($usuario->role !== 'amigo') {
            return back()->withErrors(['error' => 'Solo se pueden habilitar amigos']);
        }

        $usuario->update(['habilitado' => true]);

        return back()->with('success', 'Amigo habilitado exitosamente');
    }

    public function deshabilitar(User $usuario)
    {
        if (!auth()->user()->isPropietario()) {
            abort(403, 'Solo el propietario puede deshabilitar usuarios');
        }

        if ($usuario->role !== 'amigo') {
            return back()->withErrors(['error' => 'Solo se pueden deshabilitar amigos']);
        }

        $usuario->update(['habilitado' => false]);

        return back()->with('success', 'Amigo deshabilitado exitosamente');
    }

    public function destroy(User $usuario)
    {
        if (!auth()->user()->isPropietario()) {
            abort(403, 'Solo el propietario puede eliminar usuarios');
        }

        if ($usuario->role !== 'amigo') {
            return back()->withErrors(['error' => 'Solo se pueden eliminar amigos']);
        }

        $usuario->delete();

        return redirect()->route('amigos.index')
            ->with('success', 'Amigo eliminado exitosamente');
    }
}
