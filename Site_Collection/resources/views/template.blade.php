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
            <li><a href="#">Accueil</a></li>
            <li><a href="{{ route('login') }}" class="btn">Connexion</a></li>
            <li><a href="{{ route('register') }}" class="btn">Inscription</a></li>
        </ul>
    </nav>
</header>

<main>
    <section class="hero">
        <div class="container">
            <h1>Bienvenue sur CollectionMania</h1>
            <p>Rassemblez, Partagez, Échangez : Votre Collection, Votre Univers </p>
            <div class="cta-buttons">
                <a href="{{ route('register') }}" class="btn btn-primary">Inscription</a>
                <a href="{{ route('login') }}" class="btn btn-secondary">Connexion</a>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <h2>Rejoignez-nous aujourd'hui</h2>
            <p>Créez votre profil, connectez-vous aux passionnés, et partagez vos collections !</p>
        </div>
    </section>
</main>

<footer>
    <p>&copy; 2025 CollectionMania | <a href="#">Conditions d'utilisation</a> | <a href="#">Politique de confidentialité</a></p>
</footer>
</body>
</html>
