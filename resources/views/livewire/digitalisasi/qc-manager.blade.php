@section('title', 'QC Digitalisasi')
@section('page-title', 'Quality Control Digitalisasi')
@section('page-subtitle', 'M6 — Verifikasi 9 kriteria kualitas arsip digital sesuai SOP Digitalisasi')

<div class="max-w-4xl space-y-5">
    @include('components.flash')

    {{-- Header: info file --}}
    <div class="card p-5 flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 text-2xl"
                style="background:#e0f5f7">💾</div>
            <div>
                <p class="font-mono font-bold text-gray-800">{{ $arsipDigital->nama_file }}</p>
                <p class="text-sm text-gray-500 mt-0.5">
                    {{ $arsipDigital->ukuran_file_mb }} · {{ $arsipDigital->resolusi_dpi }}dpi ·
                    {{ ucfirst($arsipDigital->mode_warna) }}
                    @if ($arsipDigital->jumlah_halaman)
                        · {{ $arsipDigital->jumlah_halaman }} halaman
                    @endif
                </p>
                <p class="text-xs font-mono text-gray-400 mt-0.5">SHA-256: {{ substr($arsipDigital->hash_sha256, 0, 20) }}…
                </p>
            </div>
        </div>
        <div class="shrink-0 text-right">
            <p class="text-xs text-gray-500">Arsip Induk</p>
            <p class="font-mono text-sm font-bold text-teal-700">{{ $arsipDigital->arsip?->kode_arsip }}</p>
            <p class="text-xs text-gray-600 mt-0.5">{{ $arsipDigital->arsip?->judul }}</p>
        </div>
    </div>

    {{-- Progress --}}
    <div class="card p-4">
        <div class="flex justify-between text-sm mb-2">
            <span class="font-semibold text-gray-700">Progress QC</span>
            <span
                class="font-bold {{ $progress['persen'] === 100 ? 'text-green-600' : 'text-gray-600' }}">{{ $progress['lulus'] }}/{{ $progress['total'] }}
                kriteria lulus ({{ $progress['persen'] }}%)</span>
        </div>
        <div class="w-full h-3 bg-gray-200 rounded-full overflow-hidden">
            <div class="h-full rounded-full transition-all duration-500 {{ $progress['persen'] === 100 ? 'bg-green-500' : 'bg-teal-500' }}"
                style="width:{{ $progress['persen'] }}%"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- QC Checklist --}}
        <div class="lg:col-span-2 card overflow-hidden">
            <div class="px-5 py-3 border-b bg-gray-50 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-700">9 Kriteria Quality Control</h3>
                <div class="flex gap-2 text-xs text-gray-500">
                    <span class="badge bg-teal-100 text-teal-700">🤖 Auto-check</span>
                    <span class="badge bg-blue-100 text-blue-700">👁 Manual</span>
                </div>
            </div>
            <div class="divide-y">
                @foreach ($kriteriaMap as $key => $label)
                    @php
                        $isAuto = in_array($key, ['qc_integritas_file', 'qc_penamaan_file', 'qc_metadata_lengkap']);
                        $isChecked = $this->$key;
                    @endphp
                    <div
                        class="flex items-center gap-3 px-5 py-4 {{ $isChecked ? 'bg-green-50/50' : 'hover:bg-gray-50' }} transition-colors">
                        <label class="flex items-center gap-3 cursor-pointer flex-1">
                            <div class="relative">
                                <input wire:model.live="{{ $key }}" type="checkbox"
                                    {{ $isAuto ? 'disabled' : '' }}
                                    class="w-5 h-5 rounded border-gray-300 {{ $isAuto ? 'cursor-not-allowed' : 'cursor-pointer' }} text-teal-600">
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium {{ $isChecked ? 'text-green-800' : 'text-gray-700' }}">
                                    {{ $loop->iteration }}. {{ $label }}
                                </p>
                                @if ($isAuto)
                                    <p class="text-xs text-gray-400 mt-0.5">
                                        @if ($key === 'qc_integritas_file')
                                            🤖 Verifikasi hash SHA-256 otomatis —
                                            {{ $isChecked ? 'Hash cocok ✅' : 'Hash tidak cocok ❌' }}
                                        @elseif($key === 'qc_penamaan_file')
                                            🤖 Nama file diperiksa otomatis vs standar kode arsip
                                        @elseif($key === 'qc_metadata_lengkap')
                                            🤖 7 field metadata arsip diperiksa otomatis
                                        @endif
                                    </p>
                                @endif
                            </div>
                        </label>
                        <div class="shrink-0">
                            @if ($isAuto)
                                <span class="badge bg-teal-100 text-teal-700 text-xs">🤖</span>
                            @else
                                <span class="badge bg-blue-100 text-blue-700 text-xs">👁</span>
                            @endif
                            @if ($isChecked)
                                <span class="ml-1 text-green-500 text-lg">✓</span>
                            @else
                                <span class="ml-1 text-gray-300 text-lg">○</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Catatan & Simpan --}}
            <div class="px-5 py-4 border-t bg-gray-50 space-y-3">
                <div>
                    <label class="form-label">Catatan QC (opsional)</label>
                    <textarea wire:model="catatan_qc" rows="2" class="form-input resize-none text-sm"
                        placeholder="Catatan temuan atau kondisi khusus selama QC..."></textarea>
                </div>
                @if (
                    $arsipDigital->status === 'staging' ||
                        $arsipDigital->status === 'qc_gagal' ||
                        $arsipDigital->status === 'qc_proses')
                    <div class="flex justify-end">
                        @can('digitalisasi.qc')
                            <button wire:click="simpanQc" class="btn-primary" wire:loading.attr="disabled">
                                <span wire:loading.remove>🔍 Simpan Hasil QC</span>
                                <span wire:loading>Memproses QC...</span>
                            </button>
                        @endcan
                    </div>
                @endif
            </div>
        </div>

        {{-- Panel kanan: status & autentikasi --}}
        <div class="space-y-4">

            {{-- Status card --}}
            <div class="card p-4">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Status File</h3>
                @php
                    $stCls = match ($arsipDigital->status) {
                        'staging' => 'bg-gray-100 text-gray-600',
                        'qc_proses' => 'bg-blue-100 text-blue-700',
                        'qc_lulus' => 'bg-teal-100 text-teal-700',
                        'qc_gagal' => 'bg-red-100 text-red-600',
                        'valid' => 'bg-green-100 text-green-700',
                        default => 'bg-gray-100',
                    };
                    $stIcon = match ($arsipDigital->status) {
                        'staging' => '📥',
                        'qc_proses' => '🔍',
                        'qc_lulus' => '✅',
                        'qc_gagal' => '❌',
                        'valid' => '🔒',
                        default => '📄',
                    };
                @endphp
                <div class="text-center p-4 rounded-xl {{ $stCls }}">
                    <p class="text-3xl mb-1">{{ $stIcon }}</p>
                    <p class="font-bold text-sm">{{ ucfirst(str_replace('_', ' ', $arsipDigital->status)) }}</p>
                </div>

                @if ($arsipDigital->status === 'qc_lulus')
                    <div class="mt-3">
                        @can('digitalisasi.qc')
                            @if (auth()->user()->hasAnyRole(['kabag_sispro', 'direksi']))
                                <button wire:click="autentikasi"
                                    wire:confirm="Setelah diautentikasi, status arsip digital menjadi VALID dan tidak dapat diubah. Lanjutkan?"
                                    class="btn-primary w-full text-center text-sm" wire:loading.attr="disabled">
                                    <span wire:loading.remove>🔒 Autentikasi & Validasi</span>
                                    <span wire:loading>Mengautentikasi...</span>
                                </button>
                                <p class="text-xs text-gray-400 mt-1 text-center">Wewenang: Kabag Sispro / Direksi</p>
                            @else
                                <div
                                    class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg text-xs text-yellow-800 text-center">
                                    QC Lulus — menunggu autentikasi oleh Kepala Bagian Sispro
                                </div>
                            @endif
                        @endcan
                    </div>
                @endif

                @if ($arsipDigital->status === 'valid')
                    <div
                        class="mt-3 p-3 bg-green-50 border border-green-200 rounded-lg text-xs text-green-800 text-center">
                        ✅ Arsip digital telah terautentikasi dan valid
                    </div>
                @endif
            </div>

            {{-- Riwayat QC (jika sudah ada) --}}
            @if ($arsipDigital->qcDigitalisasi)
                @php $qc = $arsipDigital->qcDigitalisasi; @endphp
                <div class="card p-4">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">Riwayat QC</h3>
                    <dl class="space-y-2 text-xs">
                        <div class="flex justify-between">
                            <dt class="text-gray-500">No. Form QD</dt>
                            <dd class="font-mono font-bold text-teal-700">{{ $qc->no_form_qd }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Tanggal QC</dt>
                            <dd>{{ $qc->tanggal_qc?->format('d/m/Y') }}</dd>
                        </div>
                        @php
                            $hCls = match ($qc->hasil_qc) {
                                'lulus' => 'bg-green-100 text-green-700',
                                'gagal' => 'bg-red-100 text-red-600',
                                default => 'bg-orange-100 text-orange-700',
                            };
                        @endphp
                        <div class="flex justify-between items-center">
                            <dt class="text-gray-500">Hasil QC</dt>
                            <dd><span class="badge {{ $hCls }}">{{ ucfirst($qc->hasil_qc) }}</span></dd>
                        </div>
                        @if ($qc->catatan_qc)
                            <div>
                                <dt class="text-gray-500 mb-0.5">Catatan</dt>
                                <dd class="text-gray-600 italic">{{ $qc->catatan_qc }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            @endif

            {{-- Panduan QC --}}
            <div class="card p-4">
                <h3 class="text-sm font-semibold text-gray-700 mb-2">📋 Panduan Singkat</h3>
                <ul class="text-xs text-gray-600 space-y-1">
                    <li>• <strong>Kelengkapan:</strong> semua halaman asli ada</li>
                    <li>• <strong>Keterbacaan:</strong> teks dapat dibaca jelas</li>
                    <li>• <strong>Orientasi:</strong> semua halaman posisi benar</li>
                    <li>• <strong>Area scan:</strong> tidak ada bagian terpotong</li>
                    <li>• <strong>Kualitas warna:</strong> kontras memadai</li>
                    <li>• <strong>Kesesuaian:</strong> isi sesuai dokumen asli</li>
                    <li class="text-teal-600">• 🤖 Hash, Nama file, Metadata — otomatis</li>
                </ul>
            </div>

        </div>
    </div>

    {{-- Modal: Hasil QC --}}
    <div x-data="{ open: @entangle('showHasil') }" x-show="open" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.stop class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-8 text-center" x-transition>
            @if ($hasil_qc === 'lulus')
                <div class="text-5xl mb-4">✅</div>
                <h3 class="text-xl font-bold text-green-700">QC Lulus!</h3>
                <p class="text-sm text-gray-600 mt-2">Semua 9 kriteria terpenuhi. Arsip digital siap diautentikasi oleh
                    Kepala Bagian.</p>
            @else
                <div class="text-5xl mb-4">❌</div>
                <h3 class="text-xl font-bold text-red-600">QC Gagal</h3>
                <p class="text-sm text-gray-600 mt-2">Ada kriteria yang belum terpenuhi. Perbaiki file dan ulangi proses
                    QC.</p>
            @endif
            <div class="mt-6 flex flex-col gap-2">
                @if (
                    $hasil_qc === 'lulus' &&
                        auth()->user()->hasAnyRole(['kabag_sispro', 'direksi']))
                    <button wire:click="autentikasi" class="btn-primary w-full" wire:loading.attr="disabled">🔒 Lanjut
                        Autentikasi</button>
                @endif
                <button wire:click="$set('showHasil',false)" class="btn-secondary w-full">Tutup</button>
            </div>
        </div>
    </div>

    <a href="{{ route('arsip.digitalisasi.index') }}" class="btn-secondary">← Kembali</a>
</div>
