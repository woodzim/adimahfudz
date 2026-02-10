{{-- resources/views/components/landing/legality.blade.php --}}

<section class="w-full relative bg-white py-12 md:py-24 overflow-hidden">
    
    <div class="w-full px-4 md:px-10 lg:px-16">
        <div class="max-w-[1440px] mx-auto">

            {{-- HEADER SECTION (Kiri Atas) --}}
            <div class="mb-8 md:mb-16 max-w-4xl">
                <span class="inline-block px-4 py-1.5 md:px-5 md:py-2 rounded-full bg-s300 text-white text-[10px] md:text-xs font-bold uppercase tracking-widest mb-4 md:mb-6 shadow-md shadow-s300/30">
                    LEGALITAS DEPALINDO
                </span>
                
                <h2 class="text-3xl md:text-5xl lg:text-6xl font-regular text-gray-900 leading-tight tracking-tight mb-4 md:mb-6">
                    Legalitas Dan Landasan Hukum <br class="hidden md:block">
                    <span class="font-medium text-p500 uppercase">DEPALINDO</span>
                </h2>

                <p class="text-gray-500 text-xs md:text-base leading-relaxed max-w-2xl">
                    Akses publik terhadap dokumen legalitas utama organisasi sebagai wujud transparansi dan akuntabilitas kepengurusan DEPALINDO.
                </p>
            </div>

            {{-- FOLDER TAB SECTION --}}
            <div x-data="{ activeTab: 'sk_formatur' }" class="relative mt-6 md:mt-12">
                
                {{-- Tabs Buttons (Scrollable on Mobile) --}}
                <div class="flex items-end justify-start md:justify-end space-x-[-15px] md:space-x-[-30px] pr-2 md:pr-10 relative z-10 overflow-x-auto scrollbar-hide pb-2 md:pb-0">
                    
                    {{-- TAB 1: SK KEPENGURUSAN --}}
                    <button 
                        @click="activeTab = 'sk_formatur'"
                        class="relative px-6 py-3 md:px-12 md:py-4 rounded-t-xl md:rounded-t-[2rem] font-bold text-xs md:text-lg transition-all duration-300 shadow-[0_-4px_10px_rgba(0,0,0,0.05)] whitespace-nowrap flex-shrink-0"
                        :class="activeTab === 'sk_formatur' 
                            ? 'bg-s100 text-p500 z-30 translate-y-1 pb-5 md:pb-6' 
                            : 'bg-s200 text-p400/70 z-20 hover:bg-s200/90 hover:-translate-y-1'"
                    >
                        SK Kepengurusan 2025-2029
                    </button>

                    {{-- TAB 2: PROFIL & LEGALITAS --}}
                    <button 
                        @click="activeTab = 'company_profile'"
                        class="relative px-6 py-3 md:px-12 md:py-4 rounded-t-xl md:rounded-t-[2rem] font-bold text-xs md:text-lg transition-all duration-300 shadow-[0_-4px_10px_rgba(0,0,0,0.05)] whitespace-nowrap flex-shrink-0"
                        :class="activeTab === 'company_profile' 
                            ? 'bg-s100 text-p500 z-30 translate-y-1 pb-5 md:pb-6' 
                            : 'bg-s300 text-white z-10 hover:bg-s300/90 hover:-translate-y-1'"
                    >
                        Profil & Legalitas Pendirian
                    </button>

                </div>

                {{-- Content Box --}}
                <div class="relative z-20 bg-s100 rounded-[1.5rem] md:rounded-[2rem] p-6 md:p-12 min-h-[200px] shadow-lg border-t-0 border border-s100">
                    
                    {{-- CONTENT 1: SK FORMATUR --}}
                    <div x-show="activeTab === 'sk_formatur'" 
                         x-transition:enter="transition ease-out duration-500"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 md:gap-8">
                        
                        <div class="flex-1">
                            <h3 class="text-p500 font-bold text-lg md:text-xl mb-2">SK Tim Formatur Kongres XII</h3>
                            <p class="text-gray-600 text-sm md:text-lg leading-relaxed md:leading-loose text-justify md:text-left">
                                Surat Keputusan Nomor <strong class="text-gray-900">001/TF/Kongres-DEPALINDO.12.2025</strong> tertanggal 3 Desember 2025. Dokumen ini mengesahkan pembentukan Dewan Pengurus Nasional DEPALINDO untuk masa bakti <strong class="text-gray-900">2025-2029</strong>.
                            </p>
                        </div>

                        <div class="w-full md:w-auto flex-shrink-0">
                            {{-- Pastikan file ini ada di folder public/files/ --}}
                            <a href="{{ asset('files/001 TF Kongres Depalindo 12 2025  - periode 2025 2029.pdf') }}" 
                               target="_blank"
                               class="flex md:inline-flex justify-center items-center gap-2 px-6 py-3 md:px-8 md:py-3 bg-p400 hover:bg-p500 text-white text-sm md:text-base font-bold rounded-xl shadow-lg transition-all hover:-translate-y-1 w-full md:w-auto">
                                <span>Lihat Dokumen</span>
                                <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                        </div>
                    </div>

                    {{-- CONTENT 2: COMPANY PROFILE & LEGALITAS --}}
                    <div x-show="activeTab === 'company_profile'" 
                         x-transition:enter="transition ease-out duration-500"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 md:gap-8"
                         style="display: none;">
                        
                        <div class="flex-1">
                            <h3 class="text-p500 font-bold text-lg md:text-xl mb-2">Profil & Landasan Hukum</h3>
                            <p class="text-gray-600 text-sm md:text-lg leading-relaxed md:leading-loose text-justify md:text-left">
                                Dokumen Profil Resmi yang memuat sejarah pendirian dan pengakuan pemerintah melalui Surat Departemen Perdagangan <strong class="text-gray-900">No. 1728/M/DPSP/VIII/76</strong> (1976) serta peran strategis DEPALINDO dalam logistik nasional dan internasional.
                            </p>
                        </div>

                        <div class="w-full md:w-auto flex-shrink-0">
                            {{-- Pastikan file ini ada di folder public/files/ --}}
                            <a href="{{ asset('files/Company Profile Depalindo - 20 Oktober 2025.pdf') }}" 
                               target="_blank"
                               class="flex md:inline-flex justify-center items-center gap-2 px-6 py-3 md:px-8 md:py-3 bg-p400 hover:bg-p500 text-white text-sm md:text-base font-bold rounded-xl shadow-lg transition-all hover:-translate-y-1 w-full md:w-auto">
                                <span>Lihat Dokumen</span>
                                <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>