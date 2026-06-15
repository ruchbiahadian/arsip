@section('title', 'Catat Peminjaman Baru')
@section('page-title', 'Catat Peminjaman Arsip (Form PA-01)')
@section('page-subtitle', 'M5 — Setiap peminjaman wajib dicatat menggunakan formulir ini')

<div class="max-w-3xl space-y-5">
    @include('components.flash')

    <form wire:submit.prevent="save" class="space-y-5">

        {{-- No. PA-01 --}}
        <div class="card p-4 flex items-center gap-4">
            <div>
                <p class="text-xs text-gray-500 font-medium">Nomor Form PA-01</p>
                <p class="font-mono font-bold text-xl text-teal-700">{{ $no_pa }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Dibuat otomatis</p>
            </div>
            <div class="flex-1"></div>
            <div class="text-right">
                <p class="text-xs text-gray-500">Petugas / Pencatat</p>
                <p class="font-semibold text-sm">{{ auth()->user()->name }}</p>
            </div>
        </div>

        {{-- A: Arsip --}}
        <div class="card p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold"
                    style="background:#1A3A5C">A</span>
                Arsip yang Dipinjam
            </h3>

            @if ($arsip_id)
                {{-- Selected arsip --}}
                <div class="flex items-start gap-3 p-4 rounded-xl border-2 border-teal-400 bg-teal-50">
                    <div class="flex-1">
                        <p class="font-mono font-bold text-teal-800">{{ $arsipKode }}</p>
                        <p class="text-sm text-gray-800 font-medium mt-0.5">{{ $arsipJudul }}</p>
                        @if ($jangkaWaktuLabel)
                            <p class="text-xs text-teal-600 mt-1">📅 {{ $jangkaWaktuLabel }}</p>
                        @endif
                    </div>
                    <button type="button" wire:click="clearArsip"
                        class="text-gray-400 hover:text-red-500 transition-colors" title="Ganti arsip">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                @if ($warningMsg)
                    <div class="mt-2 p-3 bg-yellow-50 border border-yellow-300 rounded-lg text-xs text-yellow-800">
                        {{ $warningMsg }}</div>
                @endif
            @else
                {{-- Search arsip --}}
                <div class="relative">
                    <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input wire:model.live.debounce.300ms="arsipSearch" type="text"
                        placeholder="Cari kode arsip, judul, atau no. register (min. 2 karakter)..."
                        class="pl-9 pr-3 py-2.5 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                </div>
                @error('arsip_id')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
                @if (count($arsipResults) > 0)
                    <div class="mt-1 border rounded-xl shadow-lg overflow-hidden bg-white">
                        @foreach ($arsipResults as $ar)
                            @php
                                $sc2 = match ($ar['status'] ?? 'aktif') {
                                    'aktif' => 'bg-green-100 text-green-700',
                                    'inaktif' => 'bg-gray-100',
                                    'dipinjam' => 'bg-orange-100 text-orange-700',
                                    default => 'bg-gray-100',
                                };
                            @endphp
                            <button type="button" wire:click="selectArsip({{ $ar['id'] }})"
                                class="w-full text-left px-4 py-3 hover:bg-teal-50 border-b last:border-b-0 flex items-center gap-3 transition-colors">
                                <span class="font-mono text-xs font-bold text-teal-700">{{ $ar['kode_arsip'] }}</span>
                                <span class="text-sm text-gray-800 flex-1 truncate">{{ $ar['judul'] }}</span>
                                <span
                                    class="badge {{ $sc2 }} text-xs shrink-0">{{ ucfirst($ar['status'] ?? 'aktif') }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>

        {{-- B: Peminjam --}}
        <div class="card p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold"
                    style="background:#0D7A8A">B</span>
                Data Peminjam
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Nama Peminjam <span class="text-red-500">*</span></label>
                    <input wire:model="nama_peminjam" type="text" class="form-input">
                    @error('nama_peminjam')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="form-label">Jabatan</label>
                    <input wire:model="jabatan_peminjam" type="text" class="form-input">
                </div>
                <div>
                    <label class="form-label">NIK</label>
                    <input wire:model="nik_peminjam" type="text" class="form-input font-mono">
                </div>
                <div>
                    <label class="form-label">Unit Kerja</label>
                    <input wire:model="unit_kerja_peminjam" type="text" class="form-input">
                </div>
            </div>
        </div>

        {{-- C: Peminjaman --}}
        <div class="card p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold"
                    style="background:#E67E22">C</span>
                Detail Peminjaman
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="form-label">Uraian Keperluan Peminjaman <span class="text-red-500">*</span></label>
                    <textarea wire:model="keperluan" rows="2" class="form-input resize-none"
                        placeholder="Jelaskan tujuan dan keperluan peminjaman..."></textarea>
                    @error('keperluan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="form-label">Jenis Akses <span class="text-red-500">*</span></label>
                        <select wire:model.live="jenis_akses" class="form-input">
                            <option value="fisik">📄 Fisik</option>
                            <option value="digital">💾 Digital</option>
                            <option value="keduanya">📄+💾 Keduanya</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Tanggal Pinjam <span class="text-red-500">*</span></label>
                        <input wire:model.live="tanggal_pinjam" type="date" class="form-input">
                        @error('tanggal_pinjam')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="form-label">Tanggal Wajib Kembali <span class="text-red-500">*</span></label>
                        <input wire:model="tanggal_wajib_kembali" type="date" class="form-input">
                        @error('tanggal_wajib_kembali')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                @if ($jangkaWaktuLabel)
                    <div class="p-3 bg-teal-50 border border-teal-200 rounded-lg flex items-center gap-2">
                        <svg class="w-4 h-4 text-teal-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                clip-rule="evenodd" />
                        </svg>
                        <p class="text-xs text-teal-700 font-medium">{{ $jangkaWaktuLabel }}</p>
                        <p class="text-xs text-teal-600 ml-auto">Sesuai SOP Peminjaman Arsip</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Tombol --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('arsip.peminjaman.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary px-8" wire:loading.attr="disabled"
                @if ($arsipSedangDipinjam) disabled @endif>
                <span wire:loading.remove>💾 Catat Peminjaman</span>
                <span wire:loading>Menyimpan...</span>
            </button>
        </div>
    </form>
</div>
