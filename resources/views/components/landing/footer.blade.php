{{-- resources/views/components/landing/footer.blade.php --}}
<footer class="w-full bg-[#F9F9F9] pt-20 pb-10 px-6 md:px-20 font-sans border-t border-gray-200">
    <div class="max-w-7xl mx-auto">
        
        {{-- TOP SECTION: 3 Columns Layout --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 md:gap-8 pb-20">
            
            {{-- Column 1: Profile & Slogan --}}
            <div class="flex flex-col gap-6">
                <h3 class="font-druk text-lg text-p500 uppercase tracking-wider">Adi Mahfudz</h3>
                <div class="space-y-4">
                    <p class="text-gray-500 text-sm leading-relaxed max-w-xs">
                        Wakil Ketua Umum KADIN Indonesia & Komisioner BNSP. Berdedikasi untuk revitalisasi vokasi nasional.
                    </p>
                    <p class="text-gray-400 text-[10px] uppercase tracking-[0.2em] font-bold">
                        "Think Positive and Good Things Will Happen"
                    </p>
                </div>
                <div class="flex flex-col gap-2 pt-4">
                    <span class="text-[10px] uppercase tracking-widest text-gray-400">Hubungi Langsung</span>
                    <a href="mailto:admin@adimahfudz.com" class="text-p500 font-bold hover:text-p300 transition-colors">admin@adimahfudz.com</a>
                </div>
            </div>

            {{-- Column 2: Quick Links (Services Style) --}}
            <div class="flex flex-col gap-6">
                <h3 class="font-druk text-lg text-p500 uppercase tracking-wider">Akses Cepat</h3>
                <ul class="flex flex-col gap-4">
                    <li><a href="/tentang" class="text-gray-500 text-sm hover:text-p300 transition-all flex items-center gap-2">
                        <span class="w-1 h-[1px] bg-gray-300"></span> Profil Profesional
                    </a></li>
                    <li><a href="/berita" class="text-gray-500 text-sm hover:text-p300 transition-all flex items-center gap-2">
                        <span class="w-1 h-[1px] bg-gray-300"></span> Aktivitas Vokasi
                    </a></li>
                    <li><a href="/galeri" class="text-gray-500 text-sm hover:text-p300 transition-all flex items-center gap-2">
                        <span class="w-1 h-[1px] bg-gray-300"></span> Galeri Kegiatan
                    </a></li>
                    <li><a href="/kontak" class="text-gray-500 text-sm hover:text-p300 transition-all flex items-center gap-2">
                        <span class="w-1 h-[1px] bg-gray-300"></span> Kolaborasi Strategis
                    </a></li>
                </ul>
            </div>

            {{-- Column 3: Organizations (Research Style) --}}
            <div class="flex flex-col gap-6">
                <h3 class="font-druk text-lg text-p500 uppercase tracking-wider">Organisasi</h3>
                <ul class="flex flex-col gap-4">
                    <li class="text-gray-500 text-sm">KADIN Indonesia (Vokasi & Sertifikasi)</li>
                    <li class="text-gray-500 text-sm">BNSP (Badan Nasional Sertifikasi Profesi)</li>
                    <li class="text-gray-500 text-sm">PT Esa Gada Pratama</li>
                    <li class="text-gray-500 text-sm">Anchorage Group Indonesia</li>
                </ul>
            </div>
        </div>

        {{-- BOTTOM SECTION: Credits & Socials --}}
        <div class="pt-10 border-t border-gray-200 flex flex-col md:flex-row justify-between items-center gap-8">
            
            {{-- Copyright --}}
            <div class="flex flex-col gap-1 text-center md:text-left">
                <p class="text-gray-400 text-[10px] uppercase tracking-widest">
                    © All Rights Reserved. 2026 Adi Mahfudz Wuhadji.
                </p>
                <div class="flex gap-4 justify-center md:justify-start">
                    <a href="#" class="text-[10px] text-gray-300 hover:text-p300 uppercase">Terms</a>
                    <a href="#" class="text-[10px] text-gray-300 hover:text-p300 uppercase">Privacy</a>
                </div>
            </div>

            {{-- Social Media --}}
            <div class="flex gap-8">
                <a href="#" class="text-xs font-bold uppercase tracking-widest text-gray-500 hover:text-p300 transition-colors">LinkedIn</a>
                <a href="#" class="text-xs font-bold uppercase tracking-widest text-gray-500 hover:text-p300 transition-colors">Instagram</a>
                <a href="#" class="text-xs font-bold uppercase tracking-widest text-gray-500 hover:text-p300 transition-colors">YouTube</a>
            </div>

            {{-- Back to Top (Minimalist Arrow) --}}
            <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
                    class="group flex items-center gap-3 focus:outline-none">
                <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400 group-hover:text-p500 transition-colors">Back to top</span>
                <div class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center group-hover:bg-p500 group-hover:text-white transition-all duration-300">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                </div>
            </button>
        </div>
    </div>
</footer>