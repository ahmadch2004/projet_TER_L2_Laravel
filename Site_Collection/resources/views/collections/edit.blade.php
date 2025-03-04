@extends('template')

@section('title') Modifier une collection @endsection

@section('content')
    <div class="user-details container">
        <div class="card">
            <div class="card-header text-center">
            </div>
            <div class="card-body">
                <x-collection_form :action="url('collection', $collection->id)" method="PUT" :user="$user" :collection="$collection" />

            </div>
            <div class="card-footer text-right">
                <a href="{{ route('admin.index') }}" class="btn btn-secondary">Retour</a>
            </div>
        </div>
    </div>
@endsection
