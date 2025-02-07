@extends('template')

@section('title') Gestion des Utilisateurs @endsection

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4>Liste des Utilisateurs</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th scope="col">Nom d'utilisateur</th>
                        <th scope="col">Email</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($listUser as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td class="text-center">
                            @if(Auth::id() == $user->id)
                                <p>Vous</p>
                            @elseif($user->getRoleNames()->join(', ') == 'admin')
                                <p>Administrateur</p>
							@else
                                <a href="{{ route('admin.show', $user->id) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
								<a href="{{ route('admin.edit', $user->id) }}" class="btn btn-sm btn-warning">
									<i class="bi bi-pencil-square"></i> 
								</a>
                                <form action="{{ route('admin.destroy', $user) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
							@endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
