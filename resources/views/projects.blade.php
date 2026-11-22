@extends('layouts.app')

@section('title', 'projects — portofolio')
@section('logo_image', 'img/4.jpeg')
@section('top_right_image', 'img/5.jpeg')
@section('bottom_left_image', 'img/6.jpeg')
@section('bottom_right_image', 'img/7.jpeg')

@section('content')
    <div class="border-b border-neutral-200">
        <div class="mx-auto w-full max-w-7xl p-6 lg:p-10">
            <h1 class="mb-2 text-4xl font-bold text-black">projects</h1>
            <p class="text-neutral-700">beberapa project yang pernah saya buat.</p>
        </div>
    </div>
    <div class="mx-auto w-full max-w-7xl p-6 lg:p-10">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            
            @php
                $projects = [
                    ['name' => 'portofolio-web', 'language' => 'laravel', 'desc' => 'website portofolio pribadi dengan gaya brutalism dan tailwind css.'],
                    ['name' => 'e-commerce-app', 'language' => 'php', 'desc' => 'platform toko online dengan fitur keranjang belanja dan payment gateway.'],
                    ['name' => 'weather-cli', 'language' => 'javascript', 'desc' => 'aplikasi terminal untuk mengecek cuaca berdasarkan nama kota.'],
                    ['name' => 'discord-bot', 'language' => 'node.js', 'desc' => 'bot discord untuk memutar musik dan moderasi server otomatis.'],
                    ['name' => 'taillism-clone', 'language' => 'tailwind', 'desc' => 'slicing ui dashboard dari design figma ke dalam kode tailwind.'],
                    ['name' => 'database-api', 'language' => 'go', 'desc' => 'rest api sederhana untuk manajemen data inventaris gudang.'],
                ];
            @endphp

            @foreach ($projects as $project)
                <article class="overflow-hidden border-2 border-neutral-600 bg-white flex flex-col rounded-sm">
                    <div class="p-5 flex-1">
                        <h3 class="mb-2 text-xl font-bold text-black lowercase">{{ $project['name'] }}</h3>
                        <p class="text-sm text-neutral-600 mb-4 lowercase leading-relaxed">
                            {{ $project['desc'] }}
                        </p>
                        <div class="flex flex-wrap gap-3 text-xs font-bold text-neutral-500 lowercase">
                            <span>{{ $project['language'] }}</span>
                        </div>
                    </div>
                </article>
            @endforeach

        </div>
    </div>
@endsection