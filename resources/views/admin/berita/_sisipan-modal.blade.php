<!-- Modal Upload Foto Sisipan Berita -->
<div id="modal-upload-sisipan" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4" role="dialog" aria-modal="true" aria-labelledby="modal-sisipan-title">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/80">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-sm font-bold">
                    <i class="fa-regular fa-image"></i>
                </div>
                <div>
                    <h3 id="modal-sisipan-title" class="text-sm font-extrabold text-slate-900">Unggah Foto Sisipan</h3>
                    <p class="text-[11px] text-slate-500">Pilih berkas foto langsung dari perangkat Anda</p>
                </div>
            </div>
            <button type="button" onclick="closeSisipanUploadModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/70 flex items-center justify-center transition" title="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="p-6 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    Pilih File Gambar <span class="text-rose-500">*</span>
                </label>
                <label for="sisipan-file-input" class="block border-2 border-dashed border-slate-300 hover:border-sky-400 rounded-2xl p-5 bg-slate-50/70 text-center cursor-pointer transition">
                    <div id="sisipan-placeholder" class="space-y-1.5">
                        <div class="w-11 h-11 rounded-2xl bg-white text-sky-600 flex items-center justify-center text-lg mx-auto border border-slate-200 shadow-2xs">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                        </div>
                        <p class="text-xs font-bold text-sky-700">Klik untuk pilih foto dokumentasi</p>
                        <p class="text-[11px] text-slate-400">Format: JPG, JPEG, PNG, WEBP (Maksimal 5MB)</p>
                    </div>
                    <div id="sisipan-preview-wrap" class="hidden space-y-2">
                        <img id="sisipan-preview-img" src="" alt="Preview Foto Sisipan" class="max-h-44 mx-auto rounded-xl border border-slate-200 object-contain bg-white p-1">
                        <p id="sisipan-preview-name" class="text-[11px] font-bold text-sky-700 break-all"></p>
                    </div>
                    <input type="file" id="sisipan-file-input" accept="image/png,image/jpeg,image/jpg,image/webp" class="sr-only" onchange="previewSisipanFile(this)">
                </label>
            </div>

            <div>
                <label for="sisipan-caption-input" class="block text-xs font-bold text-slate-700 mb-1.5">
                    Keterangan Foto (Opsional)
                </label>
                <input type="text" id="sisipan-caption-input"
                    value="Dokumentasi kegiatan resmi Kelurahan Palanro"
                    placeholder="Contoh: Dokumentasi kegiatan resmi Kelurahan Palanro"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-sky-500 focus:ring-2 focus:ring-sky-100 text-xs text-slate-800 transition">
            </div>

            <p id="sisipan-upload-error" class="hidden text-xs font-semibold text-rose-600 bg-rose-50 border border-rose-200 rounded-xl px-3 py-2"></p>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeSisipanUploadModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    Batal
                </button>
                <button type="button" id="btn-submit-sisipan" onclick="uploadAndInsertSisipan()" class="px-4 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-extrabold transition flex items-center gap-2 shadow-xs">
                    <i class="fa-solid fa-upload"></i>
                    <span>Unggah &amp; Sisipkan Foto</span>
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let savedSisipanRange = null;

    function escapeSisipanHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function openSisipanUploadModal() {
        const sel = window.getSelection();
        if (sel && sel.rangeCount > 0 && visualEditor && visualEditor.contains(sel.getRangeAt(0).commonAncestorContainer)) {
            savedSisipanRange = sel.getRangeAt(0).cloneRange();
        } else {
            savedSisipanRange = null;
        }

        const fileInput = document.getElementById('sisipan-file-input');
        const placeholder = document.getElementById('sisipan-placeholder');
        const previewWrap = document.getElementById('sisipan-preview-wrap');
        const previewImg = document.getElementById('sisipan-preview-img');
        const previewName = document.getElementById('sisipan-preview-name');
        const errorBox = document.getElementById('sisipan-upload-error');

        if (fileInput) fileInput.value = '';
        if (placeholder) placeholder.classList.remove('hidden');
        if (previewWrap) previewWrap.classList.add('hidden');
        if (previewImg) previewImg.src = '';
        if (previewName) previewName.textContent = '';
        if (errorBox) {
            errorBox.classList.add('hidden');
            errorBox.textContent = '';
        }

        const modal = document.getElementById('modal-upload-sisipan');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeSisipanUploadModal() {
        const modal = document.getElementById('modal-upload-sisipan');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function previewSisipanFile(input) {
        const placeholder = document.getElementById('sisipan-placeholder');
        const previewWrap = document.getElementById('sisipan-preview-wrap');
        const previewImg = document.getElementById('sisipan-preview-img');
        const previewName = document.getElementById('sisipan-preview-name');
        const errorBox = document.getElementById('sisipan-upload-error');

        if (errorBox) {
            errorBox.classList.add('hidden');
            errorBox.textContent = '';
        }

        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
                if (previewImg) previewImg.src = e.target.result;
                if (previewName) previewName.textContent = file.name + ' (' + Math.round(file.size / 1024) + ' KB)';
                if (placeholder) placeholder.classList.add('hidden');
                if (previewWrap) previewWrap.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    async function uploadAndInsertSisipan() {
        const fileInput = document.getElementById('sisipan-file-input');
        const captionInput = document.getElementById('sisipan-caption-input');
        const errorBox = document.getElementById('sisipan-upload-error');
        const submitBtn = document.getElementById('btn-submit-sisipan');

        if (!fileInput || !fileInput.files || !fileInput.files[0]) {
            if (errorBox) {
                errorBox.textContent = 'Silakan pilih berkas foto terlebih dahulu.';
                errorBox.classList.remove('hidden');
            }
            return;
        }

        const formData = new FormData();
        formData.append('image', fileInput.files[0]);

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
        const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Mengunggah...</span>';
        }
        if (errorBox) {
            errorBox.classList.add('hidden');
            errorBox.textContent = '';
        }

        try {
            const response = await fetch("{{ route('admin.berita.upload_sisipan') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData,
            });

            const data = await response.json().catch(() => ({}));
            if (!response.ok || !data.url) {
                const msg = data?.errors?.image?.[0] || data?.message || 'Gagal mengunggah foto sisipan.';
                throw new Error(msg);
            }

            if (savedSisipanRange && visualEditor) {
                visualEditor.focus();
                const sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(savedSisipanRange);
            }

            const rawCaption = captionInput ? captionInput.value.trim() : '';
            const safeCaption = escapeSisipanHtml(rawCaption);
            const safeAlt = safeCaption || 'Dokumentasi';
            const safeUrl = escapeSisipanHtml(data.url);

            const figHtml = `
<figure style="margin: 1.25rem 0; text-align: center;">
    <img src="${safeUrl}" alt="${safeAlt}" style="max-height: 340px; object-fit: contain; margin: 0 auto; display: block; border-radius: 0.75rem; border: 1px solid #e2e8f0; background: #f8fafc; padding: 0.5rem;" />
    ${safeCaption ? `<figcaption style="font-size: 0.75rem; color: #64748b; margin-top: 0.4rem; font-style: italic;">${safeCaption}</figcaption>` : ''}
</figure>
<p><br></p>
`;
            insertHtmlAtCursor(figHtml);
            closeSisipanUploadModal();
        } catch (err) {
            if (errorBox) {
                errorBox.textContent = err.message || 'Terjadi kesalahan saat mengunggah foto.';
                errorBox.classList.remove('hidden');
            }
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }
        }
    }
</script>
@endpush
