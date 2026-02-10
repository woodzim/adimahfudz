{{-- resources/views/components/landing/faq.blade.php --}}
<section class="w-full py-20 md:py-32 px-6 md:px-20 bg-[#F9F9F9] font-sans overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            
            {{-- KIRI: JUDUL & CTA --}}
            <div class="lg:col-span-4 flex flex-col items-start">
                <span class="text-xs md:text-sm font-bold tracking-[0.3em] uppercase text-p300 block mb-4">Common Inquiries</span>
                <h2 class="font-druk text-4xl md:text-6xl text-p500 uppercase leading-none mb-8">
                    FAQ & <br> Insights
                </h2>
                <p class="text-gray-500 text-sm leading-relaxed mb-10 max-w-xs">
                    Menjawab pertanyaan strategis seputar transformasi vokasi, sertifikasi kompetensi, dan masa depan SDM Indonesia
                </p>
                
                {{-- Kontak CTA Minimalis --}}
                <div class="group flex items-center gap-4 cursor-pointer">
                    <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center shadow-sm border border-gray-100 group-hover:bg-p500 group-hover:text-white transition-all duration-300">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase tracking-widest text-gray-400">Punya Pertanyaan Lain?</span>
                        <span class="block text-sm font-bold text-p500 group-hover:text-p300 transition-colors">Hubungi Tim Strategis</span>
                    </div>
                </div>
            </div>

            {{-- KANAN: ACCORDION LIST --}}
            <div class="lg:col-span-8" x-data="{ active: 1 }">
                <div class="flex flex-col gap-4">

                    {{-- ITEM 1 --}}
                    <div class="group border-b border-gray-200 transition-all duration-300" :class="active === 1 ? 'pb-8' : 'pb-4'">
                        <button @click="active = active === 1 ? null : 1" class="w-full flex justify-between items-center text-left py-4 focus:outline-none">
                            <h3 class="font-druk text-lg md:text-xl uppercase tracking-tight transition-colors" :class="active === 1 ? 'text-p300' : 'text-p500 group-hover:text-p300'">
                                Apa itu Revitalisasi Vokasi Nasional?
                            </h3>
                            <span class="transition-transform duration-300 text-p300" :class="active === 1 ? 'rotate-45' : 'rotate-0'">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </span>
                        </button>
                        <div x-show="active === 1" x-collapse x-cloak>
                            <p class="text-gray-500 text-sm md:text-base leading-relaxed max-w-2xl">
                                Sesuai amanat Perpres No. 68 Tahun 2022, revitalisasi vokasi adalah upaya transformatif untuk menyelaraskan pendidikan dengan kebutuhan nyata industri (demand-driven), memastikan lulusan memiliki kompetensi yang relevan secara ekonomi
                            </p>
                        </div>
                    </div>

                    {{-- ITEM 2 --}}
                    <div class="group border-b border-gray-200 transition-all duration-300" :class="active === 2 ? 'pb-8' : 'pb-4'">
                        <button @click="active = active === 2 ? null : 2" class="w-full flex justify-between items-center text-left py-4 focus:outline-none">
                            <h3 class="font-druk text-lg md:text-xl uppercase tracking-tight transition-colors" :class="active === 2 ? 'text-p300' : 'text-p500 group-hover:text-p300'">
                                Mengapa Sertifikasi BNSP itu Penting?
                            </h3>
                            <span class="transition-transform duration-300 text-p300" :class="active === 2 ? 'rotate-45' : 'rotate-0'">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </span>
                        </button>
                        <div x-show="active === 2" x-collapse x-cloak>
                            <p class="text-gray-500 text-sm md:text-base leading-relaxed max-w-2xl">
                                Sertifikat kompetensi BNSP adalah "mata uang" tenaga kerja di pasar global. Ini merupakan pengakuan resmi industri terhadap keahlian seseorang, yang meningkatkan daya saing dan nilai remunerasi baik di tingkat nasional maupun internasional
                            </p>
                        </div>
                    </div>

                    {{-- ITEM 3 --}}
                    <div class="group border-b border-gray-200 transition-all duration-300" :class="active === 3 ? 'pb-8' : 'pb-4'">
                        <button @click="active = active === 3 ? null : 3" class="w-full flex justify-between items-center text-left py-4 focus:outline-none">
                            <h3 class="font-druk text-lg md:text-xl uppercase tracking-tight transition-colors" :class="active === 3 ? 'text-p300' : 'text-p500 group-hover:text-p300'">
                                Bagaimana Sinergi KADIN dan Lembaga Pendidikan?
                            </h3>
                            <span class="transition-transform duration-300 text-p300" :class="active === 3 ? 'rotate-45' : 'rotate-0'">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </span>
                        </button>
                        <div x-show="active === 3" x-collapse x-cloak>
                            <p class="text-gray-500 text-sm md:text-base leading-relaxed max-w-2xl">
                                Melalui peran Wakil Ketua Umum KADIN, kami mendorong pengembangan kurikulum berbasis industri dan sistem pemagangan terstruktur untuk memastikan institusi pendidikan mencetak SDM yang siap pakai dan tangguh menghadapi disrupsi teknologi
                            </p>
                        </div>
                    </div>

                    {{-- ITEM 4 --}}
                    <div class="group border-b border-gray-200 transition-all duration-300" :class="active === 4 ? 'pb-8' : 'pb-4'">
                        <button @click="active = active === 4 ? null : 4" class="w-full flex justify-between items-center text-left py-4 focus:outline-none">
                            <h3 class="font-druk text-lg md:text-xl uppercase tracking-tight transition-colors" :class="active === 4 ? 'text-p300' : 'text-p500 group-hover:text-p300'">
                                Apa Tantangan Terbesar Ketenagakerjaan Saat Ini?
                            </h3>
                            <span class="transition-transform duration-300 text-p300" :class="active === 4 ? 'rotate-45' : 'rotate-0'">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </span>
                        </button>
                        <div x-show="active === 4" x-collapse x-cloak>
                            <p class="text-gray-500 text-sm md:text-base leading-relaxed max-w-2xl">
                                Ketidaksesuaian (*mismatch*) antara kualifikasi lulusan dengan kebutuhan industri. Fokus utama kami adalah membangun ekosistem yang inklusif di mana karakter tangguh dan kompetensi nyata menjadi kunci utama keberhasilan karir
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>