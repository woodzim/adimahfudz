{{-- resources\views\components\landing\partners.blade.php --}}

<section class="w-full bg-white overflow-hidden">
    <div class="w-full px-6 lg:px-40 py-16">
        <div class="max-w-7xl mx-auto">
            
            @php
                $partners = [
                    ['file' => 'apsyfi',   'url' => 'https://apsyfi.org'],
                    ['file' => 'iisia',    'url' => 'https://iisia.or.id'],
                    ['file' => 'asmindo',  'url' => 'https://www.asmindo.or.id'],
                    ['file' => 'askindo',  'url' => 'https://www.askindo.or.id'], 
                    ['file' => 'apkindo',  'url' => 'https://www.apkindo.org'],
                    ['file' => 'gapki',    'url' => 'https://gapki.id'],
                    ['file' => 'asaki',    'url' => 'https://www.asaki.or.id'],
                    ['file' => 'gaeki',    'url' => 'https://gaeki.or.id'],
                ];
            @endphp

            <h2 class="text-center text-2xl sm:text-3xl font-medium text-gray-900 mb-8 md:mb-10">
                Anggota <span class="text-p300 font-bold">ADI MAHFUDZ WUHADJI</span>
            </h2>
            
            <div class="w-full bg-white border border-gray-200 shadow-xl rounded-2xl sm:rounded-3xl md:rounded-[3rem] py-6 sm:py-8 px-4 relative overflow-hidden group">
                <div class="absolute top-0 left-0 w-12 sm:w-20 h-full bg-gradient-to-r from-white to-transparent z-10 pointer-events-none"></div>
                <div class="absolute top-0 right-0 w-12 sm:w-20 h-full bg-gradient-to-l from-white to-transparent z-10 pointer-events-none"></div>
                
                <div class="flex w-max gap-8 sm:gap-12 animate-scroll-right group-hover:[animation-play-state:paused]">
                    
                    @foreach(range(1, 2) as $i)
                        @foreach($partners as $partner)
                            
                            <a 
                                href="{{ $partner['url'] }}" 
                                target="_blank" 
                                rel="noopener noreferrer"
                                class="flex items-center justify-center min-w-[120px] sm:min-w-[150px] opacity-70 hover:opacity-100 hover:scale-110 transition cursor-pointer"
                                title="Kunjungi website {{ $partner['file'] }}"
                            >
                                <img 
                                    src="{{ asset('images/partners/' . $partner['file'] . '.png') }}" 
                                    alt="{{ $partner['file'] }}" 
                                    class="h-12 sm:h-16 w-auto object-contain"
                                >
                            </a>

                        @endforeach
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</section>