<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Holiday</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
        }
    </style>
</head>
<body class="bg-white">
@include('navbar')
<div class="w-full mx-auto mt-10 mb-10 space-y-10">
    {{-- GALERI --}}
    <div class="max-w-6xl m-auto">
        <h3 class="poppins-bold text-2xl text-[#282414] mb-4">Galeri {{ $hotel->name }}</h3>

        <div class="grid grid-cols-2 gap-4">
            {{-- Kiri: Foto utama --}}
            <div>
                <img class="w-full h-[530px] rounded-xl object-cover" src="/storage/{{ $hotel->image }}"
                    alt="Foto utama {{ $hotel->name }}">
            </div>

            {{-- Kanan: Foto tambahan (2 kolom vertikal) --}}
            <div class="grid grid-rows-2 gap-4">
                @if($hotel->detail && $hotel->detail->image2)
                    <img class="w-full h-[260px] rounded-xl object-cover" src="/storage/{{ $hotel->detail->image2 }}"
                        alt="Foto tambahan 1 {{ $hotel->name }}">
                @endif

                @if($hotel->detail && $hotel->detail->image3)
                    <img class="w-full h-[260px] rounded-xl object-cover" src="/storage/{{ $hotel->detail->image3 }}"
                        alt="Foto tambahan 2 {{ $hotel->name }}">
                @endif
            </div>
        </div>
    </div>

</div>

{{-- DETAIL HOTEL --}}
<section class="max-w-6xl m-auto flex flex-col md:flex-row justify-between items-start md:items-center">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">{{ $hotel->name }}</h1>
        <div class="flex items-start text-gray-600 mb-4">
            <i class="ph-map-pin-line mr-2 text-xl mt-1"></i>
            <p>{{ $hotel->alamat }}</p>
        </div>
    </div>
    <div class="mt-4 md:mt-0 text-right">
        <p class="text-xl md:text-2xl font-bold text-green-600">Rp {{ number_format($hotel->detail->harga, 0, ',', '.') }}
        </p>
    </div>
</section>

{{-- FASILITAS --}}
<section class="max-w-6xl m-auto">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Fasilitas</h2>
    <ul class="space-y-2 text-gray-600">
        <li class="flex items-center"><i class="ph ph-car-simple text-xl mr-2"></i>Tempat Parkir</li>
        <li class="flex items-center"><i class="ph ph-wifi-high text-xl mr-2"></i>Wi-Fi</li>
        <li class="flex items-center"><i class="ph ph-wind text-xl mr-2"></i>AC</li>
    </ul>
    <p class="mt-6 text-gray-600">Keseluruhan lokasi bagus untuk wisata, rekreasi, bersantap, dan berkeliling.</p>
</section>

{{-- LOKASI GMAPS LEAFLET --}}
<section class="max-w-6xl m-auto relative z-20">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Location by Gmaps</h2>
    <div id="map" class="w-full h-[400px] border rounded-lg shadow-md"></div>
</section>
</div>

{{-- LEAFLET SCRIPT --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Ambil koordinat dari tabel detail_hotels (fallback ke default jika null)
        var lat = {{ $hotel->detail->latitude }};
        var lng = {{$hotel->detail->longitude }};

        var map = L.map('map').setView([lat, lng], 15);

        // Tile dari OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Marker hotel
        L.marker([lat, lng])
            .addTo(map)
            .bindPopup(`
                <b>{{ $hotel->name }}</b><br>
                {{ $hotel->alamat }}<br>
                <span class='text-green-600 font-bold'>
                    Rp {{ number_format($hotel->detail->harga ?? 0, 0, ',', '.') }}
                </span>
            `)
            .openPopup();
    });
</script>



    @include('footer')

</body>
</html>