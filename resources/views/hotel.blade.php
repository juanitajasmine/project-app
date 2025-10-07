<!DOCTYPE html>
<html lang="id">
<head>    
  <meta charset="UTF-8">    
  <meta name="viewport" content="width=device-width, initial-scale=1.0">    
  <title>Hotel</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Handwriting & Body -->
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/@phosphor-icons/web"></script>

  <!-- Leaflet CSS & JS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

  <style>
    .font-script { font-family: 'Great Vibes', cursive; }
    .font-body { font-family: 'Quicksand', sans-serif; }
    #map { height: 400px; border-radius: 12px; }
  </style>
</head>
<body>
    @include('navbar')

    <main class="max-w-6xl mx-auto">
      <!-- List Hotel -->
      <section class="mb-12">
          <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Jelajahi Hotel Populer Kami</h2>

          <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
              @foreach($hotels as $hotel)
                  <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                      <img src="storage/{{$hotel->image }}" alt="{{ $hotel->name }}" class="w-full h-64 object-cover">
                      <div class="p-6">
                          <a href="{{ route('detail', $hotel->id) }}" class="text-xl font-bold mb-2">
                              {{ $hotel->name }}
                          </a>
                          <div class="flex items-center mb-2">
                    <!-- Bintang -->
                    <div class="flex text-yellow-400 mr-2">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $hotel->rating)
                                <i class="ph-fill ph-star"></i> <!-- Bintang terisi -->
                            @else
                                <i class="ph ph-star"></i> <!-- Bintang kosong -->
                            @endif
                        @endfor
                    </div>
    <!-- Skor -->
    <span class="text-sm text-gray-600">{{ $hotel->rating }}/5</span>
</div>

                          <p class="text-gray-600 mb-1">
                            <strong>{{$hotel->kota}}, {{$hotel->provinsi}}</strong>
                          </p>
                          <p class="text-gray-700 mb-4">{{ $hotel->deskripsi }}</p>
                          <p class="text-gray-600">{{ $hotel->location }}</p>
                      </div>
                  </div>
              @endforeach
          </div>
      </section>

      <!-- Map Section -->
      <section class=" mb-12 relative z-20">
          <h2 class="text-2xl font-bold text-center mb-4 text-gray-800 ">Peta Lokasi Hotel</h2>
          <div id="map" class="w-full shadow-md"></div>
      </section>
    </main>

    @include('footer')

<script>
    document.addEventListener("DOMContentLoaded", function () {
        var hotels = {!! $hotels->toJson() !!}; 

        var map = L.map('map').setView([-0.502106, 101.447777], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var bounds = [];

        hotels.forEach(function(hotel) {
            if (hotel.detail && hotel.detail.latitude && hotel.detail.longitude) {
                var marker = L.marker([hotel.detail.latitude, hotel.detail.longitude])
                    .addTo(map)
                    .on("click", function () {
                        // Redirect ke halaman detail
                        window.location.href = `/detail/${hotel.id}`;
                    })
                    .bindPopup(`
                        <b>${hotel.name}</b><br>
                        ${hotel.detail.alamat ?? ''}<br>
                        <span class='text-green-600 font-bold'>
                            Rp ${new Intl.NumberFormat('id-ID').format(hotel.detail.harga ?? 0)}
                        </span><br>
                        <small>Klik marker untuk lihat detail</small>
                    `);

                bounds.push([hotel.detail.latitude, hotel.detail.longitude]);
            }
        });

        if (bounds.length > 0) {
            map.fitBounds(bounds);
        }
    });
</script>

</body>
</html>
