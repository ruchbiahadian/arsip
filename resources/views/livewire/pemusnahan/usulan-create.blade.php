{{-- ─── USULAN CREATE ──────────────────────────────────────────────── --}}
{{-- resources/views/livewire/pemusnahan/usulan-create.blade.php --}}
@section('title', 'Buat Usulan Pemusnahan')
@section('page-title', 'Buat Usulan Pemusnahan')
@section('page-subtitle', 'M7 — Pilih arsip yang akan dimusnahkan dari daftar status "Menunggu Musnah"')

<div class="space-y-4">
    @include('components.flash')

    {{-- Filter --}}
    <div class="card p-3 flex flex-wrap gap-2 items-center">
        <div class="relative flex-1 min-w-48">
            <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input wire:model.live.debounce.300ms="search" placeholder="Cari kode arsip atau judul..."
                class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500">
        </div>
        <select wire:model.live="filterFungsi" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
            <option value="">Semua Fungsi</option>
            @foreach ($fungsiList as $f)
                <option value="{{ $f->id }}">{{ $f->kode }} — {{ $f->nama }}</option>
            @endforeach
        </select>
        <select wire:model.live="filterCabang" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
            <option value="">Semua Cabang</option>
            @foreach ($cabangList as $c)
                <option value="{{ $c->id }}">{{ $c->kode }} — {{ $c->nama }}</option>
            @endforeach
        </select>
        @if (count($arsipDipilih) > 0)
            <button wire:click="batalPilihSemua" class="btn-secondary text-xs">Batal Pilih Semua</button>
        @else
            <button wire:click="pilihSemua" class="btn-secondary text-xs">Pilih Semua</button>
        @endif
    </div>

    {{-- Info pilihan --}}
    @if (count($arsipDipilih) > 0)
        <div class="flex items-center justify-between p-3 bg-red-50 border border-red-200 rounded-xl">
            <div class="flex items-center gap-2 text-sm text-red-800">
                <span class="font-bold text-lg">🗑</span>
                <span><strong>{{ count($arsipDipilih) }}</strong> arsip dipilih untuk diusulkan musnah</span>
            </div>
            <div class="flex gap-2 items-center">
                <div class="max-w-48">
                    <input wire:model="deskripsi" type="text"
                        class="text-xs border border-red-300 rounded-lg px-3 py-1.5 w-full"
                        placeholder="Deskripsi usulan (opsional)">
                </div>
                <button wire:click="save" class="btn-danger text-sm flex items-center gap-2"
                    wire:loading.attr="disabled">
                    <span wire:loading.remove>🗑 Buat Usulan</span>
                    <span wire:loading>Membuat...</span>
                </button>
            </div>
        </div>
    @endif

    {{-- Hint --}}
    @if (count($arsipDipilih) === 0)
        <p class="text-xs text-gray-500 flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Centang baris arsip untuk memilih, lalu klik "Buat Usulan". Status arsip harus "Menunggu Musnah" (ditetapkan
            dari penilaian retensi M4).
        </p>
    @endif

    {{-- Table --}}
    <div class="card overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b">
                    <th class="w-10 px-4 py-3"><input type="checkbox" class="rounded border-gray-300" disabled></th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Kode Arsip</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Judul</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">
                        Sub-Fungsi</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-20">Cabang</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Akhir Retensi
                    </th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Metode Usulan
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($arsipList as $arsip)
                    @php $dipilih = in_array($arsip->id,$arsipDipilih); @endphp
                    <tr class="cursor-pointer transition-colors {{ $dipilih ? 'bg-red-50' : 'hover:bg-red-50/30' }}"
                        wire:click="togglePilih({{ $arsip->id }})">
                        <td class="px-4 py-3 text-center"><input type="checkbox"
                                class="rounded border-gray-300 text-red-600 pointer-events-none"
                                {{ $dipilih ? 'checked' : '' }}></td>
                        <td class="px-4 py-3 font-mono text-xs font-bold text-red-600">{{ $arsip->kode_arsip }}</td>
                        <td class="px-4 py-3 max-w-xs">
                            <p class="truncate font-medium text-gray-900 text-sm">{{ $arsip->judul }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-500 hidden md:table-cell">
                            {{ $arsip->kodeSubFungsi?->kode }}</td>
                        <td class="px-4 py-3 text-center font-mono font-bold text-gray-600">
                            {{ $arsip->kodeCabang?->kode }}</td>
                        <td class="px-4 py-3 text-center text-xs text-red-600 font-semibold">
                            {{ $arsip->akhir_retensi_inaktif?->format('m/Y') ?? '—' }}</td>
                        <td class="px-4 py-3 text-center" wire:click.stop>
                            @if ($dipilih)
                                <select wire:model="metode.{{ $arsip->id }}"
                                    class="text-xs border border-gray-300 rounded px-2 py-1 w-28">
                                    @foreach (['shredding' => '🗄 Shredding', 'pulping' => '♻ Pulping', 'pembakaran' => '🔥 Bakar', 'secure_delete' => '💻 Secure Del', 'degaussing' => '🧲 Degaussing', 'hancur_fisik' => '🔨 Fisik'] as $v => $l)
                                        <option value="{{ $v }}">{{ $l }}</option>
                                    @endforeach
                                </select>
                            @else
                                <span class="text-xs text-gray-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-gray-400">
                            <p class="text-2xl mb-2">✅</p>
                            <p class="font-medium">Tidak ada arsip dengan status "Menunggu Musnah"</p>
                            <p class="text-xs mt-1">Arsip akan muncul di sini setelah penilaian retensi (M4) selesai
                                dengan rekomendasi Musnah dan disetujui Direksi.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if ($arsipList->hasPages())
            <div class="px-4 py-3 border-t bg-gray-50 flex items-center justify-between">
                <p class="text-xs text-gray-500">{{ $arsipList->total() }} arsip menunggu musnah</p>
                {{ $arsipList->links() }}
            </div>
        @endif
    </div>
    <a href="{{ route('arsip.pemusnahan.index') }}" class="btn-secondary">← Kembali</a>
</div>
