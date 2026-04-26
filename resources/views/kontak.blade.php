<x-layout.app>
    <section id="kontak" class="py-24 bg-white">
        <div class="container mx-auto px-4 md:px-6">
            <div class="flex flex-col lg:flex-row gap-16">

                <div class="lg:w-1/3">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-6">Hubungi Kami</h2>
                    <p class="text-slate-600 mb-10 leading-relaxed">
                        Punya pertanyaan mengenai stok, harga kontrak B2B, atau kerjasama kemitraan? Tim kami siap
                        membantu Anda.
                    </p>

                    <div class="space-y-8">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600 shrink-0">
                                <i class="fas fa-location-dot text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Kantor & Gudang</h4>
                                <p class="text-slate-500 text-sm">Jl. Raya Industri No. 123, Central Java, Indonesia</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600 shrink-0">
                                <i class="fab fa-whatsapp text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">WhatsApp Sales</h4>
                                <p class="text-slate-500 text-sm">+62 812-3456-7890</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600 shrink-0">
                                <i class="fas fa-envelope text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Email Resmi</h4>
                                <p class="text-slate-500 text-sm">halo@tokoberasjaya.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:w-2/3">
                    <div class="bg-slate-50 p-8 md:p-10 rounded-[2rem] border border-slate-100 shadow-sm">
                        <form action="#" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700 ml-1">Nama Lengkap</label>
                                <input type="text" placeholder="Masukkan nama Anda"
                                    class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-green-500 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700 ml-1">Nama Bisnis (Opsional)</label>
                                <input type="text" placeholder="Contoh: Resto Sedap"
                                    class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-green-500 transition-all">
                            </div>
                            <div class="space-y-2 md:col-span-2">
                                <label class="text-sm font-bold text-slate-700 ml-1">Nomor WhatsApp</label>
                                <input type="tel" placeholder="0812..."
                                    class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-green-500 transition-all">
                            </div>
                            <div class="space-y-2 md:col-span-2">
                                <label class="text-sm font-bold text-slate-700 ml-1">Pesan Anda</label>
                                <textarea rows="4" placeholder="Tuliskan kebutuhan Anda di sini..."
                                    class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-green-500 transition-all"></textarea>
                            </div>
                            <div class="md:col-span-2">
                                <button type="submit"
                                    class="w-full md:w-auto px-10 py-4 bg-green-600 text-white font-bold rounded-xl shadow-lg hover:bg-green-700 transition-all uppercase tracking-widest text-sm">
                                    Kirim Pesan Sekarang
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>
</x-layout.app>