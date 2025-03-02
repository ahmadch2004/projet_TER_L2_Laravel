@extends('template')

@section('title', 'Création de Collections')

@section('content')

<x-collection_form  :user="$user" :action="url('collection')" :return="route('collection.index')"/>

@endsection