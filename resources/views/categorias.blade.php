@extends('layouts.app')

@section('conteudo')

<h1 class="h3 mb-4 text-gray-800">Categorias</h1>

<div class="card shadow mb-4">
    <div class="card-header">
        <strong>Nova categoria</strong>
    </div>

    <div class="card-body">
        <form>
            <input type="text" class="form-control mb-3" placeholder="Nome da categoria">
            <button class="btn btn-primary">Adicionar</button>
        </form>
    </div>
</div>

<div class="card shadow">
    <div class="card-header">
        <strong>Lista de categorias</strong>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Nome</th>
                <th>Ações</th>
            </tr>

            <tr>
                <td>Alimentação</td>
                <td>
                    <a href="{{ route('editar.categoria') }}" class="btn btn-warning btn-sm">Editar</a>
                    <button class="btn btn-danger btn-sm">Excluir</button>
                </td>
            </tr>
        </table>
    </div>
</div>

@endsection