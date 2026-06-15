@section('title', 'Detail Usulan Pemusnahan')
@section('page-title', 'Detail Usulan Pemusnahan')
@section('page-subtitle', 'M7 — Workflow persetujuan dan pelaksanaan pemusnahan arsip')

<div class="max-w-5xl space-y-5">
    @include('components.flash')

    {{-- Header --}}
    <div class="card p-5">
        <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <span class="font-mono font-bold text-xl text-red-600">{{ $usulan->no_usulan }}</span>
                    @php
                        $sc = match ($usulan->status) {
                            'terlaksana' => 'bg-green-100 text-green-700',
                            'disetujui' => 'bg-teal-100 text-teal-700',
                            'diajukan' => 'bg-blue-100 text-blue-700',
                            'ditolak' => 'bg-red-100 text-red-600',
                            default => 'bg-yellow-100 text-yellow-700',
                        };
                        $ic = match ($usulan->status) {
                            'terlaksana' => '✅',
                            'disetujui' => '🔓',
                            'diajukan' => '🔄',
                            'ditolak' => '❌',
                            default => '📝',
                        };
                    @endphp
                    <span class="badge {{ $sc }} text-sm">{{ $ic }}
                        {{ ucfirst($usulan->status) }}</span>
                </div>
                <p class="text-sm text-gray-500">{{ $usulan->tanggal_usulan?->isoFormat('D MMMM Y') }} ·
                    {{ $usulan->detail->count() }} arsip</p>
                @if ($usulan->deskripsi)
                    <p class="text-xs text-gray-400 mt-0.5">{{ $usulan->deskripsi }}</p>
                @endif
            </div>

            {{-- Action buttons by workflow step --}}
            <div class="flex flex-wrap gap-2">
                @if ($usulan->status === 'draft')
                    @can('pemusnahan.create')
                        <button wire:click="ajukan" wire:confirm="Ajukan usulan ini ke Kepala Bagian Sispro?"
                            class="btn-primary text-sm">📨 Ajukan ke Kabag</button>
                    @endcan
                @elseif($usulan->status === 'diajukan')
                    @can('pemusnahan.approve')
                        <button wire:click="openApproval" class="btn-primary text-sm">
                            {{ auth()->user()->hasRole('direksi') ? '🏛 Final Approval Direksi' : '✅ Review Kabag' }}
                        </button>
                    @endcan
                @elseif($usulan->status === 'disetujui')
                    @can('pemusnahan.approve')
                        <button wire:click="openPelaksanaan" class="btn-primary text-sm" style="background:#dc2626">🗑 Catat
                            Pelaksanaan</button>
                    @endcan
                @elseif($usulan->status === 'terlaksana' && $usulan->beritaAcara)
                    <a href="{{ route('arsip.pemusnahan.ba', $usulan->beritaAcara->id) }}"
                        class="btn-secondary text-sm flex items-center gap-2">
                        📄 Download BA Pemusnahan
                    </a>
                @endif
            </div>
        </div>

        {{-- Workflow stepper --}}
        <div class="mt-4 flex items-center gap-1 text-xs overflow-x-auto">
            @php
                $steps = [
                    ['📝', 'Draft', 'draft'],
                    ['📨', 'Diajukan', 'diajukan'],
                    ['✅', 'Disetujui', 'disetujui'],
                    ['🗑', 'Terlaksana', 'terlaksana'],
                ];
                $order = array_column($steps, 2);
                $curr = array_search($usulan->status, $order);
            @endphp
            @foreach ($steps as $i => [$ic, $lb, $st])
                <div class="flex items-center gap-1">
                    <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg {{ $i <= $curr ? 'font-semibold text-white' : 'text-gray-400 bg-gray-100' }}"
                        style="{{ $i <= $curr ? 'background:#1A3A5C' : '' }}">
                        <span>{{ $ic }}</span><span class="hidden sm:inline">{{ $lb }}</span>
                    </div>
                    @if (!$loop->last)
                        <div class="w-4 h-px bg-gray-300"></div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Daftar arsip --}}
    <div class="card overflow-hidden">
        <div class="px-5 py-3 border-b bg-gray-50">
            <h3 class="text-sm font-semibold text-gray-700">Daftar Arsip yang Diusulkan
                ({{ $usulan->detail->count() }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-8">No</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Kode Arsip</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Judul</th>
                        <th
                            class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">
                            Sub-Fungsi</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-20">Cabang</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Akhir
                            Retensi</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Metode</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($usulan->detail as $i => $det)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-center text-gray-400">{{ $i + 1 }}</td>
                            <td class="px-4 py-3 font-mono text-xs font-bold text-red-600">
                                {{ $det->arsip?->kode_arsip }}</td>
                            <td class="px-4 py-3 max-w-xs">
                                <p class="truncate text-sm font-medium text-gray-800">{{ $det->arsip?->judul }}</p>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-500 hidden md:table-cell">
                                {{ $det->arsip?->kodeSubFungsi?->kode }}</td>
                            <td class="px-4 py-3 text-center font-mono font-bold text-gray-600">
                                {{ $det->arsip?->kodeCabang?->kode }}</td>
                            <td class="px-4 py-3 text-center text-xs text-red-600 font-semibold">
                                {{ $det->arsip?->akhir_retensi_inaktif?->format('m/Y') ?? '—' }}</td>
                            <td class="px-4 py-3 text-center"><span
                                    class="badge bg-gray-100 text-gray-600 text-xs">{{ ucfirst(str_replace('_', ' ', $det->metode_usul ?? '—')) }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- BA info --}}
    @if ($usulan->beritaAcara)
        <div class="card p-5 border-l-4 border-green-500">
            <h3 class="text-sm font-semibold text-green-700 mb-3">✅ Berita Acara Pemusnahan Tersedia</h3>
            <dl class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
                <div>
                    <dt class="text-xs text-gray-500">Nomor BA</dt>
                    <dd class="font-mono font-bold text-teal-700">{{ $usulan->beritaAcara->no_ba }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Tgl Pelaksanaan</dt>
                    <dd>{{ $usulan->beritaAcara->tanggal_pelaksanaan?->isoFormat('D MMM Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Metode</dt>
                    <dd>{{ ucfirst(str_replace('_', ' ', $usulan->beritaAcara->metode_pemusnahan)) }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Lokasi</dt>
                    <dd>{{ $usulan->beritaAcara->lokasi_pelaksanaan }}</dd>
                </div>
            </dl>
            <a href="{{ route('arsip.pemusnahan.ba', $usulan->beritaAcara->id) }}"
                class="mt-3 inline-flex items-center gap-2 btn-primary text-sm">
                📄 Download Berita Acara PDF
            </a>
        </div>
    @endif

    {{-- Modal: Approval --}}
    <div x-data="{ open: @entangle('showApproval') }" x-show="open" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-md" x-transition>
            <div class="px-6 py-4 border-b">
                <h3 class="font-semibold text-gray-900">
                    {{ auth()->user()->hasRole('direksi') ? '🏛 Persetujuan Final Direksi' : '✅ Review Kepala Bagian' }}
                </h3>
            </div>
            <form wire:submit.prevent="simpanApproval" class="px-6 py-4 space-y-4">
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 cursor-pointer"><input type="radio" wire:model="keputusan"
                            value="disetujui" class="text-green-600"><span
                            class="text-sm text-green-700 font-semibold">✅ Setujui</span></label>
                    <label class="flex items-center gap-2 cursor-pointer"><input type="radio" wire:model="keputusan"
                            value="ditolak" class="text-red-500"><span class="text-sm text-red-600 font-semibold">❌
                            Kembalikan</span></label>
                </div>
                @if ($keputusan === 'disetujui' && auth()->user()->hasRole('direksi'))
                    <div class="p-3 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-xs text-red-800 font-semibold">⚠ Setelah disetujui, status semua arsip di daftar
                            ini akan berubah menjadi MUSNAH setelah pelaksanaan.</p>
                    </div>
                @endif
                <div><label class="form-label">Catatan</label>
                    <textarea wire:model="catatanApproval" rows="2" class="form-input resize-none" placeholder="Opsional"></textarea>
                </div>
                <div class="flex justify-end gap-2"><button type="button" wire:click="$set('showApproval',false)"
                        class="btn-secondary">Batal</button><button type="submit" class="btn-primary"
                        wire:loading.attr="disabled">Simpan</button></div>
            </form>
        </div>
    </div>

    {{-- Modal: Pelaksanaan --}}
    <div x-data="{ open: @entangle('showPelaksanaan') }" x-show="open" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-md" x-transition>
            <div class="px-6 py-4 border-b">
                <h3 class="font-semibold text-gray-900">🗑 Catat Pelaksanaan Pemusnahan</h3>
                <p class="text-xs text-gray-500 mt-0.5">Berita Acara akan dibuat otomatis setelah disimpan</p>
            </div>
            <form wire:submit.prevent="simpanPelaksanaan" class="px-6 py-4 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="form-label">Tanggal Pelaksanaan <span
                                class="text-red-500">*</span></label><input wire:model="tanggal_pelaksanaan"
                            type="date" class="form-input">
                        @error('tanggal_pelaksanaan')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="form-label">Metode Pemusnahan <span class="text-red-500">*</span></label>
                        <select wire:model="metode_pemusnahan" class="form-input">
                            @foreach (['shredding' => '🗄 Shredding (Mesin Cacah)', 'pulping' => '♻ Pulping (Bubur Kertas)', 'pembakaran' => '🔥 Pembakaran', 'secure_delete' => '💻 Secure Delete', 'degaussing' => '🧲 Degaussing', 'hancur_fisik' => '🔨 Penghancuran Fisik'] as $v => $l)
                                <option value="{{ $v }}">{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div><label class="form-label">Lokasi Pelaksanaan <span class="text-red-500">*</span></label><input
                        wire:model="lokasi_pelaksanaan" type="text" class="form-input"
                        placeholder="Contoh: Kantor Pusat BPRS HIK, Cileunyi">
                    @error('lokasi_pelaksanaan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div><label class="form-label">Keterangan Tambahan</label>
                    <textarea wire:model="keterangan_ba" rows="2" class="form-input resize-none" placeholder="Opsional"></textarea>
                </div>
                <div class="flex justify-end gap-2"><button type="button" wire:click="$set('showPelaksanaan',false)"
                        class="btn-secondary">Batal</button><button type="submit" class="btn-danger"
                        wire:loading.attr="disabled"><span wire:loading.remove>🗑 Simpan & Buat BA</span><span
                            wire:loading>Memproses...</span></button></div>
            </form>
        </div>
    </div>

    <a href="{{ route('arsip.pemusnahan.index') }}" class="btn-secondary">← Kembali</a>
</div>
