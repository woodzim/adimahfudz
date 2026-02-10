{{-- resources\views\components\landing\regulations\detail.blade.php --}}

<x-landing.navbar />

{{-- Hero Section --}}
<div class="relative w-full h-48 bg-gradient-to-br from-slate-700 via-slate-800 to-slate-900 overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full -ml-48 -mt-48"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full -mr-48 -mb-48"></div>
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-white/20 to-transparent"></div>
</div>

{{-- Main Content --}}
<div class="relative px-4 sm:px-6 lg:px-8 -mt-12 pb-20">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-0">
                
                {{-- Left Sidebar: PDF Preview & Actions --}}
                <div class="lg:col-span-1 bg-gradient-to-br from-slate-50 to-gray-50 p-6 lg:p-8 border-b lg:border-b-0 lg:border-r border-gray-200"
                     x-data="pdfPreview('{{ asset('files/' . $regulation['file']) }}')" 
                     x-init="loadPdfPreview()">
                    
                    {{-- PDF Preview Canvas --}}
                    <div class="relative w-full aspect-[210/297] bg-white rounded-2xl shadow-lg border-2 border-gray-200 flex items-center justify-center mb-6 group overflow-hidden">
                        
                        {{-- Loading State --}}
                        <div x-show="loading" class="absolute inset-0 flex items-center justify-center bg-white z-10">
                            <div class="flex flex-col items-center gap-3">
                                <svg class="w-12 h-12 text-p300 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="text-sm text-gray-600 font-medium">Memuat preview...</span>
                            </div>
                        </div>

                        {{-- Error State --}}
                        <div x-show="error" class="absolute inset-0 flex items-center justify-center bg-red-50 z-10">
                            <div class="text-center px-4">
                                <svg class="w-16 h-16 text-red-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <p class="text-sm text-red-600 font-semibold mb-1">Gagal Memuat Preview</p>
                                <p class="text-xs text-gray-500">File mungkin tidak tersedia</p>
                            </div>
                        </div>

                        {{-- Canvas for PDF Preview --}}
                        <canvas 
                            x-ref="canvas" 
                            x-show="!loading && !error"
                            class="w-full h-full object-contain"
                        ></canvas>
                        
                        {{-- Hover Overlay --}}
                        <div x-show="!loading && !error" class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end justify-center pb-6">
                            <a href="{{ asset('files/' . $regulation['file']) }}" 
                                target="_blank" 
                                class="px-5 py-2.5 bg-white text-slate-900 text-sm font-bold rounded-xl shadow-lg hover:scale-105 transition-transform">
                                Preview Lengkap
                            </a>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="space-y-3">
                        <a href="{{ asset('files/' . $regulation['file']) }}" 
                            target="_blank" 
                            class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-p300 to-p400 text-white py-4 rounded-xl font-bold text-base hover:from-p400 hover:to-p500 shadow-lg shadow-p300/30 hover:shadow-xl hover:shadow-p300/40 transition-all hover:-translate-y-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Lihat File PDF
                        </a>
                        <a href="{{ asset('files/' . $regulation['file']) }}" 
                            download="{{ $regulation['file'] }}" 
                            class="w-full flex items-center justify-center gap-2 bg-white text-p300 py-4 rounded-xl font-bold text-base hover:bg-p50 transition-all border-2 border-p300/20 hover:border-p300/40 hover:-translate-y-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Unduh PDF
                        </a>
                    </div>

                    {{-- File Info --}}
                    <div class="mt-6 p-4 bg-white rounded-xl border border-gray-200">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-p50 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-p300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide mb-1">Nama File</p>
                                <p class="text-sm text-gray-900 font-semibold truncate">{{ $regulation['file'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Content: Detail Information --}}
                <div class="lg:col-span-2 p-6 lg:p-10">
                    
                    {{-- Breadcrumb --}}
                    <nav class="flex items-center gap-2 text-sm mb-6">
                        <a href="{{ route('regulations.index') }}" class="text-p300 hover:text-p400 font-semibold transition">Regulasi</a>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        <span class="text-gray-500 font-medium">Detail</span>
                    </nav>

                    {{-- Main Title --}}
                    <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-900 leading-tight mb-4">
                        {{ $regulation['title'] }}
                    </h1>
                    
                    {{-- Description --}}
                    @if(isset($regulation['desc']))
                    <blockquote class="relative pl-6 py-3 mb-8 border-l-4 border-amber-400 bg-amber-50/50 rounded-r-xl">
                        <p class="text-gray-700 text-sm md:text-base italic leading-relaxed">
                            "{{ $regulation['desc'] }}"
                        </p>
                    </blockquote>
                    @endif

                    {{-- Information Grid --}}
                    <div class="grid grid-cols-2 gap-6 p-6 bg-gradient-to-br from-slate-50 to-gray-50 rounded-2xl border border-gray-200 mb-8">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Tentang
                            </div>
                            <span class="block text-base font-bold text-gray-900">
                                {{ $regulation['tentang'] ?? 'Informasi tentang regulasi ini' }}
                            </span>
                        </div>
                        
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Tanggal Penetapan
                            </div>
                            <span class="block text-base font-bold text-gray-900">{{ $regulation['date'] }}</span>
                        </div>

                    </div>

                    {{-- Share Section --}}
                    <div class="p-6 bg-gradient-to-br from-slate-50 to-gray-50 rounded-2xl border border-gray-200">
                        <h3 class="flex items-center gap-2 text-sm font-bold text-gray-700 uppercase tracking-wider mb-4">
                            <svg class="w-5 h-5 text-p300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                            </svg>
                            Bagikan Regulasi Ini
                        </h3>

                        <div class="flex flex-wrap items-center gap-3">
                            
                            {{-- Copy Link --}}
                            <button 
                                onclick="navigator.clipboard.writeText(window.location.href); this.innerHTML = '<svg class=\'w-5 h-5\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M5 13l4 4L19 7\'/></svg>'; setTimeout(() => { location.reload(); }, 1000);" 
                                class="w-11 h-11 rounded-xl bg-white text-slate-600 flex items-center justify-center hover:bg-slate-600 hover:text-white transition-all duration-300 shadow-sm hover:shadow-md border border-gray-200" 
                                title="Salin Link">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                </svg>
                            </button>

                            {{-- WhatsApp --}}
                            <a href="https://wa.me/?text={{ urlencode('Cek regulasi ini: ' . $regulation['title'] . ' - ' . url()->current()) }}" 
                                target="_blank" 
                                class="w-11 h-11 rounded-xl bg-white text-slate-600 flex items-center justify-center hover:bg-[#25D366] hover:text-white transition-all duration-300 shadow-sm hover:shadow-md border border-gray-200" 
                                title="Share ke WhatsApp">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                </svg>
                            </a>

                            {{-- Facebook --}}
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                                target="_blank" 
                                class="w-11 h-11 rounded-xl bg-white text-slate-600 flex items-center justify-center hover:bg-[#1877F2] hover:text-white transition-all duration-300 shadow-sm hover:shadow-md border border-gray-200" 
                                title="Share ke Facebook">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </a>

                            {{-- X (Twitter) --}}
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($regulation['title']) }}" 
                                target="_blank" 
                                class="w-11 h-11 rounded-xl bg-white text-slate-600 flex items-center justify-center hover:bg-black hover:text-white transition-all duration-300 shadow-sm hover:shadow-md border border-gray-200" 
                                title="Share ke X">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                </svg>
                            </a>

                            {{-- LinkedIn --}}
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" 
                                target="_blank" 
                                class="w-11 h-11 rounded-xl bg-white text-slate-600 flex items-center justify-center hover:bg-[#0A66C2] hover:text-white transition-all duration-300 shadow-sm hover:shadow-md border border-gray-200" 
                                title="Share ke LinkedIn">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

