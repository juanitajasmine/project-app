<!DOCTYPE html>
<html lang="en">
<head>    
  <meta charset="UTF-8">    
  <meta name="viewport" content="width=device-width, initial-scale=1.0">    
  <title>Tentang</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Handwriting & Body -->
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/@phosphor-icons/web"></script>
  <style>
    .font-script { font-family: 'Great Vibes', cursive; }
    .font-body { font-family: 'Quicksand', sans-serif; }
  </style>
</head>
<body class="font-body text-gray-800 bg-white">
    @include('navbar')

    <!-- Hero Section -->
    <section class="relative w-full h-screen flex items-center justify-center">
      <img src="img/g8.png" alt="Pemandangan Sungai" class="absolute inset-0 w-full h-full object-cover">
      <div class="absolute inset-0 bg-black/50"></div>
      <div class="relative z-10 text-center text-white px-6">
        <h1 class="text-5xl md:text-6xl font-bold mb-4 animate-fade-in-down">
          <span class="bg-clip-text text-transparent bg-gradient-to-r from-green-300 via-yellow-300 to-orange-400">
            Tentang Pulau Semut
          </span>
        </h1>
        <p class="text-lg md:text-xl max-w-2xl mx-auto animate-fade-in-up">
          Nikmati keindahan alam, budaya lokal, dan suasana asri yang hanya bisa kamu temukan di Pulau Semut.
        </p>
      </div>
    </section>

    <!-- Content Section -->
    <section class="bg-gray-50 py-20">
      <div class="max-w-6xl mx-auto flex flex-col lg:flex-row items-center lg:space-x-12 px-6">
        
        <!-- Text -->
        <div class="w-full mb-8 lg:mb-0">
          <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">
            ✨ Cari Tahu <span class="text-green-600">Tentang Kami</span>
          </h2>
          <p class="text-gray-600 leading-relaxed mb-6">
            Pulau Semut, sebuah destinasi wisata baru di Pekanbaru, kini resmi diperkenalkan sebagai tujuan wisata unggulan. 
            Berlokasi di Jalan Limbungan, Kelurahan Limbungan, Rumbai Timur, kawasan ini menawarkan keindahan alam yang berpadu dengan nuansa khas Melayu.
          </p>
          <p class="text-gray-600 leading-relaxed">
            Pulau ini memiliki daya tarik utama berupa pemandangan sungai yang memukau dan kehidupan masyarakat lokal yang masih asri. 
            Tidak hanya itu, buah-buahan segar seperti rambutan yang tumbuh subur di kawasan ini memberikan pengalaman berbeda bagi pengunjung.
          </p>
        </div>

        <!-- Image -->
        <div class="w-full lg:w-2/5">
          <div class="rounded-2xl overflow-hidden shadow-2xl transform hover:scale-105 transition duration-500">
            <img src="img/g5.png" alt="Jembatan kayu di Pulau Semut" class="w-full h-[400px] object-cover">
          </div>
        </div>
      </div>
    </section>

    @include('footer')

    <!-- Animasi sederhana -->
    <style>
      @keyframes fade-in-down {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
      }
      @keyframes fade-in-up {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
      }
      .animate-fade-in-down { animation: fade-in-down 1s ease-out; }
      .animate-fade-in-up { animation: fade-in-up 1.2s ease-out; }
    </style>
</body>
</html>
