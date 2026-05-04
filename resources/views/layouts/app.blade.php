<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Gasto Certo</title>

    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/gasto-certo.css') }}" rel="stylesheet">

    <style>
        .sidebar {
    width: 120px !important;
    min-width: 120px !important;
}

.area-logo {
    text-align: center;
    padding: 20px 0 15px 0;
}

.logo-redonda {
    width: 75px;
    height: 75px;
    border-radius: 50%;
    object-fit: contain;
    background: white;
    padding: 6px;
}

.sidebar .nav-item {
    width: 100%;
}

.sidebar .nav-item .nav-link {
    width: 100% !important;
    padding: 18px 5px !important;
    color: white !important;
    display: flex !important;
    flex-direction: column;
    align-items: center !important;
    justify-content: center !important;
    text-align: center !important;
}

.sidebar .nav-item .nav-link i {
    font-size: 22px;
    margin-bottom: 6px;
    color: white !important;
}

.sidebar .nav-item .nav-link span {
    font-size: 12px;
    color: white !important;
}

.nome-sistema {
    color: #43a047;
    font-size: 18px;
}
.topbar {
    background-color: #e8f5e9 !important;
}
    </style>
</head>

<body id="page-top">

<div id="wrapper">

    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <div class="area-logo">
            <a href="{{ route('dashboard') }}">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="logo-redonda">
            </a>
        </div>

        <hr class="sidebar-divider">

        <li class="nav-item">
            <a class="nav-link" href="{{ route('dashboard') }}">
                <i class="fas fa-fw fa-home"></i>
                <span>Início</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('gastos') }}">
                <i class="fas fa-fw fa-wallet"></i>
                <span>Gastos</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('categorias') }}">
                <i class="fas fa-fw fa-tags"></i>
                <span>Categorias</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('perfil') }}">
                <i class="fas fa-fw fa-user"></i>
                <span>Perfil</span>
            </a>
        </li>

    </ul>

    <div id="content-wrapper" class="d-flex flex-column">

        <div id="content">

           <nav class="navbar navbar-expand navbar-light topbar mb-4 shadow" style="background-color: #e8f5e9;">
                <span class="ml-3 font-weight-bold" style="color: #333;">Gasto Certo</span>
            </nav>

            <div class="container-fluid">
                @yield('conteudo')
            </div>

        </div>

    </div>

</div>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

</body>
</html>