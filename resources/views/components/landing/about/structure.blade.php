{{-- resources\views\components\landing\organization.blade.php --}}

<section class="w-full bg-white py-16 md:py-24 overflow-hidden" 
         x-data="organizationComponent()">
    
    <div class="w-full px-4 md:px-10 lg:px-[60px]">
        <div class="max-w-[1440px] mx-auto">

            {{-- HEADER SECTION --}}
            <div class="flex flex-col items-center text-center mb-10 md:mb-12">
                <span class="inline-block px-5 py-2 rounded-full bg-s300 text-white text-[10px] md:text-xs font-bold uppercase tracking-widest mb-4 md:mb-6 shadow-md shadow-s300/30">
                    STRUKTUR ORGANISASI DEPALINDO
                </span>
                
                <h2 class="text-2xl md:text-4xl lg:text-5xl font-regular text-gray-900 leading-tight tracking-tight px-2">
                    Mengenal Jajaran Pengurus Yang <br class="hidden md:block">
                    Berdedikasi Tinggi Di <span class="font-medium text-p500 uppercase">DEPALINDO</span>
                </h2>
                <p class="mt-3 md:mt-4 text-gray-500 text-xs md:text-base font-medium">Periode 2025 - 2029</p>
            </div>

            {{-- SLIDER AREA --}}
            <div class="relative group">
                
                {{-- Navigation Buttons (Hidden on Mobile) --}}
                <button 
                    @click="prev()" 
                    class="hidden md:flex absolute left-0 top-1/2 -translate-y-1/2 z-20 w-12 h-12 bg-white text-p500 rounded-full shadow-xl items-center justify-center hover:bg-p500 hover:text-white transition-all duration-300 opacity-0 group-hover:opacity-100 -ml-4 md:-ml-6 focus:opacity-100"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>

                <button 
                    @click="next()" 
                    class="hidden md:flex absolute right-0 top-1/2 -translate-y-1/2 z-20 w-12 h-12 bg-white text-p500 rounded-full shadow-xl items-center justify-center hover:bg-p500 hover:text-white transition-all duration-300 opacity-0 group-hover:opacity-100 -mr-4 md:-mr-6 focus:opacity-100"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>

                {{-- Slider Container --}}
                <div class="overflow-hidden py-10 -my-10 px-2 md:px-4"> 
                    <div 
                        class="flex gap-4 md:gap-8 transition-transform duration-700 ease-out will-change-transform"
                        :style="`transform: translateX(-${currentOffset}px)`"
                        @touchstart="touchStart"
                        @touchmove="touchMove"
                        @touchend="touchEnd"
                    >
                        @php
                            // Data Mentah dari SK Tim Formatur
                            $rawTeams = [
                                [
                                    'name' => 'Danang Girindrawardhana',
                                    'role' => 'Ketua Dewan Pengawas',
                                    'filename' => 'danang-girindrawardhana.jpg',
                                    'bio' => 'Ketua merangkap Anggota Dewan Pengawas DEPALINDO Periode 2025-2029.'
                                ],
                                [
                                    'name' => 'H. Syamsuddin Said',
                                    'role' => 'Anggota Dewan Pengawas',
                                    'filename' => 'syamsuddin-said.jpg',
                                    'bio' => 'Anggota Dewan Pengawas DEPALINDO Periode 2025-2029.'
                                ],
                                [
                                    'name' => 'Arifin Tasrin',
                                    'role' => 'Anggota Dewan Pengawas',
                                    'filename' => 'arifin-tasrin.jpg',
                                    'bio' => 'Anggota Dewan Pengawas DEPALINDO Periode 2025-2029.'
                                ],
                                [
                                    'name' => 'Benny Soetrisno',
                                    'role' => 'Ketua Dewan Penasehat',
                                    'filename' => 'benny-soetrisno.jpg',
                                    'bio' => 'Ketua merangkap Anggota Dewan Penasehat DEPALINDO Periode 2025-2029.'
                                ],
                                [
                                    'name' => 'H. Isya Anwar',
                                    'role' => 'Anggota Dewan Penasehat',
                                    'filename' => 'isya-anwar.jpg',
                                    'bio' => 'Anggota Dewan Penasehat DEPALINDO Periode 2025-2029.'
                                ],
                                [
                                    'name' => 'Isdarmawan Asrikan',
                                    'role' => 'Anggota Dewan Penasehat',
                                    'filename' => 'isdarmawan-asrikan.jpg',
                                    'bio' => 'Anggota Dewan Penasehat DEPALINDO Periode 2025-2029.'
                                ],
                                [
                                    'name' => 'Toto Dirgantoro',
                                    'role' => 'Ketua Umum',
                                    'filename' => 'toto-dirgantoro.jpg',
                                    'bio' => 'Ketua Umum Dewan Pengurus Nasional DEPALINDO Periode 2025-2029.'
                                ],
                                [
                                    'name' => 'Wildan M. Anwar',
                                    'role' => 'WKU Hubungan Kerjasama Int.',
                                    'filename' => 'wildan-anwar.jpg',
                                    'bio' => 'Wakil Ketua Umum Bidang Hubungan Kerjasama International.'
                                ],
                                [
                                    'name' => 'Hendrik H. Sitompul',
                                    'role' => 'WKU Hubungan Antar Lembaga',
                                    'filename' => 'hendrik-sitompul.jpg',
                                    'bio' => 'Wakil Ketua Umum Hubungan Antar Lembaga, Asosiasi dan Daerah.'
                                ],
                                [
                                    'name' => 'Moh. Hamzah Usman',
                                    'role' => 'WKU Kepelabuhanan & Logistik',
                                    'filename' => 'moh-hamzah.jpg',
                                    'bio' => 'Wakil Ketua Umum Bidang Kepelabuhanan, Kepabeanan, Karantina, Logistik, Perdagangan dan Distribusi.'
                                ],
                                [
                                    'name' => 'DRS. H. Muschin Ridjan',
                                    'role' => 'WKU Industri & UKM',
                                    'filename' => 'muschin-ridjan.jpg',
                                    'bio' => 'Wakil Ketua Umum Bidang Industri, Kerajinan, Furniture dan UKM.'
                                ],
                                [
                                    'name' => 'Marthin',
                                    'role' => 'Sekretaris Jenderal',
                                    'filename' => 'marthin.jpg',
                                    'bio' => 'Sekretaris Jenderal DEPALINDO.'
                                ],
                                [
                                    'name' => 'Mikhael Ardianto',
                                    'role' => 'Wakil Sekretaris Jenderal',
                                    'filename' => 'mikhael-ardianto.jpg',
                                    'bio' => 'Wakil Sekretaris Jenderal DEPALINDO.'
                                ],
                                [
                                    'name' => 'Jeremia Dewanto',
                                    'role' => 'Bendahara Umum',
                                    'filename' => 'jeremia-dewanto.jpg',
                                    'bio' => 'Bendahara Umum DEPALINDO.'
                                ],
                                [
                                    'name' => 'Lies Rimayati',
                                    'role' => 'Wakil Bendahara Umum',
                                    'filename' => 'lies-rimayati.jpg',
                                    'bio' => 'Wakil Bendahara Umum DEPALINDO.'
                                ],
                                [
                                    'name' => 'Redma Gita Wirawasta',
                                    'role' => 'Kabid. Angkutan Kepelabuhanan',
                                    'filename' => 'redma-gita.jpg',
                                    'bio' => 'Ketua Bidang Angkutan Kepelabuhanan, Kepabeanan dan Karantina.'
                                ],
                                [
                                    'name' => 'H. Achmad Ridwan',
                                    'role' => 'Kabid. Logistik & Maritim',
                                    'filename' => 'achmad-ridwan.jpg',
                                    'bio' => 'Ketua Bidang Logistik, Supply Chain, Angkutan Laut dan Kemaritiman.'
                                ],
                                [
                                    'name' => 'Fajar Bayu Ajie Soetrisno',
                                    'role' => 'Kabid. Perdagangan LN',
                                    'filename' => 'fajar-bayu.jpg',
                                    'bio' => 'Ketua Bidang Perdagangan Luar Negeri.'
                                ],
                                [
                                    'name' => 'Samuel M. Siahaan',
                                    'role' => 'Kabid. Hukum & Advokasi',
                                    'filename' => 'samuel-siahaan.jpg',
                                    'bio' => 'Ketua Bidang Hukum, Advokasi dan Perjanjian.'
                                ],
                                [
                                    'name' => 'Robin Susanto',
                                    'role' => 'Kabid. Angkutan Darat & Udara',
                                    'filename' => 'robin-susanto.jpg',
                                    'bio' => 'Ketua Bidang Angkutan Darat, Kereta Api, Udara & Pergudangan.'
                                ],
                                [
                                    'name' => 'Irwandy MA Rajabasa',
                                    'role' => 'Kabid. Hubungan Antar Lembaga',
                                    'filename' => 'irwandy-rajabasa.jpg',
                                    'bio' => 'Ketua Bidang Hubungan Antar Lembaga, Asosiasi & Daerah.'
                                ],
                                [
                                    'name' => 'Ir. H. Hatman',
                                    'role' => 'Kabid. Komoditi & UKM',
                                    'filename' => 'hatman.jpg',
                                    'bio' => 'Ketua Bidang Komoditi dan UKM.'
                                ],
                                [
                                    'name' => 'Arie Indarwanto',
                                    'role' => 'Ketua KOMDA Jawa Timur',
                                    'filename' => 'arie-indarwanto.jpg',
                                    'bio' => 'Ketua Komisariat Daerah (KOMDA) Jawa Timur.'
                                ],
                                [
                                    'name' => 'Ade Siti Muksodah',
                                    'role' => 'Ketua KOMDA Jawa Tengah',
                                    'filename' => 'ade-siti.jpg',
                                    'bio' => 'Ketua Komisariat Daerah (KOMDA) Jawa Tengah.'
                                ],
                                [
                                    'name' => 'Susilo Bing Tjai Se',
                                    'role' => 'Ketua KOMDA Sumatera Utara',
                                    'filename' => 'susilo-bing.jpg',
                                    'bio' => 'Ketua Komisariat Daerah (KOMDA) Sumatera Utara.'
                                ],
                                [
                                    'name' => 'Husrin Ahmad',
                                    'role' => 'Ketua KOMDA Sulawesi Tengah',
                                    'filename' => 'husrin-ahmad.jpg',
                                    'bio' => 'Ketua Komisariat Daerah (KOMDA) Sulawesi Tengah.'
                                ],
                                [
                                    'name' => 'Arief Rachman Pabettingi',
                                    'role' => 'Ketua KOMDA Sulselbar',
                                    'filename' => 'arief-rachman.jpg',
                                    'bio' => 'Ketua Komisariat Daerah (KOMDA) Sulawesi Selatan dan Barat.'
                                ]
                            ];

                            // Proses Foto
                            $teams = array_map(function($member) {
                                $path = 'images/pengurus/' . $member['filename'];
                                $fullPath = public_path($path);
                                
                                if (file_exists($fullPath)) {
                                    $member['img'] = asset($path);
                                } else {
                                    $member['img'] = 'https://ui-avatars.com/api/?name=' . urlencode($member['name']) . '&background=0C275C&color=fff&size=512&font-size=0.35';
                                }
                                return $member;
                            }, $rawTeams);
                        @endphp

                        @foreach($teams as $index => $member)
                            <div 
                                @click="openModal(@js($member))"
                                class="team-card relative w-[75vw] sm:w-[300px] md:w-[300px] h-[350px] md:h-[400px] flex-shrink-0 bg-s300 rounded-[2rem] overflow-hidden group/card cursor-pointer shadow-xl hover:scale-[1.02] transition-transform duration-300 select-none snap-center"
                            >
                                <img src="{{ $member['img'] }}" alt="{{ $member['name'] }}" class="w-full h-full object-cover object-top opacity-90 group-hover/card:opacity-100 transition-opacity pointer-events-none bg-gray-100">
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0C275C] via-transparent to-transparent opacity-70"></div>

                                <div class="absolute bottom-4 left-4 right-4 bg-white rounded-2xl py-4 px-4 text-center shadow-lg">
                                    <p class="text-s300 text-[10px] md:text-xs font-bold uppercase tracking-wider mb-1 line-clamp-1" title="{{ $member['role'] }}">
                                        {{ $member['role'] }}
                                    </p>
                                    <h4 class="text-gray-900 text-lg md:text-xl font-black uppercase leading-tight line-clamp-2" title="{{ $member['name'] }}">
                                        {{ $member['name'] }}
                                    </h4>
                                    <span class="text-[10px] text-gray-400 mt-2 block font-medium">Klik untuk detail</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Mobile Indicator (Dots) --}}
                <div class="flex justify-center gap-2 md:hidden mb-6">
                    <template x-for="i in Math.min(5, totalCards)" :key="i">
                        <div class="w-1.5 h-1.5 rounded-full bg-gray-300" :class="{ 'bg-p500 w-4': Math.floor(currentIndex % 5) === i-1 }"></div>
                    </template>
                </div>

            </div>

        </div>
    </div>

    {{-- MODAL OVERLAY --}}
    <div 
        x-show="isModalOpen" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
        style="display: none;"
        @click="closeModal()"
        x-cloak
    >
        <div 
            @click.stop 
            class="bg-white rounded-[1.5rem] md:rounded-[2rem] shadow-2xl w-full max-w-3xl overflow-hidden flex flex-col md:flex-row relative transform transition-all max-h-[85vh] md:max-h-none overflow-y-auto md:overflow-y-visible"
            x-show="isModalOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-10 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        >
            {{-- Close Button --}}
            <button @click="closeModal()" class="absolute top-4 right-4 z-50 p-2 bg-white/30 hover:bg-white rounded-full text-white md:text-gray-600 md:hover:bg-gray-100 transition-colors shadow-sm">
                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            {{-- Modal Image --}}
            <div class="w-full md:w-2/5 h-64 md:h-auto bg-gray-100 relative flex-shrink-0">
                <img :src="activeMember.img" :alt="activeMember.name" class="w-full h-full object-cover object-top">
                <div class="absolute inset-0 bg-gradient-to-t from-[#0C275C]/90 to-transparent md:hidden"></div>
                
                {{-- Mobile Title Overlay --}}
                <div class="absolute bottom-4 left-4 right-4 md:hidden text-white">
                    <span class="inline-block px-2 py-1 rounded bg-blue-500/80 text-white text-[10px] font-bold uppercase tracking-wider mb-1" x-text="activeMember.role"></span>
                    <h3 class="text-2xl font-black uppercase leading-tight" x-text="activeMember.name"></h3>
                </div>
            </div>

            {{-- Modal Content --}}
            <div class="w-full md:w-3/5 p-6 md:p-10 flex flex-col justify-center bg-white">
                {{-- Desktop Title --}}
                <div class="hidden md:block">
                    <span class="inline-block px-3 py-1 rounded bg-blue-50 text-p500 text-xs font-bold uppercase tracking-wider mb-4 w-fit" x-text="activeMember.role"></span>
                    <h3 class="text-3xl md:text-4xl font-black text-gray-900 mb-4 leading-tight uppercase" x-text="activeMember.name"></h3>
                    <div class="w-16 h-1.5 bg-s300 rounded-full mb-6"></div>
                </div>
                
                <p class="text-gray-600 text-sm md:text-base leading-relaxed" x-text="activeMember.bio"></p>

                <div class="mt-6 md:mt-8 pt-6 border-t border-gray-100 flex items-center gap-4">
                    <span class="text-xs md:text-sm font-bold text-gray-400">Periode Jabatan:</span>
                    <span class="text-xs md:text-sm font-bold text-gray-900">2025 - 2029</span>
                </div>
            </div>
        </div>
    </div>

