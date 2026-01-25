<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{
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
            'valor' => 'required|numeric',
            'cpf' => 'required|string',
            'status' => 'required|in:Em processamento,Aprovada,Negada',
            'documento' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        ]);

        if ($request->hasFile('documento')) {
            $data['documento'] = $request->file('documento')->store('documentos');
        }

        $data['user_id'] = Auth::id();

        Transaction::create($data);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transação cadastrada com sucesso!');
    }

    public function show(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'valor' => 'required|numeric',
            'cpf' => 'required|string',
            'status' => 'required|in:Em processamento,Aprovada,Negada',
            'documento' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        ]);

        if ($request->hasFile('documento')) {
            if ($transaction->documento) {
                Storage::delete($transaction->documento);
            }

            $data['documento'] = $request->file('documento')->store('documentos');
        }

        $transaction->update($data);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transação atualizada com sucesso!');
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $transaction->delete(); 

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transação excluída com sucesso!');
    }
}