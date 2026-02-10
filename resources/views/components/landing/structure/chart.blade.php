@php
    // =========================================================================
    // 1. HELPER FUNCTION
    // =========================================================================
    function createPerson($name, $role, $desc = null, $fotoFile = null) {
        $defaultAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=170D44&color=fff&size=512';
        $finalImage = $fotoFile ? asset('images/pengurus/' . $fotoFile) : $defaultAvatar;
        return [
            'name' => $name,
            'role' => $role,
            'desc' => $desc ?? 'Pengurus DPP APBMI Periode 2021-2026',
            'image' => $finalImage
        ];
    }

    // =========================================================================
    // 2. DATA PEMBINA & PENASEHAT
    // =========================================================================
    $pembina = [
        createPerson('H. Putut Sutopo', 'Dewan Penasehat', null, 'pututsutopo.jpg'),
        createPerson('Capt. Bobby R. Mamahit', 'Dewan Penasehat', null, 'bobbyr.jpg'),
        createPerson('Bay M. Hasani', 'Dewan Penasehat', null, 'baym.jpg'),
        createPerson('H. Muhammad Fuadi', 'Dewan Penasehat', null, 'fuadi.jpg'),
        createPerson('Sahat Simatupang, SH., MH.', 'Dewan Penasehat', null, 'sahat.jpg'),
    ];

    // =========================================================================
    // 3. DATA PENGURUS HARIAN (BPH)
    // =========================================================================
    $ketum = createPerson('H. Juswandi Kristanto', 'Ketua Umum', 'Memimpin organisasi secara keseluruhan dan bertanggung jawab atas jalannya roda kepengurusan APBMI.', 'ketum.png');
    
    $bph_members = [
        createPerson('Capt. A.J.D Korompis, MM, MBA, MSC', 'Sekretaris Umum', null, 'sekretarisumum.jpg'),
        createPerson('Arrayyan A. Chairan', 'Sekretaris', null, 'oddy.jpg'),
        createPerson('Cita Trinanda Sari', 'Bendahara Umum', null, 'bendaharaumum.jpg'),
        createPerson('Christy Kristanto', 'Bendahara', null, 'christy.jpg'),
    ];

    // =========================================================================
    // 4. DATA BIDANG-BIDANG KERJA
    // =========================================================================
    $koordinators = [
        // --- WAKETUM 1 ---
        [
            'role' => 'Waketum Bidang General Cargo, Peti Kemas, Curah Kering & Cair',
            'name' => 'Kody Lamahayu Fredy',
            'image' => asset('images/pengurus/kody.jpg'),
            'sub_bidang' => [
                [
                    'title' => 'Bidang General Cargo',
                    'members' => [
                        createPerson('Salomo VC Nababan', 'Ketua', 'DPW Sumatra Utara','salomovc.jpg'),
                        createPerson('Heri Siswanto', 'Wakil Ketua', 'DPW Jawa Timur', 'herisiswanto.jpg'),
                        createPerson('Delly Setiyono, S.Sos, MM.', 'Anggota', 'DPW Jawa Tengah', 'delly.jpg'),
                        createPerson('Erauw Sondakh', 'Anggota', 'DPW Sulawesi Utara', 'erauw.jpg'),
                    ]
                ],
                [
                    'title' => 'Bidang Peti Kemas',
                    'members' => [
                        createPerson('Resnawati Pardosi', 'Ketua', 'DPP APBMI', 'resnawati.jpg'),
                        createPerson('A. Ichsan Iskak, ST', 'Wakil Ketua', 'DPW DKI Jakarta', 'ichsan.jpg'),
                        createPerson('Arfan Hani', 'Anggota', 'DPW Gorontalo', 'arfan.jpg'),
                        createPerson('Crimson Harry Sitanggang', 'Anggota', 'DPC Balikpapan', 'crimson.jpg'),
                    ]
                ],
                [
                    'title' => 'Bidang Curah Kering & Cair',
                    'members' => [
                        createPerson('Hj. Uzlah', 'Ketua', 'DPW Kalimantan Selatan', 'uzlah.jpg'),
                        createPerson('H. Mohamad Nufel, ST.', 'Wakil Ketua', 'DPW Kalimantan Selatan', 'nofel.jpg'),
                        createPerson('Theo Juang', 'Anggota', 'DPW Sumatra Utara', 'tjai.jpg'),
                        createPerson('M. Aslianto', 'Anggota', 'DPW Jawa Tengah', 'aslianto.jpg'),
                        createPerson('Ipun Ismawan, S.Pd.T', 'Anggota', 'DPC Tanjung Redeb, Berau', 'ipun.jpg'),
                        createPerson('Amir Yanna', 'Anggota', 'DPP APBMI', 'amir.jpg'),
                    ]
                ]
            ]
        ],

        // --- WAKETUM 2 ---
        [
            'role' => 'Waketum Bidang Tarif, Hukum dan Advokasi',
            'name' => 'Dr. H. Muchsin Mansyur, S. Pel., SH., MH.',
            'image' => asset('images/pengurus/muchsin.jpg'),
            'sub_bidang' => [
                [
                    'title' => 'Bidang Tarif',
                    'members' => [
                        createPerson('Sukardi', 'Ketua', 'DPW DKI Jakarta', 'sukardi.jpg'),
                        createPerson('Ulil Amri', 'Wakil Ketua', 'DPW DKI Jakarta', 'ulil.jpg'),
                        createPerson('Datu Manoppo', 'Anggota', 'DPW Sulawesi Utara', 'datu.jpg'),
                        createPerson('Kodrat R. Yoga', 'Anggota', 'DPW Kalimantan Selatan', 'kodrat.jpg'),
                        createPerson('Ricko Nosandry, SE', 'Anggota', 'DPW Sumatra Selatan', 'ricko.jpg'),
                        createPerson('Iwan Amisi', 'Anggota', 'DPP APBMI', 'iwan.jpg'),
                    ]
                ],
                [
                    'title' => 'Bidang Hukum dan Advokasi',
                    'members' => [
                        createPerson('Dr. HC. Supriadi, SH.,MH.,Ph.D.', 'Ketua', 'DPW Sulawesi Tenggara', 'supriadi.jpg'),
                        createPerson('Erik Mahendra Pratama, SH., MH.', 'Wakil Ketua', 'DPW Kalimantan Barat', 'erik.jpg'),
                        createPerson('Bujino A. Salan., SH., MH.', 'Anggota', 'DPW Kalimantan Selatan', 'bujiono.jpg'),
                        createPerson('Suhaili Muchyar, SH', 'Anggota', 'DPC Cirebon', 'suhaili.jpg'),
                        createPerson('Capt. Hepi Faisal', 'Anggota', 'DPP APBMI', 'hepi.jpg'),
                        createPerson('Obed Manufandu, SH., MH.', 'Anggota', 'DPP APBMI', 'obed.jpg'),
                    ]
                ]
            ]
        ],

        // --- WAKETUM 3 ---
        [
            'role' => 'Waketum Bidang Kepelabuhanan, TUKS dan TERSUS',
            'name' => 'Drs. Romulo Simangunsong',
            'image' => asset('images/pengurus/romulo.jpg'),
            'sub_bidang' => [
                [
                    'title' => 'Bidang Kepelabuhanan',
                    'members' => [
                        createPerson('H. M. Tauhid, S.I.P.', 'Ketua', 'DPW Sumatera Barat', 'tauhid.jpg'),
                        createPerson('Endang Miyansih, SE., MM.', 'Wakil Ketua', 'DPW Jawa Timur', 'endang.jpg'),
                        createPerson('Indra Guswadi', 'Anggota', 'DPW Sumatera Barat', 'indra.jpg'),
                        createPerson('Edwin Wijaya', 'Anggota', 'DPW Jawa Timur', 'edwin.jpg'),
                        createPerson('H. Erwan Mulyana', 'Anggota', 'DPP APBMI', 'erwan.jpg'),
                    ]
                ],
                [
                    'title' => 'Bidang TUKS dan TERSUS',
                    'members' => [
                        createPerson('Alfian Tadjuddin, S.Sos', 'Ketua', 'DPC Konawe Utara', 'alfian.jpg'),
                        createPerson('H. Kasir Ibrahim', 'Wakil Ketua', 'DPC Gresik', 'kasir.jpg'),
                        createPerson('Alawi Mahmud, SE., MM.', 'Anggota', 'DPW Banten', 'alawi.jpg'),
                        createPerson('M. Hamzah', 'Anggota', 'DPW Kalimantan Timur', 'hamzah.jpg'),
                        createPerson('Muladis S.I.P', 'Anggota', 'DPC Konawe Utara', 'muladis.jpg'),
                        createPerson('Bayu Beno Widagdo, SE', 'Anggota', 'DPP APBMI', 'bayu.jpg'),
                    ]
                ]
            ]
        ],

        // --- WAKETUM 4 ---
        [
            'role' => 'Waketum Bidang Organisasi, SDM dan Diklat',
            'name' => 'Oggy Hargiyanto',
            'image' => asset('images/pengurus/oggyh.jpg'),
            'sub_bidang' => [
                [
                    'title' => 'Bidang Organisasi',
                    'members' => [
                        createPerson('H. Zulkifli, SH', 'Ketua', 'DPC Gresik', 'zulkifli.jpg'),
                        createPerson('H. Tubagus Masduki', 'Wakil Ketua', 'DPW Banten', 'tubagus.jpg'),
                        createPerson('Ericson Siagian', 'Anggota', 'DPW DKI Jakarta', 'ericson.jpg'),
                        createPerson('M. Anwar Thaba', 'Anggota', 'DPW Sulselbar', 'anwar.jpg'),
                        createPerson('Amiruddin, A.Md', 'Anggota', 'DPC Aceh Barat','amiruddin.jpg'),
                        createPerson('H. Aris Hartoyo', 'Anggota', 'DPP APBMI', 'aris.jpg'),
                    ]
                ],
                [
                    'title' => 'Bidang SDM dan DIKLAT',
                    'members' => [
                        createPerson('Dr. Ir Eduard Alfian Syamsa Sijabat, MM.', 'Ketua', 'DPW DKI Jakarta', 'eduard.jpg'),
                        createPerson('M. Ihsan Syafitri', 'Wakil Ketua', 'DPW Jambi', 'ihsan.jpg'),
                        createPerson('Ade Riyanto', 'Anggota', 'DPP APBMI', 'ade.jpg'),
                        createPerson('H. Handy Merdiawan, SE, MM.', 'Anggota', 'DPC Cilacap', 'handy.jpg'),
                        createPerson('H. Jasril Tanjung', 'Anggota', 'DPW Lampung', 'jasri.jpg'),
                    ]
                ]
            ]
        ]
    ];
