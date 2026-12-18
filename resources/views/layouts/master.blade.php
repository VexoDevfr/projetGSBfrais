<!doctype html>
<html lang="fr">
<head>
    <title>projet GSB frais</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="/assets/css/employes.css"/>
    <link rel="stylesheet" href="/assets/css/gsb.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
</head>
<body class="body">
<div>
    <nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">GSBfrais</a>
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle
navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @if(session('id_visiteur'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/listerFrais') }}">Lister</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/ajouterFrais') }}">Ajouter</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/deconnecter') }}">({{ session('visiteur') }})  Se déconnecter</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/connecter') }}">Se connecter</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
</div>
<div class="container">
    @yield('content')
</div>
<script src="/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

