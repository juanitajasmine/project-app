
<!DOCTYPE html>
<html lang="id">
 <meta charset="UTF-8">    
  <meta name="viewport" content="width=device-width, initial-scale=1.0">    
  <title>PULAU SEMUT</title>

  <!-- ✅ Open Graph (WhatsApp, Facebook, LinkedIn) -->
  <meta property="og:title" content="Pulau Semut Rumbai">
  <meta property="og:description" content="Nikmati udara segar, pemandangan Sungai Siak, budaya Melayu, dan spot foto menarik di Pulau Semut. Cocok untuk liburan keluarga & edukasi.">
  <meta property="og:image" content="https://pulausemut.blk-pariwisata.my.id/img/g1.png">
  <meta property="og:url" content="https://pulausemut.blk-pariwisata.my.id/">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="id_ID">

  <!-- ✅ Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Pulau Semut Rumbai">
  <meta name="twitter:description" content="Nikmati udara segar, pemandangan Sungai Siak, budaya Melayu, dan spot foto menarik di Pulau Semut.">
  <meta name="twitter:image" content="https://pulausemut.blk-pariwisata.my.id/img/g1.png">

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Handwriting & Body -->
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/@phosphor-icons/web"></script>
  <style>
    .font-script { font-family: 'Great Vibes', cursive; }
    .font-body { font-family: 'Quicksand', sans-serif; }
  </style>
</head>
<body class="font-body bg-gray-50">
 @include('navbar')


  <!-- HERO -->
  <section class="relative w-full h-[500px] bg-[url('img/g1.png')] bg-cover bg-center flex items-center">
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="relative container max-w-6xl mx-auto  text-white">
      <h1 class="text-5xl md:text-6xl font-poppins mb-4">
        Selamat Datang di Pulau Semut
      </h1>
      <p class="text-lg leading-relaxed max-w-3xl">
        Nikmati udara segar , pemandangan sungai siak, Budaya Melayu, dan spot foto yang menarik. Cocok untuk liburan keluarga dan edukasi
      </p>
    </div>
  </section>

  <section class="w-full py-20 bg-black">
    <div class="max-w-6xl mx-auto text-center">
      <h2 class="text-2xl font-bold text-white mb-6">Cara Kerja</h2>
      
   
      <div class="grid grid-cols-1 md:grid-cols-5 gap-6"> <?php
            for($i = 0; $i < count($caraKerjaPost); $i += 1) {
        
        
            ?>
        <div class="bg-orange-500 h-full shadow-md flex flex-col justify-center items-center p-4 aspect-square text-white">
           
        <i class="ph <?php echo $caraKerjaPost[$i]['icon'] ?> text-5xl mb-2"></i>
          <h3 class="text-base font-semibold mb-2 leading-tight"><?php echo $caraKerjaPost[$i]['title'] ?></h3>
          <p class="text-xs text-center leading-tight break-words"><?php echo $caraKerjaPost[$i]['description'] ?></p>
        </div>
  
        <?php } ?>
      </div>
    </div>
  </section>
  
  <section class="w-full py-16 bg-white">
    <div class="max-w-6xl mx-auto  text-center">
      <h2 class="text-3xl font-bold mb-10">Jelajahi Tempat Wisata</h2>
  
      <!-- Grid Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <?php
            for($i = 0; $i < count($jelajahiPost); $i += 1) {
        
        
            ?>
        <!-- Card 1 -->
        <div class="bg-gray-100 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition border-b-4 border-b-orange-500">
          <img src=<?php echo "'/".$jelajahiPost[$i]['img']."'" ?> alt="Dermaga" class="w-full h-48 object-cover">
          <div class="p-4">
            <h3 class="text-lg font-semibold mb-2"><?php echo $jelajahiPost[$i]['title'] ?></h3>
            <p class="text-sm text-gray-700 leading-relaxed">
            <?php echo $jelajahiPost[$i]['description'] ?>
            </p>
          </div>
        </div>
        <?php } ?>
  
      </div>
    </div>
  </section>
  
  <section class="w-full py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto  flex justify-end relative">
      
      <!-- Bingkai Foto (foto besar + 123) -->
      <div class="grid grid-cols-2 gap-1 w-[726px] h-[402px]">
        
        <!-- Foto besar -->
        <div class="relative">
          <img src="img/g5.png" alt="Dermaga" 
               class="w-full h-full object-cover shadow">
        </div>
  
        <!-- Foto 123 -->
        <div class="grid grid-cols-2 grid-rows-2 gap-1">
          <!-- Gambar 1 -->
          <img src="img/g6.png" alt="Saung" class="w-full h-full object-cover shadow">
          <!-- Gambar 2 -->
          <img src="img/g7.png" alt="Gapura" class="w-full h-full object-cover shadow">
          <!-- Gambar 3 -->
          <img src="img/g8.png" alt="Sungai Siak" class="col-span-2 w-full h-full object-cover shadow">
        </div>
      </div>
  
      <!-- Kotak Rekomendasi (mentok kiri) -->
      <div class="absolute left-0 top-1/2 transform -translate-y-1/2 
                  bg-orange-600 text-white p-8 shadow-md 
                  w-[440px] h-[250px] flex flex-col justify-center">
        <h2 class="text-2xl font-bold mb-4">Rekomendasi Kami</h2>
        <p class="mb-6 leading-relaxed">
          Ingin wisata murah tapi tetap seru? Hanya Rp 5.000, kamu bisa nikmati keindahan alam, 
          udara sejuk, dan suasana Melayu khas di Pulau Semut Rumbai.
        </p>
        <div>
        </div>
    
      </div>
  
    </div>
  </section>
  
  
  
  
  
  
  
<!-- FAQ Section -->
<section class="w-full py-16 bg-white">
  <div class="max-w-6xl mx-auto ">
    <h2 class="text-2xl font-bold text-center mb-10">FAQ</h2>
    <?php
            for($i = 0; $i < count($faqPost); $i += 1) {
        
        
            ?>
    <div class="space-y-4">

      <!-- Item 1 -->
      <details class="group border border-gray-200 rounded-lg overflow-hidden">
        <summary class="flex justify-between items-center bg-black text-white px-6 py-4 cursor-pointer">
          <span><?php echo $faqPost[$i]['questions'] ?></span>
          <i class="ph ph-caret-down text-xl transition-transform group-open:rotate-180"></i>
        </summary>
        <div class="px-6 py-4 bg-gray-50 text-gray-700">
        <?php echo $faqPost[$i]['answer'] ?>
        </div>
      </details>
      <?php } ?>
    </div>
  </div>
</section>
 @include('footer')
<!-- Floating WhatsApp dengan pesan otomatis -->
<a href="https://wa.me/628978632647?text=Halo%20Admin%2C%20saya%20mau%20tanya%20tentang%20wisata%20Pulau%20Semut."
   class="fixed bottom-5 right-5 bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-lg transition transform hover:scale-110 z-50"
   target="_blank" rel="noopener noreferrer">
   <i class="ph ph-whatsapp-logo text-3xl"></i>
</a>


</body>
</html>