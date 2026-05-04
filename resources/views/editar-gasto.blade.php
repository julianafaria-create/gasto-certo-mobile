@extends('layouts.app')

@section('conteudo')

<h1 class="h3 mb-4 text-gray-800">Editar Gasto</h1>

<div class="card shadow">
    <div class="card-header">
        <strong>Atualizar gasto</strong>
    </div>

    <div class="card-body">
        <form action="{{ route('gastos') }}" method="GET">
            <div class="form-group">
                <label>Descrição</label>
                <input type="text" class="form-control" value="Mercado">
            </div>

            <div class="form-group">
                <label>Valor</label>
                <input type="number" class="form-control" value="50">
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
                    <option>Lazer</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Atualizar gasto</button>
            <a href="{{ route('gastos') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

@endsection