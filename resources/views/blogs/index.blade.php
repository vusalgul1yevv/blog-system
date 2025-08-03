@extends('layout')

@section('content')
    <form method="GET" action="{{ route('blogs.index') }}">
        <input type="text" name="search" placeholder="Axtar..." value="{{ request('search') }}">
        <input type="date" name="date" value="{{ request('date') }}">
        <button type="submit">Filtrlə</button>
    </form>

    @if($blogs->count())
        @foreach($blogs as $blog)
            <div style="border-bottom: 1px solid #ccc; padding: 10px 0;">
                <h2><a href="{{ route('blogs.show', $blog) }}">{{ $blog->title }}</a></h2>

                @if($blog->main_image)
                    <img src="{{ asset('storage/' . $blog->main_image) }}" alt="{{ $blog->title }}" width="300">
                @endif

                <p>{{ Str::limit(strip_tags($blog->content), 150) }}</p>

                <a href="{{ route('blogs.edit', $blog) }}">Redaktə</a> |

                <form action="{{ route('blogs.destroy', $blog) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Silmək istədiyinizə əminsiniz?')">Sil</button>
                </form>
            </div>
        @endforeach

        <div style="margin-top: 20px;">
            {{ $blogs->withQueryString()->links() }}
        </div>
    @else
        <p>Blog tapılmadı.</p>
    @endif
@endsection