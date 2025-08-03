@extends('layout')

@section('content')
    <h2>Yeni Blog Əlavə Et</h2>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('blogs.store') }}" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="title">Başlıq:</label><br>
            <input type="text" name="title" id="title" value="{{ old('title') }}" required>
        </div>

        <div>
            <label for="content">Məzmun:</label><br>
            <textarea name="content" id="content" rows="8" required>{{ old('content') }}</textarea>
        </div>

        <div>
            <label for="main_image">Əsas Şəkil (istəyə bağlı):</label><br>
            <input type="file" name="main_image" id="main_image" accept="image/*">
        </div>

        <div style="margin-top: 10px;">
            <button type="submit">Yadda saxla</button>
            <a href="{{ route('blogs.index') }}" style="margin-left: 10px;">Ləğv et</a>
        </div>
    </form>
@endsection