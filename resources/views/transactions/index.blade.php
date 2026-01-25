@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Transações</h4>
    <a href="{{ route('transactions.create') }}" class="btn btn-success">Nova</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Data</th>
            <th>Valor</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transactions as $t)
        <tr>
            <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
            <td>R$ {{ number_format($t->valor, 2, ',', '.') }}</td>
            <td>{{ ucfirst($t->status) }}</td>
            <td>
                <a href="{{ route('transactions.show', $t->id) }}" class="btn btn-sm btn-info">Ver</a>
                <a href="{{ route('transactions.edit', $t->id) }}" class="btn btn-sm btn-warning">Editar</a>

                <form action="/transactions/{{ $t->id }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger"
                        onclick="return confirm('Deseja excluir?')">Excluir</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection