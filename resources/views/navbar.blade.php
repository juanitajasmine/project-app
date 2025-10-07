<!-- NAVBAR -->
<nav class="sticky top-0 z-[50] bg-white w-full shadow-md">
  <div class="container max-w-6xl mx-auto flex justify-between items-center h-[80px] px-4">
    <!-- Logo -->
    <img class="h-12" src="/img/image 3.png" alt="Logo Rindu Sempadan">

    <!-- Menu (Desktop) -->
    <ul class="hidden md:flex space-x-6 items-center">
      <li><a href="/" class="hover:text-green-700">Beranda</a></li>
      <li><a href="/hotel" class="hover:text-green-700">Hotel</a></li>
      <li><a href="/tentang" class="hover:text-green-700">Tentang</a></li>
      <li><a href="/kontak" class="hover:text-green-700">Kontak</a></li>
    </ul>

    <!-- Tombol Hamburger (Mobile) -->
    <button id="menu-btn" class="block md:hidden focus:outline-none">
      <!-- Icon Hamburger -->
      <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
        <path d="M4 6h16M4 12h16M4 18h16"></path>
      </svg>
    </button>
  </div>

  <!-- Menu Mobile -->
  <div id="menu" class="hidden md:hidden bg-white shadow-md">
    <ul class="flex flex-col space-y-4 p-4">
      <li><a href="/" class="hover:text-green-700">Beranda</a></li>
      <li><a href="/hotel" class="hover:text-green-700">Hotel</a></li>
      <li><a href="/tentang" class="hover:text-green-700">Tentang</a></li>
      <li><a href="/kontak" class="hover:text-green-700">Kontak</a></li>
    </ul>
  </div>
</nav>

<!-- Script Toggle -->
<script>
  const btn = document.getElementById('menu-btn');
  const menu = document.getElementById('menu');

  btn.addEventListener('click', () => {
    menu.classList.toggle('hidden');
  });
</script>
