@extends('layouts.app')

@section('conteudo')

<h1 class="h3 mb-4 text-gray-800">Gastos</h1>

<div class="card shadow mb-4">
    <div class="card-header">
        <strong>Cadastrar gasto</strong>
    </div>

    <div class="card-body">
        <form>
            <div class="form-group">
                <label>Descrição</label>
                <input type="text" class="form-control" placeholder="Ex: Lanche, transporte, mercado">
            </div>

            <div class="form-group">
                <label>Valor</label>
                <input type="number" class="form-control" placeholder="Ex: 25.50">
            </div>

            <div class="form-group">
                <label>Data</label>
                <input type="date" class="form-control">
            </div>

            <div class="form-group">
                <label>Categoria</label>
                <select class="form-control">
                    <option>Alimentação</option>
                    <option>Transporte</option>
                    <option>Estudos</option>
                    <option>Lazer</option>
                    <option>Outros</option>
                </select>
            </div>

            <button type="button" class="btn btn-primary">Salvar gasto</button>
        </form>
    </div>
</div>

<div class="card shadow">
    <div class="card-header">
        <strong>Gastos cadastrados</strong>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Descrição</th>
                        <th>Valor</th>
                        <th>Data</th>
                        <th>Categoria</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Exemplo: Mercado</td>
                        <td>R$ 50,00</td>
                        <td>28/04/2026</td>
                        <td>Alimentação</td>
                        <td>
                            <a href="{{ route('editar.gasto') }}" class="btn btn-warning btn-sm">Editar</a>
                            <button type="button" class="btn btn-danger btn-sm">Excluir</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection