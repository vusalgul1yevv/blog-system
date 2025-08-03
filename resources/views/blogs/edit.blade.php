@extends('layout')

@section('content')
    <h2>Blogu Redaktə Et</h2>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('blogs.update', $blog) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label for="title">Başlıq:</label><br>
            <input type="text" name="title" id="title" value="{{ old('title', $blog->title) }}" required>
        </div>

        <div>
            <label for="content">Məzmun:</label><br>
            <textarea name="content" id="content" rows="8" required>{{ old('content', $blog->content) }}</textarea>
        </div>

        <div>
            <label for="main_image">Əsas Şəkil (istəyə bağlı):</label><br>
            @if($blog->main_image)
                <img src="{{ asset('storage/' . $blog->main_image) }}" alt="{{ $blog->title }}" width="300"
                    style="display:block; margin-bottom: 10px;">
            @endif
            <input type="file" name="main_image" id="main_image" accept="image/*">
        </div>

        <div style="margin-top: 10px;">
            <button type="submit">Yadda saxla</button>
            <a href="{{ route('blogs.index') }}" style="margin-left: 10px;">Ləğv et</a>
        </div>
    </form>
@endsection