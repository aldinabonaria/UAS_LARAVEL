@extends('layouts.frontend')

@section('content')
<div class="container mt-5">
    <h2>Semua Destinasi Wisata</h2>

    @foreach($articles as $article)
        <div class="mb-4">
            <h4>
                <a href="/articles/{{ $article->slug }}">
                    {{ $article->title }}
                </a>
            </h4>
            <p>{{ $article->excerpt }}</p>
        </div>
    @endforeach
</div>
@endsection
