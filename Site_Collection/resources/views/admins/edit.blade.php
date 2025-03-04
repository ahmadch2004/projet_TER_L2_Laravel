@extends('template')

@section('title') Modifier un utilisateur @endsection

@section('content')
    <div class="user-details container">
        <div class="card">
            <div class="card-header text-center">
                <h4>Modifier l'utilisateur : {{ $admin->name }}</h4>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <x-user_form :action="url('admin', $admin->id)" method="PUT" :user="$admin" :roles="$roles" />
            </div>
            <div class="card-footer text-right">
                <a href="{{ route('admin.index') }}" class="btn btn-secondary">Retour</a>
            </div>
        </div>
    </div>
@endsection
