@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-4">
        <h1>Transações Financeiras</h1>
        <a href="{{ route('transactions.create') }}" class="btn btn-primary">Nova Transação</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Data</th>
                <th>Valor</th>
                <th>CPF</th>
                <th>Status</th>
                <th>Documento</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $t)
            <tr>
                <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                <td>R$ {{ number_format($t->valor, 2, ',', '.') }}</td>
                <td>{{ $t->cpf }}</td>
                <td>{{ $t->status }}</td>
                <td>
                    @if($t->documento)
                        <a href="{{ asset('storage/' . $t->documento) }}" target="_blank">Ver Doc</a>
                    @else
                        -
                    @endif
                </td>
                <td>
                    <div class="d-flex">
                        <a href="{{ route('transactions.edit', $t->id) }}" class="btn btn-sm btn-warning me-2">Editar</a>
                        <form action="{{ route('transactions.destroy', $t->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Excluir?')">Excluir</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection