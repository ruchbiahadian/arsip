@section('title', 'Upload Arsip Digital')
@section('page-title', 'Upload Arsip Digital')
@section('page-subtitle', 'M6 — Upload file PDF ke staging untuk kemudian diproses QC')

<div class="max-w-3xl space-y-5">
    @include('components.flash')

    <form wire:submit.prevent="save" class="space-y-5">

        {{-- A: Arsip induk --}}
        <div class="card p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold"
                    style="background:#1A3A5C">A</span>
                Arsip yang Akan Didigitalisasi
            </h3>

            @if ($arsip_id)
                <div class="flex items-center gap-3 p-4 rounded-xl border-2 border-teal-400 bg-teal-50">
                    <div class="flex-1">
                        <p class="font-mono font-bold text-teal-800">{{ $arsipKode }}</p>
                        <p class="text-sm text-gray-800 font-medium mt-0.5">{{ $arsipJudul }}</p>
                        @if ($namaFileAuto)
                            <p class="text-xs text-teal-600 mt-1">📄 Nama file auto: <span
                                    class="font-mono">{{ $namaFileAuto }}</span></p>
                        @endif
                    </div>
                    <button type="button" wire:click="clearArsip" class="text-gray-400 hover:text-red-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @else
                <div class="relative">
                    <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input wire:model.live.debounce.300ms="arsipSearch"
                        placeholder="Cari kode arsip atau judul (min. 2 karakter)..."
                        class="pl-9 pr-3 py-2.5 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500">
                </div>
                @error('arsip_id')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
                @if (count($arsipResults) > 0)
                    <div class="mt-1 border rounded-xl shadow-lg overflow-hidden bg-white">
                        @foreach ($arsipResults as $ar)
                            <button type="button" wire:click="selectArsip({{ $ar['id'] }})"
                                class="w-full text-left px-4 py-3 hover:bg-teal-50 border-b last:border-b-0 flex items-center gap-3 transition-colors">
                                <span class="font-mono text-xs font-bold text-teal-700">{{ $ar['kode_arsip'] }}</span>
                                <span class="text-sm text-gray-700 flex-1 truncate">{{ $ar['judul'] }}</span>
                                @if ($ar['is_pembiayaan'])
                                    <span class="badge bg-purple-100 text-purple-700 text-xs shrink-0">Pembiayaan</span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>

        {{-- B: Upload file --}}
        <div class="card p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold"
                    style="background:#0D7A8A">B</span>
                Upload File PDF
            </h3>

            <div class="space-y-4">
                {{-- Drop zone --}}
                <div>
                    <label class="block">
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center cursor-pointer hover:border-teal-400 hover:bg-teal-50/30 transition-all"
                            :class="{ 'border-teal-400 bg-teal-50': $wire.filePdf }">
                            <input wire:model="filePdf" type="file" accept=".pdf" class="hidden" id="pdf_upload">
                            @if ($uploadMsg)
                                <div class="text-teal-700">
                                    <svg class="w-10 h-10 mx-auto mb-2 text-teal-500" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="font-medium text-sm">{{ $uploadMsg }}</p>
                                </div>
                            @else
                                <svg class="w-10 h-10 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                                <p class="text-sm font-medium text-gray-600">Klik atau drag & drop file PDF di sini</p>
                                <p class="text-xs text-gray-400 mt-1">Format: PDF · Ukuran maksimal: <strong>10
                                        MB</strong></p>
                            @endif
                        </div>
                    </label>
                    <label for="pdf_upload"
                        class="mt-2 text-xs text-teal-600 hover:underline cursor-pointer block text-center">Klik untuk
                        memilih file</label>
                    @error('filePdf')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror

                    {{-- Loading indicator saat upload --}}
                    <div wire:loading wire:target="filePdf" class="mt-2 flex items-center gap-2 text-xs text-teal-600">
                        <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Mengupload dan menghitung hash...
                    </div>
                </div>

                {{-- Nama file --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Nama File yang Akan Digunakan</label>
                        <input wire:model="namaFileCustom" type="text" class="form-input font-mono text-xs"
                            placeholder="{{ $namaFileAuto ?: 'Otomatis dari kode arsip' }}">
                        <p class="mt-1 text-xs text-gray-400">Kosongkan untuk menggunakan nama otomatis</p>
                    </div>
                    <div>
                        <label class="form-label">Nama Batch (opsional)</label>
                        <input wire:model="nama_batch" type="text" class="form-input"
                            placeholder="Contoh: Batch Pembiayaan Juni 2026">
                    </div>
                </div>
            </div>
        </div>

        {{-- C: Metadata scan --}}
        <div class="card p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold"
                    style="background:#E67E22">C</span>
                Metadata Hasil Pemindaian
            </h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div>
                    <label class="form-label">Tanggal Digitalisasi <span class="text-red-500">*</span></label>
                    <input wire:model="tanggal_digitalisasi" type="date" class="form-input">
                    @error('tanggal_digitalisasi')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="form-label">Mode Warna <span class="text-red-500">*</span></label>
                    <select wire:model="mode_warna" class="form-input">
                        <option value="grayscale">Grayscale</option>
                        <option value="warna">Warna (Penuh)</option>
                        <option value="hitam_putih">Hitam Putih</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Resolusi (DPI) <span class="text-red-500">*</span></label>
                    <select wire:model="resolusi_dpi" class="form-input">
                        <option value="300">300 DPI (Standar)</option>
                        <option value="600">600 DPI (Tinggi)</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Jumlah Halaman</label>
                    <input wire:model="jumlah_halaman" type="number" min="1" class="form-input"
                        placeholder="Opsional">
                </div>
            </div>
            <div class="mt-3 flex items-center gap-2">
                <input wire:model="ocr_aktif" type="checkbox" id="ocr"
                    class="rounded border-gray-300 text-teal-600">
                <label for="ocr" class="text-sm text-gray-700">OCR diaktifkan (teks dalam file dapat
                    dicari)</label>
            </div>
        </div>

        {{-- Info SHA-256 --}}
        <div class="card p-4 flex gap-3 items-start border-l-4 border-blue-400">
            <svg class="w-5 h-5 text-blue-500 mt-0.5 shrink-0" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            <div class="text-xs text-gray-600">
                <p class="font-semibold text-gray-800">Hash SHA-256 dihitung otomatis saat upload</p>
                <p class="mt-0.5">Hash digunakan untuk memverifikasi keutuhan file. Jika file berubah setelah disimpan,
                    hash tidak akan cocok dan QC akan gagal secara otomatis.</p>
            </div>
        </div>

        {{-- Tombol --}}
        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('arsip.digitalisasi.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary px-8" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save">💾 Upload ke Staging</span>
                <span wire:loading wire:target="save">Mengupload dan menghitung hash...</span>
            </button>
        </div>
    </form>
</div>
