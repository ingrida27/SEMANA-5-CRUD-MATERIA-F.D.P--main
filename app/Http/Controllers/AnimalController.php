<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Animal;
use App\Models\Tutor;
use Illuminate\Http\RedirectResponse;

class AnimalController extends Controller
{
    public function index()
    {
        $animais = Animal::with('tutor')->get();
        return view('animais.index', compact('animais'));
    }

    public function create()
    {
        $tutores = Tutor::all();
        return view('animais.create', compact('tutores'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nome' => 'required',
            'tipo' => 'required',
            'raca' => 'required',
            'idade' => 'required|numeric',
            'tutor_id' => 'required|exists:tutors,id',
        ]);

        Animal::create($request->all());

        return redirect()->route('animais.index')
            ->with('success', 'Animal cadastrado com sucesso!');
    }
}
