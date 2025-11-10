<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JugadoraController extends Controller
{
    public function index(Request $request)
    {
        // Dades inicials per defecte
        $jugadores = $request->session()->get('jugadores', [
            ['nom' => 'Alexia Putellas', 'equip' => 'Barça Femení', 'posicio' => 'Migcampista'],
            ['nom' => 'Esther González', 'equip' => 'Atlètic de Madrid', 'posicio' => 'Davantera'],
            ['nom' => 'Misa Rodríguez', 'equip' => 'Real Madrid Femení', 'posicio' => 'Portera'],
        ]);

        $request->session()->put('jugadores', $jugadores);

        return view('jugadores.index', compact('jugadores'));
    }

    public function create()
    {
        $posicions = ['Portera', 'Defensa', 'Migcampista', 'Davantera'];
        return view('jugadores.create', compact('posicions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|min:3',
            'equip' => 'required|min:2',
            'posicio' => 'required|in:Portera,Defensa,Migcampista,Davantera',
        ]);

        $jugadores = $request->session()->get('jugadores', []);
        $jugadores[] = $validated;
        $request->session()->put('jugadores', $jugadores);

        return redirect()->route('jugadores.index')->with('success', 'Jugadora afegida correctament!');
    }
}
