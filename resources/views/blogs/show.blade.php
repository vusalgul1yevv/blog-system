@extends('layout')

@section('content')
    <h2>{{ $blog->title }}</h2>

    @if($blog->main_image)
        <img src="{{ asset('storage/' . $blog->main_image) }}" alt="{{ $blog->title }}" width="400"
            style="margin-bottom: 20px;">
    @endif

    <div>
        {!! $blog->content !!}
    </div>

    <div style="margin-top: 20px;">
        <a href="{{ route('blogs.edit', $blog) }}">Redaktə et</a> |
        <a href="{{ route('blogs.index') }}">Geri</a>
    </div>
@endsection