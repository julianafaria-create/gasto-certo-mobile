<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Gasto Certo</title>

    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/gasto-certo.css') }}" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(120deg, #e8f5e9, #f4f8f4);
            font-family: Arial, sans-serif;
        }

        .box {
            width: 400px;
            margin: 80px auto;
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
            color: white;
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
        <img src="{{ asset('img/logo.png') }}" alt="Logo">
    </div>

    <h3 class="titulo">Gasto Certo</h3>
    <p class="frase">Controle seus gastos de forma simples.</p>

    <form action="{{ route('dashboard') }}" method="GET">

        <div class="form-group">
            <label>E-mail</label>
            <input type="email" class="form-control" placeholder="Digite seu e-mail">
        </div>

        <div class="form-group">
            <label>Senha</label>
            <input type="password" class="form-control" placeholder="Digite sua senha">
        </div>

        <button type="submit" class="btn btn-verde">Entrar</button>

    </form>

    <div class="link">
        <a href="{{ route('cadastro') }}">Não tem conta? Cadastre-se</a>
    </div>

</div>

</body>
</html>