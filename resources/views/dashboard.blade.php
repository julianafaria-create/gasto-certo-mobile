@extends('layouts.app')

@section('conteudo')

<h1 class="h3 mb-4 text-gray-800">Painel</h1>

<div class="row">

    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-body">
                <h5>Total gasto</h5>
                <h3>R$ 0,00</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-body">
                <h5>Categorias</h5>
                <h3>0</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-body">
                <h5>Últimos gastos</h5>
                <h3>0</h3>
            </div>
        </div>
    </div>

</div>

<p>Bem-vindo ao Gasto Certo. Use o menu ao lado para navegar pelo sistema.</p>

@endsection