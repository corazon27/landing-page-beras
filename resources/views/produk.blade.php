<x-layout.app>
    <section id="produk" class="py-24 bg-white">
        <div class="container mx-auto px-4 md:px-6">

            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6" data-aos="fade-up">
                <div class="max-w-2xl">
                    <h2 class="text-base font-bold text-green-600 uppercase tracking-widest mb-3">Katalog Produk</h2>
                    <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 leading-tight">
                        Pilihan Beras Terbaik untuk <span class="text-green-600">Standar Bisnis Anda</span>
                    </h3>
                    <p class="mt-4 text-slate-600">
                        Semua produk kami telah melalui proses seleksi ketat dan disimpan dalam gudang dengan kontrol
                        suhu optimal untuk menjaga kualitas nutrisi dan rasa.
                    </p>
                </div>
                <div class="flex-shrink-0">
                    <a href="https://wa.me/628123456789"
                        class="inline-flex items-center gap-2 text-green-700 font-bold hover:underline">
                        Download Price List (PDF) <i class="fas fa-file-pdf"></i>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                @php
                $products = [
                [
                'name' => 'Beras Premium Long Grain',
                'desc' => 'Beras dengan bulir panjang, putih bersih, dan tekstur pulen maksimal. Cocok untuk restoran
                mewah.',
                'tags' => ['Pulen', 'Putih Alami'],
                'image' =>
                'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=600&q=80'
                ],
                [
                'name' => 'Beras Pandan Wangi',
                'desc' => 'Memiliki aroma khas pandan yang alami tanpa pewangi buatan. Bulir cenderung bulat dan sangat
                pulen.',
                'tags' => ['Aromatik', 'Best Seller'],
                'image' =>
                'https://images.unsplash.com/photo-1536304993881-ff6e9eefa2a6?auto=format&fit=crop&w=600&q=80'
                ],
                [
                'name' => 'Beras Ramos Setra',
                'desc' => 'Beras yang paling diminati untuk konsumsi harian dan warung makan karena teksturnya yang
                pas.',
                'tags' => ['Harian', 'Harga Stabil'],
                'image' =>
                'https://images.unsplash.com/photo-1590004953392-5aba2e785943?auto=format&fit=crop&w=600&q=80'
                ],
                [
                'name' => 'Beras Merah Organik',
                'desc' => 'Pilihan sehat dengan serat tinggi. Diproses secara organik untuk menjaga kemurnian
                nutrisinya.',
                'tags' => ['Diet Sehat', 'Organik'],
                'image' =>
                'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=600&q=80'
                ],
                [
                'name' => 'Beras Ketan Putih',
                'desc' => 'Kualitas super dengan daya lengket tinggi. Sangat cocok untuk industri pembuatan kue dan
                olahan tradisional.',
                'tags' => ['Industri Kue', 'Super'],
                'image' =>
                'https://images.unsplash.com/photo-1536304993881-ff6e9eefa2a6?auto=format&fit=crop&w=600&q=80'
                ],
                [
                'name' => 'Beras Menir / Broken Rice',
                'desc' => 'Patahan beras bersih yang telah disaring. Cocok untuk bahan baku industri tepung atau pakan
                berkualitas.',
                'tags' => ['Bahan Baku', 'Ekonomis'],
                'image' =>
                'https://images.unsplash.com/photo-1590004953392-5aba2e785943?auto=format&fit=crop&w=600&q=80'
                ],
                ];
                @endphp

                @foreach($products as $product)
                <div class="group bg-slate-50 rounded-3xl overflow-hidden border border-transparent hover:border-green-200 hover:bg-white hover:shadow-2xl transition-all duration-500"
                    data-aos="fade-up">
                    <div class="relative h-64 overflow-hidden">
                        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute top-4 left-4 flex gap-2">
                            @foreach($product['tags'] as $tag)
                            <span
                                class="px-3 py-1 bg-white/90 backdrop-blur text-green-700 text-[10px] font-bold uppercase rounded-full shadow-sm">
                                {{ $tag }}
                            </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="p-8">
                        <h4 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-green-600 transition-colors">
                            {{ $product['name'] }}
                        </h4>
                        <p class="text-slate-500 text-sm leading-relaxed mb-6">
                            {{ $product['desc'] }}
                        </p>

                        <div class="flex items-center justify-between pt-6 border-t border-slate-200">
                            <div class="flex flex-col">
                                <span class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Kemasan
                                    Tersedia</span>
                                <span class="text-sm font-bold text-slate-700">5kg, 10kg, 25kg, 50kg</span>
                            </div>
                            <a href="https://wa.me/628123456789?text=Halo,%20saya%20tertarik%20dengan%20{{ urlencode($product['name']) }}"
                                class="w-10 h-10 bg-green-600 text-white rounded-full flex items-center justify-center hover:bg-green-700 transition-colors shadow-lg shadow-green-200">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>

            <div class="mt-16 text-center" data-aos="fade-up">
                <p class="text-slate-500 italic">
                    * Harga dapat berubah sewaktu-waktu mengikuti kondisi pasar. Hubungi kami untuk harga kontrak
                    khusus.
                </p>
            </div>

        </div>
    </section>
</x-layout.app>