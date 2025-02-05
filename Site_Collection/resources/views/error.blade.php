<!DOCTYPE html>
<html lang="en">
<head>
    <title>Erreur</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/error.css', 'resources/js/app.js'])
</head>
<body>
    <h1>Oups ! Une erreur est survenue.</h1>
    <p>Il semble que quelque chose ne se soit pas bien passé. Mais ne vous inquiétez pas, on va résoudre ça avec un bon verre de champagne ! 🍾🥂</p>
    
    <!-- Image de champagne -->
    <!--<img class="error-image" src="https://pixabay.com/fr/vectors/faux-erreur-est-manquant-absent-x-2061131/" alt="Image d'erreurs">-->

    <p>Retour à la page d'accueil ?</p>
    <a href="{{ url('/') }}" class="button">Retourner à l'accueil</a>
</body>
</html>
