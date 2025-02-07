<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @vite(['resources/css/welcome.css', 'resources/js/app.js'])
</head>
<body>
<header>
    <nav>
        <ul>
            @guest
                <li><a href="{{ route('register') }}" class="btn">Inscription</a></li>
                <li><a href="{{ route('login') }}" class="btn">Connexion</a></li>
            @else
                <li class="welcome-message">
                    <span>Bonjour, {{ auth()->user()->name }} !</span>
                </li>
                <li class="flex-grow"></li>
                <li><a href="{{ url('/') }}">Accueil</a></li>
                <li>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn">
                        Déconnexion
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            @endguest
        </ul>
    </nav>
</header>

<main class="error-container">
    <div class="error-content">
        <h1>Oups ! Une erreur est survenue.</h1>
        <p>Il semble que quelque chose ne se soit pas bien passé. Mais Winter is coming comme on dit dans le milieu ❄️</p>

        <a href="{{ url('/') }}" class="btn btn-primary">
            <i class="fas fa-home"></i> Retourner à l'accueil
        </a>
    </div>
</main>

<footer>
    <p>&copy; 2025 CollectionMania | <a href="#">Conditions d'utilisation</a> | <a href="#">Politique de confidentialité</a></p>
</footer>
</body>
</html>
