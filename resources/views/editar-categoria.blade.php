@extends('layouts.app')

@section('conteudo')

<h1 class="h3 mb-4 text-gray-800">Editar Categoria</h1>

<div class="card shadow">
    <div class="card-header">
        <strong>Atualizar categoria</strong>
    </div>

    <div class="card-body">
        <form action="{{ route('categorias') }}" method="GET">
            <div class="form-group">
                <label>Nome da categoria</label>
                <input type="text" class="form-control" value="Alimentação">
            </div>

            <button type="submit" class="btn btn-primary">Atualizar categoria</button>
            <a href="{{ route('categorias') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

@endsection