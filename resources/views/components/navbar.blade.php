<nav x-data="{ mobileMenuOpen: false, isScrolled: false }" @scroll.window="isScrolled = (window.pageYOffset > 20)"
    :class="{ 'bg-white shadow-md py-3': isScrolled, 'bg-white/80 backdrop-blur-md py-5': !isScrolled }"
    class="fixed top-0 w-full z-50 transition-all duration-300 ease-in-out border-b border-slate-100">

    <div class="container mx-auto px-4 md:px-6">
        <div class="flex items-center justify-between">

            <a href="#home" class="flex items-center space-x-2 group">
                <div class="bg-green-600 p-1.5 rounded-lg group-hover:rotate-12 transition-transform">
                    <i class="fas fa-wheat-awn text-white text-xl"></i>
                </div>
                <span class="text-xl font-bold tracking-tight text-slate-800">Toko<span
                        class="text-green-600">Beras</span></span>
            </a>

            <div class="hidden lg:flex items-center space-x-6">
                @php
                $navItems = [
                ['name' => 'Beranda', 'link' => route('home')],
                ['name' => 'Produk', 'link' => route('produk.index')],
                ['name' => 'Tentang Kami', 'link' => route('tentang-kami.index')],
                ['name' => 'Cara Order', 'link' => route('cara-order.index')],
                ['name' => 'Kontak', 'link' => route('kontak.index')],
                ];
                @endphp

                @foreach($navItems as $item)
                <a href="{{ $item['link'] }}"
                    class="text-sm font-semibold text-slate-600 hover:text-green-600 transition-colors duration-200 uppercase tracking-wide">
                    {{ $item['name'] }}
                </a>
                @endforeach
            </div>

            <div class="hidden lg:block">
                <a href="https://wa.me/628123456789"
                    class="inline-flex items-center justify-center px-6 py-2.5 bg-green-600 text-white font-bold rounded-full hover:bg-green-700 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <i class="fab fa-whatsapp mr-2"></i>
                    Pesan Sekarang
                </a>
            </div>

            <div class="lg:hidden flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-slate-600 focus:outline-none p-2">
                    <svg x-show="!mobileMenuOpen" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="mobileMenuOpen" x-cloak x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="lg:hidden bg-white border-t border-slate-100 shadow-xl">
        <div class="px-4 pt-2 pb-6 space-y-1">
            @foreach($navItems as $item)
            <a href="{{ $item['link'] }}" @click="mobileMenuOpen = false"
                class="block px-3 py-3 text-base font-bold text-slate-700 hover:bg-green-50 hover:text-green-600 rounded-lg">
                {{ $item['name'] }}
            </a>
            @endforeach
            <div class="pt-4 px-3">
                <a href="https://wa.me/628123456789"
                    class="block w-full text-center px-6 py-3 bg-green-600 text-white font-bold rounded-lg shadow-md">
                    Hubungi Kami (WhatsApp)
                </a>
            </div>
        </div>
    </div>
</nav>