</section>

@push('scripts')
<script>
    function organizationComponent() {
        return {
            // Slider Logic
            currentIndex: 0,
            cardWidth: 0,
            gap: 0,
            totalCards: {{ count($teams) }},
            visibleCards: 1,
            autoplayInterval: null,
            touchStartX: 0,
            
            // Modal Logic
            isModalOpen: false,
            activeMember: { name: '', role: '', img: '', bio: '' },

            init() {
                this.calculateDimensions();
                window.addEventListener('resize', () => this.calculateDimensions());
                this.startAutoplay();
            },

            // --- Slider Functions ---
            calculateDimensions() {
                const card = document.querySelector('.team-card');
                if (card) {
                    const style = window.getComputedStyle(card.parentElement);
                    this.gap = parseFloat(style.gap) || 32; 
                    this.cardWidth = card.offsetWidth + this.gap;
                    const containerWidth = document.querySelector('.overflow-hidden').offsetWidth;
                    this.visibleCards = Math.floor(containerWidth / this.cardWidth);
                }
            },

            get currentOffset() {
                return this.currentIndex * this.cardWidth;
            },

            next() {
                this.stopAutoplay();
                if (this.currentIndex >= this.totalCards - this.visibleCards && this.visibleCards < this.totalCards) {
                    this.currentIndex = 0;
                } else if (this.currentIndex < this.totalCards - 1) {
                    this.currentIndex++;
                } else {
                    this.currentIndex = 0;
                }
                this.startAutoplay();
            },

            prev() {
                this.stopAutoplay();
                if (this.currentIndex > 0) {
                    this.currentIndex--;
                } else {
                    this.currentIndex = Math.max(0, this.totalCards - this.visibleCards); 
                }
                this.startAutoplay();
            },

            startAutoplay() {
                if (this.autoplayInterval) clearInterval(this.autoplayInterval);
                this.autoplayInterval = setInterval(() => {
                    this.nextSlideAuto();
                }, 4000); 
            },

            nextSlideAuto() {
                if (this.currentIndex >= this.totalCards - this.visibleCards && this.visibleCards < this.totalCards) {
                    this.currentIndex = 0;
                } else {
                    this.currentIndex++;
                }
            },

            stopAutoplay() {
                if (this.autoplayInterval) clearInterval(this.autoplayInterval);
            },

            touchStart(e) {
                this.stopAutoplay();
                this.touchStartX = e.changedTouches[0].screenX;
            },
            touchEnd(e) {
                const touchEndX = e.changedTouches[0].screenX;
                if (this.touchStartX - touchEndX > 50) this.next(); 
                if (touchEndX - this.touchStartX > 50) this.prev(); 
                this.startAutoplay();
            },

            // --- Modal Functions ---
            openModal(member) {
                this.stopAutoplay();
                this.activeMember = member;
                this.isModalOpen = true;
                document.body.style.overflow = 'hidden'; 
            },

            closeModal() {
                this.isModalOpen = false;
                document.body.style.overflow = ''; 
                this.startAutoplay();
            }
        }
    }
</script>
@endpush