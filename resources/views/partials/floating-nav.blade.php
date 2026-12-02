<!-- Floating Navigation (Scroll Atas & Bawah) di Sudut Kanan Bawah -->
<div class="fixed bottom-6 right-6 z-50 flex flex-col items-center bg-white/95 backdrop-blur-md border border-slate-200/90 rounded-2xl shadow-lg p-1.5 space-y-1 transition-all duration-300">
    <!-- Tombol Scroll ke Atas -->
    <button type="button" 
        onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" 
        id="btn-scroll-top"
        class="w-9 h-9 rounded-xl bg-slate-50 hover:bg-sky-500 text-slate-600 hover:text-white flex items-center justify-center transition-all duration-200 group active:scale-95 shadow-2xs"
        title="Scroll ke Atas"
        aria-label="Scroll ke Atas">
        <i class="fa-solid fa-arrow-up text-xs group-hover:-translate-y-0.5 transition-transform"></i>
    </button>
    
    <!-- Separator Tipis -->
    <div class="w-4 h-[1px] bg-slate-200/70"></div>

    <!-- Tombol Scroll ke Bawah -->
    <button type="button" 
        onclick="window.scrollTo({ top: document.documentElement.scrollHeight, behavior: 'smooth' })" 
        id="btn-scroll-bottom"
        class="w-9 h-9 rounded-xl bg-slate-50 hover:bg-sky-500 text-slate-600 hover:text-white flex items-center justify-center transition-all duration-200 group active:scale-95 shadow-2xs"
        title="Scroll ke Bawah"
        aria-label="Scroll ke Bawah">
        <i class="fa-solid fa-arrow-down text-xs group-hover:translate-y-0.5 transition-transform"></i>
    </button>
</div>

