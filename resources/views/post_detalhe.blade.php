@extends('layouts.app')
@section('content')
    <h1>{{ $post['titulo'] }}</h1>
    <p>{{ $post['conteudo'] }}</p>
    <a href="{{ route('posts.index') }}">Voltar para lista</a>
@endsection
