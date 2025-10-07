<!DOCTYPE html>
<html lang="en">
<head>    
  <meta charset="UTF-8">    
  <meta name="viewport" content="width=device-width, initial-scale=1.0">    
  <title>Kontak</title>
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
    #map { border-radius: 12px; }
  </style>
</head>
<body class="font-body">
    @include('navbar')

    <!-- Hero Section -->
    <section class="relative w-full h-[250px] md:h-[400px] lg:h-[500px]">
        <img src="img/g10.png" alt="Pemandangan Sungai" class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-black opacity-30"></div>
        <div class="absolute inset-0 flex items-center justify-center">
          <h1 class="text-white text-3xl md:text-5xl font-bold drop-shadow-lg">Kontak Kami</h1>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="mb-12 bg-white py-16">
        <div class="max-w-6xl container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-start">
                
                <!-- Contact Information -->
                <div class="space-y-8">
                    <!-- Phone -->
                    <div class="flex items-start space-x-4">
                        <i class="ph ph-phone text-green-600 text-2xl"></i>
                        <div>
                            <h4 class="text-sm text-gray-500 mb-1">Requesting A Call:</h4>
                            <p class="text-lg font-semibold text-gray-900">(629) 555-0129</p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="flex items-start space-x-4">
                        <i class="ph ph-envelope text-green-600 text-2xl"></i>
                        <div>
                            <h4 class="text-sm text-gray-500 mb-1">E-mail</h4>
                            <p class="text-lg font-semibold text-gray-900">plusemut@example.com</p>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="flex items-start space-x-4">
                        <i class="ph ph-map-pin text-green-600 text-2xl"></i>
                        <div>
                            <h4 class="text-sm text-gray-500 mb-1">Location</h4>
                            <p class="text-lg font-semibold text-gray-900">Jl. Limbungan, Kel. Limbungan</p>
                        </div>
                    </div>

                    <!-- Hours -->
                    <div class="flex items-start space-x-4">
                        <i class="ph ph-clock text-green-600 text-2xl"></i>
                        <div>
                            <h4 class="text-sm text-gray-500 mb-1">Setiap Hari</h4>
                            <p class="text-lg font-semibold text-gray-900">08.00 - 18.00 WIB</p>
                        </div>
                    </div>
                </div>

                <!-- Map -->
                <div>
                    <div id="map" class="relative z-20 w-full h-[250px] sm:h-[320px] md:h-[400px]">
                        <iframe 
                          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.6272533384044!2d101.48684929999999!3d0.5607324!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5ad4ae43ca5cd%3A0x568c0463fc129e39!2sWisata%20Pulau%20Semut!5e0!3m2!1sid!2sid!4v1759120588619!5m2!1sid!2sid" 
                          width="100%" 
                          height="100%" 
                          style="border:0; border-radius:12px;" 
                          allowfullscreen="" 
                          loading="lazy" 
                          referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('footer')
</body>
</html>
