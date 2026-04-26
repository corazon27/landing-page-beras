<x-layout.app>
    <section id="home" class="relative min-h-screen flex items-center pt-20 bg-white">
        <div class="container mx-auto px-4 md:px-6 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-12">

                <div class="flex-1 text-center lg:text-left">
                    <div
                        class="inline-block px-3 py-1 bg-green-50 text-green-600 text-xs font-bold rounded-md mb-6 uppercase tracking-wider">
                        Partner B2B Terpercaya
                    </div>

                    <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 leading-[1.1]">
                        Suplai Beras Premium Langsung dari <span class="text-green-600">Sumbernya.</span>
                    </h1>

                    <p class="mt-8 text-lg text-slate-600 leading-relaxed max-w-xl">
                        <strong class="text-slate-900 text-green-700">Toko Beras Jaya</strong> adalah perusahaan yang
                        bergerak di bidang perdagangan dan distribusi beras berkualitas untuk kebutuhan pasar B2B
                        seperti pedagang besar, restoran, UMKM kuliner, dan industri makanan.
                    </p>

                    <div class="mt-10 flex flex-wrap gap-4 justify-center lg:justify-start">
                        <a href="https://wa.me/628123456789"
                            class="px-8 py-4 bg-green-600 text-white font-bold rounded-xl shadow-lg hover:bg-green-700 transition-all">
                            Pesan Sekarang
                        </a>
                        <a href="{{ route('produk.index') }}"
                            class="px-8 py-4 bg-white text-slate-700 font-bold rounded-xl border border-slate-200 hover:bg-slate-50 transition-all">
                            Katalog Produk
                        </a>
                    </div>
                </div>

                <div class="flex-1 relative">
                    <div class="rounded-[2rem] overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=800&q=80"
                            alt="Suplai Beras Premium" class="w-full h-[500px] object-cover">
                    </div>
                    <div
                        class="absolute -bottom-6 left-10 bg-white p-4 rounded-2xl shadow-xl flex items-center gap-4 border border-slate-100">
                        <div
                            class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <p class="font-bold text-slate-900">Kualitas Terjamin</p>
                            <p class="text-xs text-slate-500">Lolos kontrol kualitas ketat</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-50">
        <div class="container mx-auto px-4 md:px-6">
            <div class="text-center mb-16">
                <p class="text-green-600 font-bold uppercase tracking-widest text-sm mb-2">Komitmen Kami</p>
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900">Visi & Misi Toko Beras Jaya</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 max-w-6xl mx-auto">
                <div
                    class="bg-slate-900 rounded-[2rem] p-10 md:p-12 relative overflow-hidden shadow-2xl border-t-8 border-green-600">
                    <div class="relative z-10">
                        <div class="flex items-center gap-4 mb-8">
                            <div
                                class="w-12 h-12 bg-green-600/20 rounded-xl flex items-center justify-center text-green-500">
                                <i class="fas fa-eye text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-white">Visi Kami</h3>
                        </div>
                        <p class="text-xl text-slate-300 leading-relaxed italic border-l-4 border-green-600 pl-6">
                            "Menjadi mitra strategis pergudangan dan suplai beras yang paling andal, demi mewujudkan
                            ketahanan stok pangan yang stabil bagi seluruh jaringan bisnis kuliner Indonesia."
                        </p>
                    </div>
                    <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-green-600/10 rounded-full blur-3xl"></div>
                </div>

                <div
                    class="bg-white rounded-[2rem] p-10 md:p-12 shadow-xl border-t-8 border-green-600 border border-slate-100">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-green-600">
                            <i class="fas fa-bullseye text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900">Misi Kami</h3>
                    </div>

                    <ul class="space-y-6">
                        <li class="flex items-start gap-4">
                            <div
                                class="mt-1 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-[10px] text-green-600"></i>
                            </div>
                            <p class="text-slate-600 font-medium leading-tight">Menjamin standarisasi kualitas beras
                                melalui kontrol ketat di setiap jalur masuk gudang.</p>
                        </li>
                        <li class="flex items-start gap-4">
                            <div
                                class="mt-1 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-[10px] text-green-600"></i>
                            </div>
                            <p class="text-slate-600 font-medium leading-tight">Mengoptimalkan sistem logistik untuk
                                memastikan ketepatan waktu pengiriman harian mitra.</p>
                        </li>
                        <li class="flex items-start gap-4">
                            <div
                                class="mt-1 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-[10px] text-green-600"></i>
                            </div>
                            <p class="text-slate-600 font-medium leading-tight">Membangun ekosistem harga yang adil dan
                                transparan bagi petani lokal maupun pelaku B2B.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="container mx-auto px-4 md:px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-4">Mengapa Memilih Kami?</h2>
                <p class="text-slate-500 max-w-2xl mx-auto">
                    Komitmen kami pada kualitas, transparansi harga, dan manajemen stok yang profesional untuk mendukung
                    stabilitas bisnis Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">

                <div
                    class="bg-white p-10 rounded-[2rem] shadow-xl border border-slate-50 flex flex-col items-center text-center group hover:border-green-500 transition-all duration-300">
                    <div class="mb-8 transform group-hover:scale-110 transition-transform">
                        <div class="w-24 h-24 bg-orange-50 rounded-full flex items-center justify-center">
                            <i class="fas fa-certificate text-5xl text-orange-500"></i>
                        </div>
                    </div>
                    <h4 class="text-xl font-extrabold text-slate-900 mb-4">Kualitas Terstandarisasi</h4>
                    <p class="text-slate-500 leading-relaxed text-sm">
                        Beras diproses melalui seleksi ketat di pintu masuk gudang untuk memastikan bulir utuh, putih
                        alami, dan bebas dari benda asing. Jaminan kepuasan konsumen Anda.
                    </p>
                </div>

                <div
                    class="bg-white p-10 rounded-[2rem] shadow-xl border border-slate-50 flex flex-col items-center text-center group hover:border-green-500 transition-all duration-300">
                    <div class="mb-8 transform group-hover:scale-110 transition-transform">
                        <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center">
                            <i class="fas fa-tags text-5xl text-green-600"></i>
                        </div>
                    </div>
                    <h4 class="text-xl font-extrabold text-slate-900 mb-4">Harga Grosir Kompetitif</h4>
                    <p class="text-slate-500 leading-relaxed text-sm">
                        Dapatkan harga terbaik melalui kontrak kerjasama langsung tanpa perantara. Kami menjaga
                        stabilitas harga harian untuk mengamankan margin keuntungan usaha Anda.
                    </p>
                </div>

                <div
                    class="bg-white p-10 rounded-[2rem] shadow-xl border border-slate-50 flex flex-col items-center text-center group hover:border-green-500 transition-all duration-300">
                    <div class="mb-8 transform group-hover:scale-110 transition-transform">
                        <div class="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center">
                            <i class="fas fa-truck-fast text-5xl text-blue-600"></i>
                        </div>
                    </div>
                    <h4 class="text-xl font-extrabold text-slate-900 mb-4">Pengiriman Tepat Waktu</h4>
                    <p class="text-slate-500 leading-relaxed text-sm">
                        Melayani pengiriman rutin ke seluruh area operasional dengan armada mandiri. Kami memastikan
                        stok di gudang Anda selalu aman bahkan di hari libur sekalipun.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-50">
        <div class="container mx-auto px-4 md:px-6 text-center">
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-slate-900 mb-2">Produk Beras Pilihan</h2>
            <p class="text-slate-500 mb-12">Berbagai Produk Pilihan dengan Kualitas Maksimal.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                @php
                $produk_beras = [
                ['nama' => 'Beras Pandan Wangi', 'img' =>
                'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=400'],
                ['nama' => 'Beras Ramos Super', 'img' =>
                'https://images.unsplash.com/photo-1536304993881-ff6e9eefa2a6?w=400'],
                ['nama' => 'Beras Merah Organik', 'img' =>
                'https://images.unsplash.com/photo-1590004953392-5aba2e785943?w=400'],
                ['nama' => 'Beras Ketan Putih', 'img' =>
                'https://images.unsplash.com/photo-1536304993881-ff6e9eefa2a6?w=400'],
                ];
                @endphp

                @foreach($produk_beras as $item)
                <div class="bg-white rounded-xl overflow-hidden shadow-md border border-slate-100 group">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ $item['img'] }}" alt="{{ $item['nama'] }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    </div>

                    <div class="p-6 text-left">
                        <h4 class="font-bold text-slate-800 mb-2">{{ $item['nama'] }}</h4>
                        <div class="flex text-orange-400 text-xs mb-4">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <a href="#"
                            class="block w-full py-2 bg-green-600 text-white text-center text-sm font-bold rounded-lg hover:bg-red-700 transition-colors">
                            Lihat Selengkapnya
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <a href="{{ route('produk.index') }}"
                class="inline-flex items-center gap-3 px-8 py-3 border-2 border-slate-900 text-slate-900 font-bold rounded-full hover:bg-slate-900 hover:text-white transition-all duration-300 group">
                Lihat Katalog Lengkap
                <div
                    class="flex items-center justify-center w-6 h-6 bg-green-600 text-white rounded-full scale-0 group-hover:scale-100 transition-transform duration-300">
                    <i class="fas fa-arrow-right text-[10px]"></i>
                </div>
            </a>
        </div>
    </section>

    <section id="testimoni" class="py-24 bg-white overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-slate-900">Kata Mereka Tentang Kami</h2>
            </div>

            <div class="swiper testimonial-swiper !pb-12">
                <div class="swiper-wrapper">

                    @php
                    $testimonials = [
                    ['nama' => 'Ibu Rina', 'kota' => 'Bandung', 'status' => 'Pelanggan Sejak 2023', 'pesan' => 'Kualitas
                    berasnya benar-benar konsisten dan bersih. Bulirnya utuh dan sangat harum saat dimasak. Jauh lebih
                    baik dari yang biasa saya beli.'],
                    ['nama' => 'Bpk. Arya', 'kota' => 'Jakarta', 'status' => 'Pemilik Restoran Sehat', 'pesan' =>
                    'Pengiriman selalu tepat waktu. Saya sangat terbantu dengan sistem manajemen stok mereka yang
                    profesional. Sangat direkomendasikan untuk bisnis kuliner!'],
                    ['nama' => 'Ujang', 'kota' => 'Jakarta', 'status' => 'Pedagang Pasar', 'pesan' => 'Kualitas beras
                    bagus, stabilitas harga dan pasokan terjaga. Sangat membantu menjaga margin keuntungan toko saya di
                    pasar induk.'],
                    ['nama' => 'Ibu Sari', 'kota' => 'Semarang', 'status' => 'Rumah Makan Padang', 'pesan' => 'Berasnya
                    pulen dan tidak cepat basi. Pelayanan adminnya juga sangat responsif saat ada kendala pengiriman.'],
                    ];
                    @endphp

                    @foreach($testimonials as $item)
                    <div class="swiper-slide h-auto">
                        <div
                            class="bg-white p-8 rounded-2xl border-l-[6px] border-green-600 shadow-lg h-full flex flex-col justify-between">
                            <div>
                                <p class="text-slate-600 italic leading-relaxed mb-6">
                                    "{{ $item['pesan'] }}"
                                </p>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">— {{ $item['nama'] }}, {{ $item['kota'] }}</h4>
                                <p class="text-xs text-slate-500 uppercase tracking-wider mt-1">{{ $item['status'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <section id="galeri" class="py-24 bg-slate-50">
        <div class="container mx-auto px-4 md:px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-slate-900 mb-4">Galeri Foto Kami</h2>
                <div class="w-24 h-1 bg-green-600 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @php
                $galleries = [
                ['img' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=800', 'desc' => 'Stok Beras
                Melimpah'],
                ['img' => 'https://images.unsplash.com/photo-1536304993881-ff6e9eefa2a6?w=800', 'desc' => 'Kualitas
                Butiran Pilihan'],
                ['img' => 'https://images.unsplash.com/photo-1590004953392-5aba2e785943?w=800', 'desc' => 'Proses
                Pengemasan Higienis'],
                ];
                @endphp

                @foreach($galleries as $item)
                <div class="relative group overflow-hidden rounded-2xl shadow-lg aspect-[4/3]">
                    <img src="{{ $item['img'] }}" alt="{{ $item['desc'] }}"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                        <p class="text-white font-bold text-lg">{{ $item['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-12 text-center">
                <a href="#"
                    class="inline-flex items-center gap-2 text-green-600 font-bold hover:text-green-700 transition-colors">
                    Lihat Aktivitas Gudang Lainnya <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <section id="layanan" class="py-24 bg-slate-50">
        <div class="container mx-auto px-4 md:px-6">

            <div class="max-w-3xl mx-auto text-center mb-16" data-aos="fade-up">
                <h2 class="text-base font-bold text-green-600 uppercase tracking-[0.2em] mb-4">Layanan Utama</h2>
                <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 leading-tight">
                    Solusi Lengkap Kebutuhan Beras & <span class="text-green-600">Penyimpanan Anda</span>
                </h3>
                <p class="mt-4 text-lg text-slate-600">
                    Kami menyediakan ekosistem dari hulu ke hilir, mulai dari penyediaan stok beras hingga manajemen
                    gudang yang profesional.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group"
                    data-aos="fade-up" data-aos-delay="100">
                    <div
                        class="w-14 h-14 bg-green-600 rounded-2xl flex items-center justify-center text-white mb-6 group-hover:rotate-6 transition-transform">
                        <i class="fas fa-seedling text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3 text-balance">Supplier Beras (Grosir & Retail)</h4>
                    <p class="text-slate-500 text-sm leading-relaxed mb-6">
                        Menyediakan beras premium untuk berbagai skala kebutuhan dengan harga kompetitif dan kualitas
                        yang selalu konsisten.
                    </p>
                    <a href="#kontak"
                        class="text-green-600 font-bold text-sm inline-flex items-center group-hover:gap-2 transition-all">
                        Pesan Sekarang <i class="fas fa-chevron-right ml-1 text-xs"></i>
                    </a>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group"
                    data-aos="fade-up" data-aos-delay="200">
                    <div
                        class="w-14 h-14 bg-green-600 rounded-2xl flex items-center justify-center text-white mb-6 group-hover:rotate-6 transition-transform">
                        <i class="fas fa-utensils text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3 text-balance">Distribusi Restoran & UMKM</h4>
                    <p class="text-slate-500 text-sm leading-relaxed mb-6">
                        Layanan pengiriman rutin yang tepat waktu untuk memastikan operasional dapur bisnis kuliner Anda
                        tidak pernah terhenti.
                    </p>
                    <a href="#kontak"
                        class="text-green-600 font-bold text-sm inline-flex items-center group-hover:gap-2 transition-all">
                        Jadwalkan Rutin <i class="fas fa-chevron-right ml-1 text-xs"></i>
                    </a>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group border-t-4 border-t-green-600"
                    data-aos="fade-up" data-aos-delay="300">
                    <div
                        class="w-14 h-14 bg-green-600 rounded-2xl flex items-center justify-center text-white mb-6 group-hover:rotate-6 transition-transform">
                        <i class="fas fa-warehouse text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3 text-balance">Sewa Gudang Penyimpanan</h4>
                    <p class="text-slate-500 text-sm leading-relaxed mb-6">
                        Gudang bersih, aman, dan terkontrol untuk menjaga beras dari kutu serta kelembaban berlebih
                        secara profesional.
                    </p>
                    <a href="#kontak"
                        class="text-green-600 font-bold text-sm inline-flex items-center group-hover:gap-2 transition-all">
                        Cek Ketersediaan <i class="fas fa-chevron-right ml-1 text-xs"></i>
                    </a>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group"
                    data-aos="fade-up" data-aos-delay="400">
                    <div
                        class="w-14 h-14 bg-green-600 rounded-2xl flex items-center justify-center text-white mb-6 group-hover:rotate-6 transition-transform">
                        <i class="fas fa-truck-ramp-box text-2xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-900 mb-3 text-balance">Sistem Logistik Efisien</h4>
                    <p class="text-slate-500 text-sm leading-relaxed mb-6">
                        Manajemen distribusi yang rapi memastikan pelacakan pengiriman cepat dan tepat sampai ke depan
                        pintu gudang Anda.
                    </p>
                    <a href="#kontak"
                        class="text-green-600 font-bold text-sm inline-flex items-center group-hover:gap-2 transition-all">
                        Info Pengiriman <i class="fas fa-chevron-right ml-1 text-xs"></i>
                    </a>
                </div>

            </div>

            <div class="mt-16 p-8 rounded-3xl bg-green-700 text-white flex flex-col md:flex-row items-center justify-between gap-6"
                data-aos="zoom-in">
                <div class="text-center md:text-left">
                    <h5 class="text-xl font-bold">Butuh penawaran harga khusus untuk pengadaan besar?</h5>
                    <p class="opacity-80">Kami siap memberikan diskon volume untuk kontrak jangka panjang.</p>
                </div>
                <a href="https://wa.me/628123456789"
                    class="px-8 py-3 bg-white text-green-700 font-bold rounded-xl hover:bg-yellow-400 hover:text-slate-900 transition-colors whitespace-nowrap">
                    Dapatkan Penawaran
                </a>
            </div>

        </div>
    </section>
</x-layout.app>