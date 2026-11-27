@extends('layouts.app')

@section('title', 'blog — portofolio')
@section('logo_image', 'img/8.jpeg')
@section('top_right_image', 'img/9.jpeg')
@section('bottom_left_image', 'img/10.jpeg')
@section('bottom_right_image', 'img/3.jpeg')

@section('content')
    <div class="border-b border-neutral-200">
        <div class="mx-auto w-full max-w-7xl p-6 lg:p-10">
            <h1 class="mb-2 text-4xl font-bold text-black">blog</h1>
            <p class="text-neutral-700">menampilkan 100 data dummy dari factory.</p>
        </div>
    </div>
    
    <div class="mx-auto w-full max-w-4xl p-6 lg:p-10">
        <div class="space-y-4">
            @forelse ($posts as $post)
                <article class="border-2 border-neutral-600 bg-white p-6 hover:bg-amber-50 rounded-sm transition-colors">
                    <div class="block">
                        <div class="mb-2 text-xs font-bold uppercase tracking-wide text-neutral-500 lowercase">
                            {{ $post->created_at->format('d M Y') }}
                        </div>
                        <h2 class="mb-3 text-2xl font-bold text-black leading-tight lowercase">
                            {{ $post->title }}
                        </h2>
                        <p class="text-sm text-neutral-700 line-clamp-3 mb-0 lowercase leading-relaxed">
                            {{ $post->body }}
                        </p>
                    </div>
                </article>
            @empty
                <div class="p-5 border-2 border-neutral-600 bg-white font-bold text-neutral-500">
                    belum ada data blog.
                </div>
            @endforelse

        </div>
    </div>
@endsection