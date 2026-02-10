{{-- resources/views/components/landing/contact-form.blade.php --}}

<section class="w-full bg-[#FAFAFA] py-16 md:py-24 px-4 md:px-8 relative flex justify-center items-center">
    
    {{-- Background Elements --}}
    <div class="absolute top-0 left-0 w-full h-1/2 bg-p500 z-0"></div> {{-- Top Dark Block --}}
    <div class="absolute bottom-0 right-0 w-64 h-64 bg-[#A65E2E]/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-6xl relative z-10">
        
        {{-- UNIFIED CARD CONTAINER --}}
        <div class="bg-white rounded-[2rem] md:rounded-[3rem] shadow-2xl shadow-black/10 overflow-hidden flex flex-col lg:flex-row min-h-[600px]">
            
            {{-- PANEL 1: INFO & MAP (SIDEBAR VISUAL) --}}
            {{-- Layout: 40% Width --}}
            <div class="relative w-full lg:w-2/5 bg-[#111] text-white p-8 md:p-12 flex flex-col justify-between overflow-hidden group">
                
                {{-- Background Map (Grayscale & Dimmed) --}}
                <div class="absolute inset-0 z-0 opacity-40 group-hover:opacity-50 transition-opacity duration-700">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.7478566811824!2d106.8774818!3d-6.164512299999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f51060961c7d%3A0xca4d17c9802f752e!2sITC%20Cempaka%20Mas!5e0!3m2!1sen!2sid!4v1769136624360!5m2!1sen!2sid" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        class="grayscale invert contrast-125"
                    ></iframe>
                </div>
                
                {{-- Gradient Overlay (Supaya teks terbaca) --}}
                <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/30 to-[#A65E2E]/90 z-10"></div>

                {{-- Content Layer --}}
                <div class="relative z-20 h-full flex flex-col justify-between gap-10">
                    <div>
                        <span class="inline-block px-3 py-1 bg-white/10 backdrop-blur-md border border-white/20 rounded-lg text-xs font-bold uppercase tracking-widest mb-6">
                            Hubungi Saya
                        </span>
                        <h2 class="text-3xl md:text-4xl font-bold leading-tight">
                            Informasi <br> <span class="text-[#FFDbb5]">Kontak</span>
                        </h2>
                        <p class="text-white/60 text-sm mt-4 leading-relaxed">
                            Punya pertanyaan strategis atau peluang kolaborasi? Temukan saluran komunikasi langsung di sini.
                        </p>
                    </div>

                    <div class="space-y-6">
                        {{-- Item Kontak 1 --}}
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center flex-shrink-0 border border-white/10">
                                <svg class="w-5 h-5 text-[#FFDbb5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-white/50 uppercase tracking-wider mb-1">Telepon</p>
                                <p class="text-lg font-medium">021 4280 2953</p>
                            </div>
                        </div>

                        {{-- Item Kontak 2 --}}
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center flex-shrink-0 border border-white/10">
                                <svg class="w-5 h-5 text-[#FFDbb5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-white/50 uppercase tracking-wider mb-1">Email</p>
                                <a href="mailto:contact@adimahfudz.id" class="text-lg font-medium hover:text-[#FFDbb5] transition-colors break-all">contact@adimahfudz.id</a>
                            </div>
                        </div>

                        {{-- Item Kontak 3 --}}
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center flex-shrink-0 border border-white/10">
                                <svg class="w-5 h-5 text-[#FFDbb5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-white/50 uppercase tracking-wider mb-1">Kantor</p>
                                <p class="text-sm font-medium leading-relaxed text-white/90">
                                    ITC Cempaka Mas Office Tower<br>Lt. 7 No. 6 - Jakarta Pusat
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PANEL 2: FORM (MAIN CANVAS) --}}
            {{-- Layout: 60% Width --}}
            <div class="w-full lg:w-3/5 bg-white p-8 md:p-16 flex flex-col justify-center">
                
                <div class="mb-8">
                    <h3 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Kirim Pesan</h3>
                    <p class="text-gray-500 text-sm md:text-base">Lengkapi form di bawah untuk memulai percakapan.</p>
                </div>

                <form action="#" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Input Style: Clean Underline / Minimalist --}}
                        <div class="group">
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Nama Lengkap</label>
                            <input type="text" name="name" 
                                class="w-full px-0 py-3 border-b-2 border-gray-200 focus:border-[#A65E2E] focus:ring-0 bg-transparent text-gray-900 font-medium transition-colors placeholder-transparent focus:placeholder-gray-300" 
                                placeholder="Nama Anda">
                        </div>

                        <div class="group">
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Telepon</label>
                            <input type="tel" name="phone" 
                                class="w-full px-0 py-3 border-b-2 border-gray-200 focus:border-[#A65E2E] focus:ring-0 bg-transparent text-gray-900 font-medium transition-colors placeholder-transparent focus:placeholder-gray-300" 
                                placeholder="0812...">
                        </div>
                    </div>

                    <div class="group">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Email</label>
                        <input type="email" name="email" 
                            class="w-full px-0 py-3 border-b-2 border-gray-200 focus:border-[#A65E2E] focus:ring-0 bg-transparent text-gray-900 font-medium transition-colors placeholder-transparent focus:placeholder-gray-300" 
                            placeholder="email@anda.com">
                    </div>

                    <div class="group">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Pesan</label>
                        <textarea name="message" rows="3" 
                            class="w-full px-4 py-4 bg-gray-50 rounded-xl border border-transparent focus:bg-white focus:border-[#A65E2E] focus:ring-0 text-gray-900 font-medium transition-all resize-none" 
                            placeholder="Tuliskan pesan Anda..."></textarea>
                    </div>

                    <div class="flex items-center justify-between pt-4">
                        <p class="hidden md:block text-xs text-gray-400 max-w-[200px]">
                            Data Anda aman dan tidak akan dipublikasikan.
                        </p>
                        <button type="submit" class="w-full md:w-auto px-8 py-4 bg-[#111] hover:bg-[#A65E2E] text-white font-bold rounded-xl shadow-xl transition-all duration-300 flex items-center justify-center gap-3">
                            <span>Kirim Sekarang</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </form>

            </div>

        </div>
    </div>
</section>