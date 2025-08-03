<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::query();

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->has('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $blogs = $query->latest()->paginate(5);

        return view('blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('blogs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'main_image' => 'nullable|image'
        ]);

        if ($request->hasFile('main_image')) {
            $data['main_image'] = $request->file('main_image')->store('main_images', 'public');
        }

        Blog::create($data);

        return redirect()->route('blogs.index');
    }

    public function show(Blog $blog)
    {
        return view('blogs.show', compact('blog'));
    }

    public function edit(Blog $blog)
    {
        return view('blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'main_image' => 'nullable|image'
        ]);

        if ($request->hasFile('main_image')) {
            if ($blog->main_image) {
                Storage::disk('public')->delete($blog->main_image);
            }
            $data['main_image'] = $request->file('main_image')->store('main_images', 'public');
        }

        $blog->update($data);

        return redirect()->route('blogs.index');
    }

    public function destroy(Blog $blog)
    {
        if ($blog->main_image) {
            Storage::disk('public')->delete($blog->main_image);
        }

        $blog->delete();

        return redirect()->route('blogs.index');
    }
}
