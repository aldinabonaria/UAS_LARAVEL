@extends('layouts.article-layout') {{-- pakai layout baru yang sudah kamu buat --}}

@section('content')
<div class="article-detail">
    <h1 class="mb-4">{{ $article->title }}</h1>

    @if ($article->featured_image)
        <img 
        src="{{ asset('storage/' . $article->featured_image) }}" 
        class="img-fluid mb-4 rounded shadow" 
        alt="{{ $article->title }}"
    >
    @endif

    <div class="article-content">
        {!! $article->content !!}
    </div>

    <a href="{{ route('articles.index') }}" class="btn btn-secondary mt-4">
        ← Kembali ke Daftar Artikel
    </a>
</div>
@endsection
