<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $meal['strMeal'] }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-yellow-50 to-orange-100 min-h-screen">

    <div class="max-w-4xl mx-auto px-6 py-10">
        <a href="{{ route('meals.index') }}" class="text-orange-600 hover:underline mb-6 inline-block">← Kembali ke daftar makanan</a>

        <div class="bg-white rounded-3xl shadow-lg overflow-hidden">
            <img src="{{ $meal['strMealThumb'] }}" alt="{{ $meal['strMeal'] }}" class="w-full h-80 object-cover">
            <div class="p-6">
                <h1 class="text-3xl font-bold text-orange-700 mb-3">{{ $meal['strMeal'] }}</h1>
                <p class="text-gray-600 mb-2"><b>Asal:</b> {{ $meal['strArea'] }}</p>
                <p class="text-gray-600 mb-4"><b>Kategori:</b> {{ $meal['strCategory'] }}</p>

                <h2 class="text-xl font-semibold text-orange-700 mt-6 mb-2">🍴 Bahan-bahan:</h2>
                <ul class="list-disc pl-5 text-gray-700">
                    @for ($i = 1; $i <= 20; $i++)
                        @php
                            $ingredient = $meal["strIngredient$i"];
                            $measure = $meal["strMeasure$i"];
                        @endphp
                        @if ($ingredient)
                            <li>{{ $ingredient }} - {{ $measure }}</li>
                        @endif
                    @endfor
                </ul>

<h2 class="text-xl font-semibold text-orange-700 mt-6 mb-2">🍳 Cara Memasak:</h2>
<p class="text-gray-700 leading-relaxed whitespace-pre-line">
    {{ $meal['strInstructions'] }}
</p>

{{-- Tampilkan video YouTube jika ada --}}
@if (!empty($meal['strYoutube']))
    <h2 class="text-xl font-semibold text-red-700 mt-6 mb-2">🎥 Video Tutorial:</h2>
    <div class="aspect-w-16 aspect-h-9">
        <iframe class="w-full h-96 rounded-lg shadow-md"
                src="https://www.youtube.com/embed/{{ Str::after($meal['strYoutube'], 'v=') }}"
                title="Video Resep {{ $meal['strMeal'] }}"
                frameborder="0"
                allowfullscreen>
        </iframe>
    </div>
@endif

