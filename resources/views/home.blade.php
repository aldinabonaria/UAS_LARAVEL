@extends('layouts.frontend')

@section('content')

{{-- Banner --}}
<div id="carouselExample" class="carousel slide">
    <div class="carousel-inner">
        @foreach($banners as $key => $banner)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <img src="{{ asset('storage/'.$banner->image_url) }}" class="d-block w-100" style="height:450px;object-fit:cover;">
            <div class="carousel-caption">
                <h3>{{ $banner->title }}</h3>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- Artikel Wisata --}}
<div class="container mt-5">
    <h2 class="mb-4">Destinasi Wisata Terbaru</h2>
    <div class="row">
        @foreach($articles as $article)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="{{ asset('storage/'.$article->image) }}" class="card-img-top" style="height:200px;object-fit:cover;">
                <div class="card-body">
                    <h5>{{ $article->title }}</h5>
                    <p>{{ $article->excerpt }}</p>
                    <a href="/articles/{{ $article->slug }}" class="btn btn-primary btn-sm">Baca</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection
