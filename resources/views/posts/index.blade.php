@extends('layouts.app')

@section('content')
<div class="container">
    <div class="titlebar d-flex justify-content-between align-items-center">
        <h1>✨ Mini Blog ✨</h1>
        <a class="btn" href="{{ route('posts.create') }}">+ Novo Post</a>
    </div>
    <hr>

    {{-- Mensagem de sucesso --}}
    @if ($message = Session::get('success'))
    <div class="alert alert-success mt-2">
        <p>{{ $message }}</p>
    </div>
    @endif

    {{-- Lista de posts --}}
    @if (count($posts) > 0)
        @foreach ($posts as $post)
        <div class="post-card row align-items-center">
            <div class="col-3 col-md-2">
                <img src="{{ asset('images/'.$post->image)}}" alt="Imagem do post" class="img-fluid">
            </div>
            <div class="col-9 col-md-10">
                <h4>{{ $post->title }}</h4>
                <p>{{ $post->description }}</p>
                <div class="mt-2">
                    <a href="{{ route('posts.show', $post->id) }}" class="btn btn-primary btn-sm">Ver</a>
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    @else
        <p class="text-center mt-4">🌸 Nenhum post encontrado. Seja a primeira a publicar! 🌸</p>
    @endif
</div>
@endsection
