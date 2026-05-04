@extends('layouts.app')

@section('conteudo')

<h1 class="h3 mb-4 text-gray-800">Perfil</h1>

<div class="card shadow mb-4">
    <div class="card-header">
        <strong>Dados do usuário</strong>
    </div>

    <div class="card-body">
        <p><strong>Nome:</strong> Juliana Rodrigues</p>
        <p><strong>E-mail:</strong> juliana@email.com</p>

        <a href="{{ route('editar.perfil') }}" class="btn btn-primary">Editar perfil</a>
        <button class="btn btn-danger">Excluir perfil</button>
    </div>
</div>

@endsection