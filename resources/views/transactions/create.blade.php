<form action="{{ route('transactions.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="mb-3">
        <label class="form-label">CPF do Portador</label>
        <input type="text" name="cpf" class="form-control" placeholder="000.000.000-00" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Valor (R$)</label>
        <input type="number" step="0.01" name="valor" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control" required>
            <option value="Em processamento">Em processamento</option>
            <option value="Aprovada">Aprovada</option>
            <option value="Negada">Negada</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Documento Comprobatório (PDF/Imagem)</label>
        <input type="file" name="documento" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">Salvar Transação</button>
    <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Voltar</a>
</form>