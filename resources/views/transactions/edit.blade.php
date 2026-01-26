@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <span>Editar Transação #{{ $transaction->id }}</span>
                    <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-secondary">Voltar</a>
                </div>

                <div class="card-body">
                    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="cpf" class="form-label">CPF do Portador</label>
                            <input type="text" name="cpf" id="cpf" class="form-control" value="{{ $transaction->cpf }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="valor" class="form-label">Valor (R$)</label>
                            <input type="number" step="0.01" name="valor" id="valor" class="form-control" value="{{ $transaction->valor }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="Em processamento" {{ $transaction->status == 'Em processamento' ? 'selected' : '' }}>Em processamento</option>
                                <option value="Aprovada" {{ $transaction->status == 'Aprovada' ? 'selected' : '' }}>Aprovada</option>
                                <option value="Negada" {{ $transaction->status == 'Negada' ? 'selected' : '' }}>Negada</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="documento" class="form-label">Documento Comprobatório (PDF ou Imagem)</label>
                            <input type="file" name="documento" id="documento" class="form-control">
                            
                            @if($transaction->documento)
                                <small class="text-muted d-block mt-1">
                                    Arquivo atual: <a href="{{ asset('storage/' . $transaction->documento) }}" target="_blank">Ver anexo</a>
                                </small>
                            @endif
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Atualizar Transação</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection