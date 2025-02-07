@extends('template')

@section('title', 'Bienvenue sur l\'accueil')

@section('content')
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
@endsection
