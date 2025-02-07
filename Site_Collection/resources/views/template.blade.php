<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mon Réseau Social')</title>
    @vite(['resources/css/welcome.css', 'resources/css/app.css'])
</head>
<body>
<header>
    <nav>
        <ul>
			@guest
				<li><a href="{{ route('register') }}" class="btn">Inscription</a></li>
				<li><a href="{{ route('login') }}" class="btn">Connexion</a></li>
			@else
				
				<p>Bienvenue, {{ auth()->user()->name }} !</p>
				<li><a href="{{ url('/') }}">Accueil</a></li>
				<li>
					<a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn ">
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

<main>
    @yield('content')
</main>

<footer>
    <p>&copy; 2025 CollectionMania | <a href="#">Conditions d'utilisation</a> | <a href="#">Politique de confidentialité</a></p>
</footer>
</body>
</html>
