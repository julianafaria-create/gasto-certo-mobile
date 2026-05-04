<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Gasto Certo</title>

    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/gasto-certo.css') }}" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(120deg, #e8f5e9, #f4f8f4);
        }

        .box {
            width: 420px;
            margin: 60px auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        .logo {
            text-align: center;
            margin-bottom: 15px;
        }

        .logo img {
            width: 120px;
        }

        .titulo {
            text-align: center;
            color: #2e7d32;
            font-weight: bold;
        }

        .frase {
            text-align: center;
            color: #666;
            margin-bottom: 20px;
        }

        .btn-verde {
            background: #2e7d32;
            color: white;
            width: 100%;
        }

        .btn-verde:hover {
            background: #1b5e20;
        }

        .link {
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="box">

    <div class="logo">
        <img src="{{ asset('img/logo.png') }}">
    </div>

    <h3 class="titulo">Gasto Certo</h3>
    <p class="frase">Crie sua conta e comece a se organizar.</p>

    <form action="{{ route('dashboard') }}" method="GET">

        <div class="form-group">
            <label>Nome</label>
            <input type="text" class="form-control" placeholder="Digite seu nome">
        </div>

        <div class="form-group">
            <label>E-mail</label>
            <input type="email" class="form-control" placeholder="Digite seu e-mail">
        </div>

        <div class="form-group">
            <label>Senha</label>
            <input type="password" class="form-control" placeholder="Digite sua senha">
        </div>

        <div class="form-group">
            <label>Confirmar senha</label>
            <input type="password" class="form-control" placeholder="Confirme sua senha">
        </div>

        <button class="btn btn-verde">Cadastrar</button>

    </form>

    <div class="link">
        <a href="{{ route('login') }}">Já tem conta? Entrar</a>
    </div>

</div>

</body>
</html>