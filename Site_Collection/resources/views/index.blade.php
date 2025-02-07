@extends('template')

@section('title', 'Bienvenue sur l\'accueil')

@section('content')
<section class="hero">
	<div class="container">
		<h1>Bienvenue sur la page d'accueil</h1>
		<p>Ceci est une page index simple.</p>
		<a href="{{ route('admin.index') }}" class="btn btn-primary w-100">Aller à la page des Utilisateurs</a>
		<div class="cta-buttons">
			<form method="post" action="{{route('logout')}}">
				@csrf
				<button type="submit" href="{{route('logout')}}" class="btn btn-primary">
					Déconnexion
				</button>
			</form>
		</div>
	</div>
</section>
@endsection