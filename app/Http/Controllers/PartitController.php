<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PartitController extends Controller
{
    public function index(Request $request)
    {
        // Dades inicials
        $partits = $request->session()->get('partits', [
            ['local' => 'Barça Femení', 'visitant' => 'Atlètic de Madrid', 'data' => '2024-11-30', 'resultat' => ''],
            ['local' => 'Real Madrid Femení', 'visitant' => 'Barça Femení', 'data' => '2024-12-15', 'resultat' => '0-3'],
        ]);

        $request->session()->put('partits', $partits);

        return view('partits.index', compact('partits'));
    }

    public function create()
    {
        return view('partits.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'local' => 'required|min:2',
                'visitant' => 'required|min:2|different:local',
                'data' => 'required|date_format:Y-m-d',
                'resultat' => ['nullable', 'regex:/^\d+-\d+$/'],
            ],
            [
                'resultat.regex' => 'El resultat ha de tenir el format X-Y (exemple: 2-1).',
            ]
        );

        $partits = $request->session()->get('partits', []);
        $partits[] = $validated;
        $request->session()->put('partits', $partits);

        return redirect()->route('partits.index')->with('success', 'Partit afegit correctament!');
    }
}
