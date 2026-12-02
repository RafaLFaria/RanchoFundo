<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8" />
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('tema/assets/img/apple-icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('tema/assets/img/favicon.png') }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>Rancho Fundo - @yield('title', 'Início')</title>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no"
        name="viewport" />
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
    <link href="{{ asset('tema/assets/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('tema/assets/css/paper-dashboard.css?v=2.0.1') }}" rel="stylesheet" />

    @yield('styles')

    <style>
        body {
            background-color: #f8f9fa !important;
        }

        .profile-card {
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .profile-card .card-header {
            background-color: #fff;

            .card-danger {
                border: 1px solid #dc3545;
            }

            .card-danger .card-header {
                background-color: #dc3545;
                color: #fff;
            }

            .sidebar .nav li.active>a i {
                color: #56877d;
            }

            .sidebar .nav li.active>a p {
                font-weight: 600;
            }

            input:-webkit-autofill,
            input:-webkit-autofill:hover,
            input:-webkit-autofill:focus,
            input:-webkit-autofill:active {
                -webkit-box-shadow: 0 0 0 30px white inset !important;
                box-shadow: 0 0 0 30px white inset !important;
            }
    </style>
</head>


<body class="d-flex flex-column min-vh-100">
    <div class="wrapper flex-grow-1">
        <div class="sidebar" data-color="white" data-active-color="success">
            <div class="logo">
                <a href="{{ url('dashboard') }}" class="simple-text logo-normal">
                    <img src="{{ asset('tema/assets/img/logoPad.png') }}" alt="Logo"
                        style="width: 55px; height: auto; vertical-align: middle;">
                    <span style="vertical-align: middle;">Rancho Fundo</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <ul class="nav">
                    <li class="{{ request()->is('dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}">
                            <i class="nc-icon nc-bank"></i>
                            <p>Início</p>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                        <a href="{{ route('profile.edit') }}">
                            <i class="nc-icon nc-single-02"></i>
                            <p>Meu Perfil</p>
                        </a>
                    </li>
                    <li class="{{ request()->is('produtos*') ? 'active' : '' }}">
                        <a href="{{ route('produtos.index') }}">
                            <i class="nc-icon nc-box"></i>
                            <p>Produtos</p>
                        </a>
                    </li>
                    <li class="{{ request()->is('unidade*') ? 'active' : '' }}">
                        <a href="{{ route('unidade.index') }}">
                            <i class="nc-icon nc-ruler-pencil"></i>
                            <p>Unidades</p>
                        </a>
                    </li>
                    <li class="{{ request()->is('fornecedores*') ? 'active' : '' }}">
                        <a href="{{ route('fornecedores.index') }}">
                            <i class="nc-icon nc-delivery-fast"></i>
                            <p>Fornecedores</p>
                        </a>
                    </li>
                    @if (Auth::user() && Auth::user()->is_admin)
                        <li class="{{ request()->is('funcionarios*') ? 'active' : '' }}">
                            <a href="{{ route('funcionarios.index') }}">
                                <i class="nc-icon nc-badge"></i>
                                <p>Funcionários</p>
                            </a>
                        </li>
                    @endif
                    <li class="{{ request()->is('compra*') ? 'active' : '' }}">
                        <a href="{{ route('compra.index') }}">
                            <i class="nc-icon nc-cart-simple"></i>
                            <p>Compras</p>
                        </a>
                    </li>
                    <li class="{{ request()->is('baixa*') ? 'active' : '' }}">
                        <a href="{{ route('baixa.index') }}">
                            <i class="nc-icon nc-simple-remove"></i>
                            <p>Baixas</p>
                        </a>
                    </li>
                    <li class="{{ request()->is('estoque*') ? 'active' : '' }}">
                        <a href="{{ route('estoque.index') }}">
                            <i class="nc-icon nc-align-center"></i>
                            <p>Estoque</p>
                        </a>
                    </li>
                    <li class="{{ request()->is('movimentacao*') ? 'active' : '' }}">
                        <a href="{{ route('movimentacao.index') }}">
                            <i class="nc-icon nc-money-coins"></i>
                            <p>Movimentação</p>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

            <div class="main-panel d-flex flex-column min-vh-100">
                <nav class="navbar navbar-expand-lg navbar-absolute fixed-top navbar-transparent">
                    <div class="container-fluid">
                        <div class="navbar-wrapper">
                            <div class="navbar-toggle">
                                <button type="button" class="navbar-toggler">
                                    <span class="navbar-toggler-bar bar1"></span>
                                    <span class="navbar-toggler-bar bar2"></span>
                                    <span class="navbar-toggler-bar bar3"></span>

                                </button>
                            </div>
                            <a class="navbar-brand" href="javascript:;">@yield('title')</a>
                        </div>
                    </div>
                </nav>

                <div class="content flex-grow-1">
                    @yield('content')
                </div>

                <footer class="footer footer-black footer-white">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="credits ml-auto">
                                <span class="copyright">
                                    © {{ date('Y') }} Rafas
                                </span>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>

    <script src="{{ asset('tema/assets/js/core/jquery.min.js') }}"></script>
    <script src="{{ asset('tema/assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('tema/assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('tema/assets/js/plugins/perfect-scrollbar.jquery.min.js') }}"></script>
    <script src="{{ asset('tema/assets/js/paper-dashboard.min.js?v=2.0.1') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navbarToggle = document.querySelector('.navbar-toggle');
            const body = document.body;

            if (navbarToggle) {
                navbarToggle.addEventListener('click', function() {
                    if (body.classList.contains('nav-open')) {
                        body.classList.remove('nav-open');
                        document.getElementById('bodyClick')?.remove();
                    } else {
                        body.classList.add('nav-open');
                        const div = document.createElement('div');
                        div.id = 'bodyClick';
                        div.onclick = function() {
                            body.classList.remove('nav-open');
                            div.remove();
                        };
                        document.body.appendChild(div);
                    }
                });
            }
        });
    </script>

</body>

</html>
