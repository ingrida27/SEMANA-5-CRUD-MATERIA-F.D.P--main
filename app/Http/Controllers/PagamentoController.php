<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pagamento;
use Illuminate\Http\RedirectResponse;

class PagamentoController extends Controller
{
    public function index()
    {
        $pagamentos = Pagamento::with('consulta')->get();
        return view('pagamentos.index', compact('pagamentos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'consulta_id' => 'required|exists:consultas,id',
            'valor' => 'required|numeric',
            'metodo_pagamento' => 'required',
            'status' => 'required',
        ]);

        Pagamento::create($request->all());

        return redirect()->route('pagamentos.index')
            ->with('success', 'Pagamento registrado com sucesso!');
    }
}