{{-- Load PDF.js from CDN --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

<script>
    // Set PDF.js worker
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    function pdfPreview(pdfUrl) {
        return {
            loading: true,
            error: false,
            pdfUrl: pdfUrl,
            
            async loadPdfPreview() {
                try {
                    // Load PDF document
                    const loadingTask = pdfjsLib.getDocument(this.pdfUrl);
                    const pdf = await loadingTask.promise;
                    
                    // Get first page
                    const page = await pdf.getPage(1);
                    
                    // Get canvas element
                    const canvas = this.$refs.canvas;
                    if (!canvas) {
                        throw new Error('Canvas element not found');
                    }
                    
                    const context = canvas.getContext('2d');
                    
                    // Get device pixel ratio for sharp rendering
                    const pixelRatio = window.devicePixelRatio || 1;
                    
                    // Calculate scale to fit container
                    const container = canvas.parentElement;
                    const containerWidth = container.clientWidth;
                    const viewport = page.getViewport({ scale: 1 });
                    
                    // Calculate scale to fit width with padding
                    const baseScale = (containerWidth * 0.95) / viewport.width;
                    const scale = baseScale * 2 * pixelRatio; // 2x for quality
                    const scaledViewport = page.getViewport({ scale: scale });
                    
                    // Set canvas internal resolution (high-res)
                    canvas.width = scaledViewport.width;
                    canvas.height = scaledViewport.height;
                    
                    // Set canvas display size (CSS)
                    const displayWidth = scaledViewport.width / (pixelRatio * 2);
                    const displayHeight = scaledViewport.height / (pixelRatio * 2);
                    canvas.style.width = displayWidth + 'px';
                    canvas.style.height = displayHeight + 'px';
                    
                    // Render PDF page
                    const renderContext = {
                        canvasContext: context,
                        viewport: scaledViewport
                    };
                    
                    await page.render(renderContext).promise;
                    
                    this.loading = false;
                } catch (err) {
                    console.error('Error loading PDF preview:', err);
                    this.loading = false;
                    this.error = true;
                }
            }
        }
    }
</script>