@extends('layouts.app')

@section('conteudo')

<h1 class="h3 mb-4 text-gray-800">Editar Perfil</h1>

<div class="card shadow mb-4">
    <div class="card-header">
        <strong>Atualizar dados</strong>
    </div>

    <div class="card-body">
        <form action="{{ route('perfil') }}" method="GET">
            <div class="form-group">
                <label>Nome</label>
                <input type="text" class="form-control" value="Juliana Rodrigues">
            </div>

            <div class="form-group">
                <label>E-mail</label>
                <input type="email" class="form-control" value="juliana@email.com">
            </div>

            <button type="submit" class="btn btn-primary">Atualizar perfil</button>
            <a href="{{ route('perfil') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

@endsection