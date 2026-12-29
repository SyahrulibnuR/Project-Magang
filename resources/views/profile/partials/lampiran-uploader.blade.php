{{-- resources/views/pengaduan/partials/lampiran-uploader.blade.php
     Pakai di dalam <form enctype="multipart/form-data">:
     @include('pengaduan.partials.lampiran-uploader') --}}

<div x-data="uploaderLampiran()" class="space-y-3">
    <label class="block text-sm font-semibold text-gray-800">
        Lampiran Bukti <span class="font-normal text-gray-500">(opsional)</span>
    </label>

    <div
        @dragover.prevent="drag = true"
        @dragleave.prevent="drag = false"
        @drop.prevent="drag = false; tambah($event.dataTransfer.files)"
        :class="drag ? 'border-red-600 bg-red-50' : 'border-gray-300 bg-white'"
        class="rounded-2xl border-2 border-dashed p-6 text-center transition"
    >
        <p class="text-sm text-gray-600">Tarik file ke sini, atau</p>
        <button type="button" @click="$refs.input.click()"
            class="mt-2 rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">
            Pilih File
        </button>
        <p class="mt-3 text-xs text-gray-500">
            Maks. 5 file. Foto (JPG/PNG) 5 MB, dokumen (PDF/DOCX) 10 MB, video (MP4) 50 MB.
        </p>
        <input x-ref="input" type="file" name="lampiran[]" multiple class="hidden"
            accept=".jpg,.jpeg,.png,.pdf,.docx,.mp4"
            @change="tambah($event.target.files)">
    </div>

    <p x-show="error" x-text="error" class="text-sm text-red-700"></p>
    @error('lampiran') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
    @error('lampiran.*') <p class="text-sm text-red-700">{{ $message }}</p> @enderror

    <ul class="grid grid-cols-1 gap-3 sm:grid-cols-2" x-show="files.length">
        <template x-for="(f, i) in files" :key="f.id">
            <li class="flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-3">
                <template x-if="f.preview">
                    <img :src="f.preview" class="h-12 w-12 rounded-lg object-cover" alt="">
                </template>
                <template x-if="!f.preview">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-red-50 text-xs font-bold text-red-700"
                         x-text="f.ext.toUpperCase()"></div>
                </template>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-gray-800" x-text="f.file.name"></p>
                    <p class="text-xs text-gray-500" x-text="ukuran(f.file.size)"></p>
                </div>
                <button type="button" @click="hapus(i)" class="text-gray-400 hover:text-red-700" aria-label="Hapus file">✕</button>
            </li>
        </template>
    </ul>
</div>

{{-- Alpine.js (jika belum dipakai di layout) --}}
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
<script>
function uploaderLampiran() {
    const BATAS = { jpg: 5, jpeg: 5, png: 5, pdf: 10, docx: 10, mp4: 50 }; // MB
    const MAKS_FILE = 5;

    return {
        files: [], drag: false, error: '',

        tambah(fileList) {
            this.error = '';
            for (const file of fileList) {
                const ext = file.name.split('.').pop().toLowerCase();

                if (!(ext in BATAS)) { this.error = `${file.name}: format tidak didukung.`; continue; }
                if (file.size > BATAS[ext] * 1048576) { this.error = `${file.name}: melebihi ${BATAS[ext]} MB.`; continue; }
                if (this.files.length >= MAKS_FILE) { this.error = `Maksimal ${MAKS_FILE} file.`; break; }

                this.files.push({
                    id: crypto.randomUUID(), file, ext,
                    preview: file.type.startsWith('image/') ? URL.createObjectURL(file) : null,
                });
            }
            this.sinkron();
        },

        hapus(i) {
            if (this.files[i].preview) URL.revokeObjectURL(this.files[i].preview);
            this.files.splice(i, 1);
            this.error = '';
            this.sinkron();
        },

        // Samakan daftar file di input dengan daftar yang tampil di layar
        sinkron() {
            const dt = new DataTransfer();
            this.files.forEach(f => dt.items.add(f.file));
            this.$refs.input.files = dt.files;
        },

        ukuran(b) {
            return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.round(b / 1024) + ' KB';
        },
    };
}
</script>