@endphp

<section class="w-full bg-slate-50 py-10 lg:py-20 px-4 lg:px-40 relative" 
    x-data="{ 
        selectedPerson: null,
        openModal(person) {
            this.selectedPerson = person;
            document.body.style.overflow = 'hidden'; 
        },
        closeModal() {
            this.selectedPerson = null;
            document.body.style.overflow = 'auto'; 
        }
    }"
>
    
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-10 lg:mb-16">
            <h2 class="text-2xl lg:text-3xl font-bold text-p300 mb-2">DEWAN PENGURUS PUSAT (DPP) APBMI</h2>
            <p class="text-amber-500 font-bold tracking-widest text-sm lg:text-lg">PERIODE 2021-2026</p>
        </div>


        {{-- ================= ACCORDION 1: PENGURUS HARIAN (BPH) ================= --}}
        <div class="mb-6 lg:mb-10" x-data="{ open: true }">
            <button @click="open = !open" class="w-full flex justify-between items-center bg-white border-l-4 border-p300 p-4 lg:p-5 rounded-xl shadow-sm hover:shadow-md transition">
                <h3 class="text-base lg:text-xl font-bold text-gray-800 uppercase flex items-center gap-3">
                    <span class="bg-p50 text-p300 w-8 h-8 rounded-full flex items-center justify-center text-sm">I</span>
                    Pengurus Harian (BPH)
                </h3>
                <svg :class="open ? 'rotate-180' : ''" class="w-6 h-6 text-gray-400 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
            </button>

            <div x-show="open" x-collapse>
                <div class="mt-6 lg:mt-10">
                    {{-- KETUA UMUM --}}
                    <div class="flex justify-center mb-8 lg:mb-12 relative z-10">
                        {{-- max-w-[220px] di HP, max-w-[300px] di Desktop --}}
                        <div class="w-full max-w-[220px] lg:max-w-[300px]">
                             <div @click="openModal({{ json_encode($ketum) }})" class="relative group cursor-pointer hover:scale-105 transition duration-500 transform">
                                <div class="bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition duration-300">
                                    <div class="aspect-[3/4] relative overflow-hidden">
                                        <img src="{{ $ketum['image'] }}" class="w-full h-full object-cover">
                                        <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-p300/90 to-transparent p-4 pt-10 text-center">
                                            <h3 class="text-white font-bold text-base lg:text-lg leading-tight">{{ $ketum['name'] }}</h3>
                                            <p class="text-amber-400 text-[10px] lg:text-xs font-bold uppercase tracking-wider mt-1">{{ $ketum['role'] }}</p>
                                            <p class="text-white/60 text-[10px] mt-2 opacity-0 group-hover:opacity-100 transition hidden lg:block">Klik untuk detail</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Lines --}}
                    <div class="w-px h-12 lg:h-16 bg-gray-300 mx-auto -mt-8 lg:-mt-12 mb-6 lg:mb-8"></div>
                    <div class="w-3/4 h-px bg-gray-300 mx-auto mb-6 lg:mb-8"></div>

                    {{-- STAFF BPH --}}
                    {{-- Grid: gap-3 di HP, gap-6 di Desktop --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 lg:gap-6 relative">
                        @foreach($bph_members as $member)
                            <div class="relative group cursor-pointer" @click="openModal({{ json_encode($member) }})">
                                <div class="bg-white rounded-xl lg:rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-xl transition duration-300">
                                    <div class="aspect-[3/4] relative overflow-hidden">
                                        <img src="{{ $member['image'] }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                        <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-p300/90 to-transparent p-2 lg:p-4 pt-6 lg:pt-8">
                                            <h4 class="text-white font-bold text-xs lg:text-sm leading-tight">{{ $member['name'] }}</h4>
                                            <p class="text-gray-300 text-[9px] lg:text-[10px] uppercase mt-1">{{ $member['role'] }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="absolute -top-6 lg:-top-8 left-1/2 w-px h-6 lg:h-8 bg-gray-300 -translate-x-1/2"></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>


        {{-- ================= ACCORDION 2: PEMBINA & PENASEHAT ================= --}}
        <div class="mb-6 lg:mb-10" x-data="{ open: false }">
            <button @click="open = !open" class="w-full flex justify-between items-center bg-white border-l-4 border-amber-500 p-4 lg:p-5 rounded-xl shadow-sm hover:shadow-md transition">
                <h3 class="text-base lg:text-xl font-bold text-gray-800 uppercase flex items-center gap-3">
                    <span class="bg-amber-100 text-amber-600 w-8 h-8 rounded-full flex items-center justify-center text-sm">II</span>
                    Pembina & Penasehat
                </h3>
                <svg :class="open ? 'rotate-180' : ''" class="w-6 h-6 text-gray-400 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
            </button>

            <div x-show="open" x-collapse>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 lg:gap-6 mt-6">
                    @foreach($pembina as $p)
                        <div @click="openModal({{ json_encode($p) }})" class="bg-white p-4 lg:p-6 rounded-2xl shadow-lg border border-gray-100 text-center group hover:-translate-y-2 transition duration-300 cursor-pointer">
                            {{-- Foto: w-16 di HP, w-20 di Desktop --}}
                            <div class="w-16 h-16 lg:w-20 lg:h-20 mx-auto mb-3 lg:mb-4 rounded-full overflow-hidden border-2 border-amber-500 p-1">
                                <img src="{{ $p['image'] }}" class="w-full h-full rounded-full object-cover">
                            </div>
                            <h4 class="font-bold text-gray-800 text-xs lg:text-sm group-hover:text-amber-600 transition line-clamp-2">{{ $p['name'] }}</h4>
                            <p class="text-[10px] lg:text-xs text-gray-500 mt-1">{{ $p['role'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>


        {{-- ================= ACCORDION 3: BIDANG-BIDANG ================= --}}
        <div class="mb-10" x-data="{ open: false }">
            <button @click="open = !open" class="w-full flex justify-between items-center bg-white border-l-4 border-blue-500 p-4 lg:p-5 rounded-xl shadow-sm hover:shadow-md transition">
                <h3 class="text-base lg:text-xl font-bold text-gray-800 uppercase flex items-center gap-3">
                    <span class="bg-blue-100 text-blue-600 w-8 h-8 rounded-full flex items-center justify-center text-sm">III</span>
                    Bidang - Bidang Kerja
                </h3>
                <svg :class="open ? 'rotate-180' : ''" class="w-6 h-6 text-gray-400 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
            </button>

            <div x-show="open" x-collapse>
                <div class="mt-6 space-y-12 lg:space-y-16">
                    @foreach($koordinators as $coord)
                        <div class="relative bg-slate-100 rounded-3xl lg:rounded-[2.5rem] p-4 lg:p-6 pb-8 lg:pb-12 border border-slate-200">
                            
                            <div class="bg-p300 text-white text-center py-2 lg:py-3 px-4 lg:px-6 rounded-2xl shadow-lg -mt-8 lg:-mt-10 mx-auto max-w-3xl mb-6 lg:mb-8 relative z-10">
                                <h4 class="font-bold text-xs lg:text-base uppercase">{{ $coord['role'] }}</h4>
                            </div>

                            <div class="flex justify-center mb-8 lg:mb-10">
                                <div @click="openModal({{ json_encode(['name'=>$coord['name'], 'role'=>'Koordinator', 'desc'=>'Mengkoordinir bidang-bidang di bawahnya.', 'image'=>$coord['image']??null]) }})" class="text-center group cursor-pointer">
                                    {{-- Foto Koord: w-24 di HP, w-32 di Desktop --}}
                                    <div class="w-24 h-24 lg:w-32 lg:h-32 mx-auto rounded-full border-4 border-white shadow-xl overflow-hidden mb-3 relative">
                                        <img src="{{ $coord['image'] ?? 'https://ui-avatars.com/api/?name='.urlencode($coord['name']).'&background=F59E0B&color=fff' }}" class="w-full h-full object-cover group-hover:scale-110 transition">
                                        <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-bold">Lihat</div>
                                    </div>
                                    <h5 class="text-sm lg:text-lg font-bold text-gray-900 group-hover:text-p300 transition">{{ $coord['name'] }}</h5>
                                    <p class="text-[10px] lg:text-xs text-gray-500 font-bold uppercase">Koordinator</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-{{ count($coord['sub_bidang']) }} gap-6">
                                @foreach($coord['sub_bidang'] as $sub)
                                    <div class="bg-white rounded-2xl lg:rounded-3xl overflow-hidden shadow-md border border-gray-100 flex flex-col h-full">
                                        <div class="bg-gray-50 p-3 lg:p-4 border-b border-gray-100 text-center">
                                            <h6 class="font-bold text-p300 text-xs lg:text-sm uppercase">{{ $sub['title'] }}</h6>
                                        </div>
                                        <div class="p-3 lg:p-4 grid gap-3 lg:gap-4 flex-grow content-start">
                                            @foreach($sub['members'] as $person)
                                                <div @click="openModal({{ json_encode($person) }})" class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition cursor-pointer group">
                                                    <img src="{{ $person['image'] }}" class="w-8 h-8 lg:w-10 lg:h-10 rounded-full flex-shrink-0 border border-gray-200">
                                                    <div>
                                                        <p class="text-[9px] lg:text-[10px] text-amber-600 font-bold uppercase">{{ $person['role'] }}</p>
                                                        <p class="text-xs lg:text-sm font-bold text-gray-800 leading-tight group-hover:text-p300 transition">{{ $person['name'] }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>


    {{-- ================= MODAL OVERLAY ================= --}}
    <template x-teleport="body">
        <div x-show="selectedPerson" class="fixed inset-0 z-[100] flex items-center justify-center px-4" x-cloak>
            <div x-show="selectedPerson" x-transition.opacity @click="closeModal()" class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
            <div x-show="selectedPerson" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-90 translate-y-4" class="relative bg-white rounded-2xl lg:rounded-[2rem] w-full max-w-sm lg:max-w-lg overflow-hidden shadow-2xl">
                <div class="h-24 lg:h-32 bg-p300 relative">
                    <button @click="closeModal()" class="absolute top-4 right-4 bg-white/20 hover:bg-white/30 text-white rounded-full p-2 transition"><svg class="w-5 h-5 lg:w-6 lg:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></button>
                </div>
                <div class="px-6 lg:px-8 relative -mt-12 lg:-mt-16 text-center">
                    <div class="w-24 h-24 lg:w-32 lg:h-32 mx-auto rounded-full border-4 border-white shadow-lg bg-white overflow-hidden">
                        <img :src="selectedPerson?.image" class="w-full h-full object-cover">
                    </div>
                    <h3 class="mt-3 lg:mt-4 text-lg lg:text-2xl font-bold text-gray-900" x-text="selectedPerson?.name"></h3>
                    <span class="inline-block px-2 py-1 lg:px-3 lg:py-1 rounded-full bg-amber-100 text-amber-600 text-[10px] lg:text-xs font-bold mt-2 uppercase tracking-wide" x-text="selectedPerson?.role"></span>
                </div>
                <div class="p-6 lg:p-8 pt-4 lg:pt-6 text-center pb-8 lg:pb-10">
                    <p class="text-sm lg:text-base text-gray-600 leading-relaxed" x-text="selectedPerson?.desc"></p>
                </div>
            </div>
        </div>
    </template>

</section>