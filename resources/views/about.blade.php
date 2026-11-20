@extends('layouts.app')

@section('title', 'about — portofolio')
@section('logo_image', 'img/7.jpeg')
@section('top_right_image', 'img/8.jpeg')
@section('bottom_left_image', 'img/9.jpeg')
@section('bottom_right_image', 'img/10.jpeg')

@section('content')
    <div class="border-b border-neutral-200">
        <div class="mx-auto w-full max-w-7xl p-6 lg:p-10">
            <h1 class="mb-2 text-4xl font-bold text-black">about me</h1>
            <p class="max-w-2xl text-neutral-700">data di bawah ini diambil langsung dari tableplus (sqlite).</p>
        </div>
    </div>
    
    <div class="mx-auto w-full max-w-7xl p-6 lg:p-10 space-y-12">
        
        @if($profile)
        <div class="grid gap-8 md:grid-cols-2 items-center">
            <div>
                <h2 class="mb-2 text-3xl font-bold text-black lowercase">{{ $profile->name }}</h2>
                <h3 class="mb-4 text-xl font-semibold text-amber-700 lowercase">{{ $profile->title }}</h3>
                <p class="text-neutral-700 leading-relaxed lowercase">{{ $profile->bio }}</p>
            </div>
            <div>
                <img src="{{ asset($profile->image_url) }}" alt="picture" class="aspect-square w-full rounded-sm border-2 border-neutral-600 object-cover">
            </div>
        </div>
        
        @endif
        <div>
            <h2 class="mb-6 text-2xl font-bold text-black border-b-2 border-neutral-600 pb-2 lowercase">skills</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach ($skills as $skill)
                    <div class="border-2 border-neutral-600 bg-white p-4 rounded-sm flex justify-between items-center">
                        <div>
                            <h4 class="font-bold text-black lowercase">{{ $skill->name }}</h4>
                            <p class="text-xs text-neutral-500 lowercase">{{ $skill->category }}</p>
                        </div>
                        <span class="text-sm font-bold bg-amber-100 px-2 py-1 rounded-sm">{{ $skill->proficiency }}%</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            <h2 class="mb-6 text-2xl font-bold text-black border-b-2 border-neutral-600 pb-2 lowercase">experience</h2>
            <div class="space-y-4">
                @foreach ($experiences as $exp)
                    <div class="border-2 border-neutral-600 bg-white p-5 rounded-sm">
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="text-lg font-bold text-black lowercase">{{ $exp->role }} - <span class="text-amber-700">{{ $exp->company }}</span></h4>
                            <span class="text-sm font-semibold bg-neutral-200 px-2 py-1 rounded-sm">{{ $exp->period }}</span>
                        </div>
                        <p class="text-sm text-neutral-700 lowercase">{{ $exp->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
@endsection
