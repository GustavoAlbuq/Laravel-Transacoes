<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{ // <--- A chave que faltava estava aqui!

    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        return view('transactions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'valor'     => 'required|numeric', // Ajustado para bater com seu Model e Migration
            'cpf'       => 'required|string',
            'status'    => 'required|string',
            'documento' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        if ($request->hasFile('documento')) {
            $data['documento'] = $request->file('documento')->store('transacoes', 'public');
        }

        $data['user_id'] = Auth::id();

        Transaction::create($data);

        return redirect()->route('transactions.index')->with('success', 'Transação criada!');
    }

    public function show($id)
    {
        $transaction = Transaction::where('user_id', Auth::id())->findOrFail($id);
        return view('transactions.edit', compact('transaction'))->with('readonly', true);
    }

    public function edit($id)
    {
        $transaction = Transaction::where('user_id', Auth::id())->findOrFail($id);
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::where('user_id', Auth::id())->findOrFail($id);

        $data = $request->validate([
            'valor'     => 'required|numeric',
            'cpf'       => 'required|string',
            'status'    => 'required|string',
            'documento' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        if ($request->hasFile('documento')) {
            if ($transaction->documento) {
                Storage::disk('public')->delete($transaction->documento);
            }
            $data['documento'] = $request->file('documento')->store('transacoes', 'public');
        }

        $transaction->update($data);

        return redirect()->route('transactions.index')->with('success', 'Transação atualizada!');
    }

    public function destroy($id)
    {
        $transaction = Transaction::where('user_id', Auth::id())->findOrFail($id);
        $transaction->delete(); 
        
        return redirect()->route('transactions.index')->with('success', 'Transação excluída!');
    }
}