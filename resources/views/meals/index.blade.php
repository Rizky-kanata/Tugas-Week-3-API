<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌍 Daftar Makanan Dunia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-orange-50 to-yellow-100 min-h-screen">

    <div class="max-w-6xl mx-auto px-4 py-10">
        <!-- 🔗 Judul: klik kembali ke menu utama -->
        <h1 class="text-4xl font-bold text-center text-orange-700 mb-4 hover:cursor-pointer hover:scale-105 transition"
            onclick="window.location.href='{{ route('meals.index') }}'">
            🌍 Daftar Makanan Dunia
        </h1>

        <p class="text-center text-gray-600 mb-8">
            Ketik nama makanan, pilih asal negara, atau klik huruf di bawah untuk mencari 🍜
            <br>
            <span class="text-sm text-gray-500">(Noted: tidak semua negara memiliki data)</span>
        </p>

        <!-- 🔍 Form Pencarian + Filter -->
        <form
            id="filterForm"
            action="{{ route('meals.index') }}"
            method="GET"
            class="flex flex-col sm:flex-row justify-center gap-3 mb-10 relative"
        >
            <input
                type="text"
                name="search"
                value="{{ $query ?? '' }}"
                placeholder="🔍 Cari makanan..."
                class="w-full sm:w-1/2 p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-orange-400 outline-none"
            >

            <select
                name="area"
                class="p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-orange-400 outline-none"
                onchange="document.getElementById('filterForm').submit(); showSpinner();"
            >
                <option value="">🌎 Semua Negara</option>
                @foreach($areas as $area)
                    <option value="{{ $area }}" {{ (request('area') == $area) ? 'selected' : '' }}>
                        {{ $area }}
                    </option>
                @endforeach
            </select>

            <select
                name="category"
                class="p-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-orange-400 outline-none"
                onchange="document.getElementById('filterForm').submit(); showSpinner();"
            >
                <option value="">🍱 Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ (request('category') == $cat) ? 'selected' : '' }}>
                        {{ $cat }}
                    </option>
                @endforeach
            </select>

            <button
                type="submit"
                class="bg-orange-500 text-white px-6 py-3 rounded-xl hover:bg-orange-600 transition"
                onclick="showSpinner()"
            >
                Cari
            </button>

            <!-- 🔄 Spinner Loading -->
            <div id="spinner" class="hidden absolute -bottom-12 left-1/2 transform -translate-x-1/2 text-orange-500 text-center">
                <svg class="animate-spin h-8 w-8 mx-auto mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 00-8 8h4z"></path>
                </svg>
                <p>Memuat data makanan...</p>
            </div>
        </form>

        <!-- 🔠 Huruf A–Z -->
        <div class="flex flex-wrap justify-center gap-2 mb-8">
            @foreach(range('A', 'Z') as $letter)
                <a href="{{ route('meals.index', ['search' => $letter]) }}"
                   class="bg-orange-100 hover:bg-orange-300 text-orange-700 font-semibold px-3 py-2 rounded-lg transition"
                   onclick="showSpinner()">
                   {{ $letter }}
                </a>
            @endforeach
        </div>

        <!-- 🍽️ Daftar Makanan -->
        @if(isset($meals) && count($meals) > 0)
            <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($meals as $meal)
                    <div onclick="window.location.href='{{ route('meals.show', $meal['idMeal']) }}'"
                         class="bg-white rounded-2xl shadow hover:shadow-xl transition cursor-pointer overflow-hidden border border-orange-100 hover:scale-105">
                        <img src="{{ $meal['strMealThumb'] }}" alt="{{ $meal['strMeal'] }}" class="w-full h-40 object-cover">
                        <div class="p-4 text-center">
                            <h2 class="font-bold text-lg text-orange-700">{{ $meal['strMeal'] }}</h2>
                            <p class="text-gray-500 text-sm mt-1">{{ $meal['strArea'] ?? 'Unknown' }}</p>
                            <p class="text-xs text-gray-400 italic">{{ $meal['strCategory'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-gray-600 mt-10">😢 Tidak ada makanan ditemukan.</p>
        @endif
    </div>

    <!-- 🔄 JS Spinner -->
    <script>
        function showSpinner() {
            document.getElementById('spinner').classList.remove('hidden');
        }
    </script>

</body>
</html>
