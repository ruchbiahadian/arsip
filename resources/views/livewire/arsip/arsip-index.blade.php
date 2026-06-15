@section('title', 'Daftar Arsip')
@section('page-title', 'Register Arsip')
@section('page-subtitle', 'Daftar Klasifikasi dan Pengkodean Arsip — M1 sesuai SOP Klasifikasi')

<div class="space-y-4">
    @include('components.flash')

    {{-- Stats bar --}}
    <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">
        @foreach ([
        ['Total', 'total', $arsipList->total(), 'bg-navy-900 text-white', '#1A3A5C'],
        ['Aktif', 'aktif', \App\Models\Arsip::where('status', 'aktif')->count(), 'bg-green-600 text-white', ''],
        ['Inaktif', 'inaktif', \App\Models\Arsip::where('status', 'inaktif')->count(), 'bg-teal-700 text-white', ''],
        ['Dipinjam', 'dipinjam', \App\Models\Arsip::where('status', 'dipinjam')->count(), 'bg-orange-500 text-white', ''],
        [
            '⚠ Retensi',
            'melewati',
            \App\Models\Arsip::whereNotNull('akhir_retensi_inaktif')->whereDate('akhir_retensi_inaktif', '<', now())->whereNotIn('status', ['musnah', 'permanen'])->count(),
            'bg-red-600 text-white',
            '',
        ],
        [
            '⏰ Mendekati',
            'mendekati',
            \App\Models\Arsip::whereNotNull('akhir_retensi_inaktif')->whereDate('akhir_retensi_inaktif', '<=', now()->addMonths(6))->whereDate('akhir_retensi_inaktif', '>=', now())->whereNotIn('status', ['musnah', 'permanen'])->count(),
            'bg-orange-600 text-white',
            '',
        ],
    ] as [$lbl, $key, $val, $cls, $bg])
            <div class="rounded-xl p-3 text-center {{ $cls }}"
                @if ($bg) style="background:{{ $bg }}" @endif>
                <p class="text-lg font-bold">{{ $val }}</p>
                <p class="text-xs opacity-80 leading-tight">{{ $lbl }}</p>
            </div>
        @endforeach
    </div>

    {{-- Filter & Search bar --}}
    <div class="card p-3">
        <div class="flex flex-wrap gap-2 items-end">
            <div class="relative flex-1 min-w-48">
                <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input wire:model.live.debounce.400ms="search"
                    placeholder="Cari kode arsip, judul, no. register, nama nasabah..."
                    class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500 focus:border-transparent">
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
            <select wire:model.live="filterStatus" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
                <option value="">Semua Status</option>
                @foreach (['aktif' => 'Aktif', 'inaktif' => 'Inaktif', 'dipinjam' => 'Dipinjam', 'didigitalisasi' => 'Didigitalisasi', 'menunggu_musnah' => 'Menunggu Musnah', 'permanen' => 'Permanen'] as $v => $l)
                    <option value="{{ $v }}">{{ $l }}</option>
                @endforeach
            </select>
            <select wire:model.live="filterFlag" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
                <option value="">Semua Retensi</option>
                <option value="melewati_batas">⚠ Melewati Batas</option>
                <option value="mendekati_batas">⏰ Mendekati Batas</option>
            </select>
            <select wire:model.live="filterTahun" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
                <option value="">Semua Tahun</option>
                @foreach ($tahunList as $t)
                    <option value="{{ $t }}">{{ $t }}</option>
                @endforeach
            </select>
            @if ($search || $filterFungsi || $filterCabang || $filterStatus || $filterFlag || $filterTahun)
                <button wire:click="resetFilters"
                    class="text-xs text-gray-500 hover:text-gray-700 px-2 py-2 rounded-lg hover:bg-gray-100 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>Reset
                </button>
            @endif
            <div class="ml-auto flex gap-2">
                @can('arsip.create')
                    <a href="{{ route('arsip.create') }}" class="btn-primary flex items-center gap-2 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Daftarkan Arsip
                    </a>
                @endcan
                <a href="{{ route('arsip.fuka') }}" class="btn-secondary flex items-center gap-2 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Form FUKA
                </a>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="text-left px-3 py-3 text-xs font-semibold text-gray-500 uppercase">
                            <button wire:click="sortColumn('kode_arsip')"
                                class="flex items-center gap-1 hover:text-gray-700">
                                Kode Arsip
                                @if ($sortBy === 'kode_arsip')
                                    <span>{{ $sortDir === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </button>
                        </th>
                        <th class="text-left px-3 py-3 text-xs font-semibold text-gray-500 uppercase">Judul / Nasabah
                        </th>
                        <th
                            class="text-left px-3 py-3 text-xs font-semibold text-gray-500 uppercase hidden lg:table-cell">
                            Fungsi</th>
                        <th
                            class="text-left px-3 py-3 text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">
                            Cabang</th>
                        <th class="text-center px-3 py-3 text-xs font-semibold text-gray-500 uppercase w-20">Tahun</th>
                        <th class="text-center px-3 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Status</th>
                        <th
                            class="text-center px-3 py-3 text-xs font-semibold text-gray-500 uppercase w-28 hidden xl:table-cell">
                            Retensi</th>
                        <th class="text-right px-3 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($arsipList as $arsip)
                        @php
                            $statusCls = match ($arsip->status) {
                                'aktif' => 'bg-green-100 text-green-700',
                                'inaktif' => 'bg-gray-100 text-gray-600',
                                'dipinjam' => 'bg-orange-100 text-orange-700',
                                'didigitalisasi' => 'bg-blue-100 text-blue-700',
                                'menunggu_musnah' => 'bg-red-100 text-red-700',
                                'permanen' => 'bg-purple-100 text-purple-700',
                                default => 'bg-gray-100 text-gray-500',
                            };
                            $flagCls = match ($arsip->flag_retensi) {
                                'melewati_batas' => 'bg-red-100 text-red-700',
                                'mendekati_batas' => 'bg-orange-100 text-orange-700',
                                default => 'bg-green-50 text-green-600',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-3 py-3">
                                <div class="flex items-center gap-2">
                                    @if ($arsip->is_pembiayaan)
                                        <span class="w-2 h-2 rounded-full bg-purple-400 shrink-0"
                                            title="Pembiayaan Nasabah"></span>
                                    @else
                                        <span class="w-2 h-2 rounded-full bg-teal-400 shrink-0"
                                            title="Non-Pembiayaan"></span>
                                    @endif
                                    <span class="font-mono text-xs font-bold text-navy-900"
                                        style="color:#1A3A5C">{{ $arsip->kode_arsip }}</span>
                                </div>
                            </td>
                            <td class="px-3 py-3 max-w-xs">
                                <p class="font-medium text-gray-900 truncate text-sm">{{ $arsip->judul }}</p>
                                @if ($arsip->nama_nasabah)
                                    <p class="text-xs text-gray-400 truncate">{{ $arsip->nama_nasabah }}</p>
                                @endif
                            </td>
                            <td class="px-3 py-3 hidden lg:table-cell">
                                @if ($arsip->kodeSubFungsi)
                                    <p class="text-xs font-mono font-bold text-teal-700">
                                        {{ $arsip->kodeSubFungsi->kode }}</p>
                                    <p class="text-xs text-gray-400 truncate max-w-32">
                                        {{ $arsip->kodeSubFungsi->nama }}</p>
                                @else
                                    <span class="text-xs text-gray-400">Pembiayaan</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 hidden md:table-cell">
                                <span
                                    class="text-xs font-mono font-bold text-gray-700">{{ $arsip->kodeCabang->kode ?? '?' }}</span>
                            </td>
                            <td class="px-3 py-3 text-center text-sm text-gray-600">{{ $arsip->tahun_arsip }}</td>
                            <td class="px-3 py-3 text-center">
                                <span class="badge {{ $statusCls }} text-xs">{{ $arsip->status_label }}</span>
                            </td>
                            <td class="px-3 py-3 text-center hidden xl:table-cell">
                                @if ($arsip->akhir_retensi_inaktif)
                                    <div>
                                        <span class="badge {{ $flagCls }} text-xs">
                                            @if ($arsip->flag_retensi === 'melewati_batas')
                                                ⚠ Melewati
                                            @elseif($arsip->flag_retensi === 'mendekati_batas')
                                                ⏰ Mendekati
                                            @else
                                                ✅ Normal
                                            @endif
                                        </span>
                                        <p class="text-xs text-gray-400 mt-0.5">
                                            {{ $arsip->akhir_retensi_inaktif->format('M Y') }}</p>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('arsip.show', $arsip->id) }}"
                                        class="text-teal-600 hover:text-teal-800 text-xs font-medium px-2 py-1 rounded hover:bg-teal-50">Detail</a>
                                    @can('arsip.edit')
                                        <a href="{{ route('arsip.edit', $arsip->id) }}"
                                            class="text-blue-500 hover:text-blue-700 text-xs font-medium px-2 py-1 rounded hover:bg-blue-50">Edit</a>
                                    @endcan
                                    @can('arsip.delete')
                                        <button wire:click="confirmDelete({{ $arsip->id }})"
                                            class="text-red-400 hover:text-red-600 text-xs font-medium px-2 py-1 rounded hover:bg-red-50">Hapus</button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-16 text-center text-gray-400">
                                <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z" />
                                </svg>
                                <p class="font-medium text-gray-500">Tidak ada arsip ditemukan</p>
                                <p class="text-xs mt-1">
                                    {{ $search ? 'Coba ubah kata kunci pencarian' : 'Mulai dengan mendaftarkan arsip pertama' }}
                                </p>
                                @can('arsip.create')
                                    <a href="{{ route('arsip.create') }}"
                                        class="mt-3 inline-flex items-center gap-2 btn-primary text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v16m8-8H4" />
                                        </svg>
                                        Daftarkan Arsip Pertama
                                    </a>
                                @endcan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($arsipList->hasPages())
            <div class="px-4 py-3 border-t bg-gray-50 flex items-center justify-between">
                <p class="text-xs text-gray-500">Menampilkan
                    {{ $arsipList->firstItem() }}–{{ $arsipList->lastItem() }} dari {{ $arsipList->total() }} arsip
                </p>
                {{ $arsipList->links() }}
            </div>
        @endif
    </div>

    {{-- Legenda --}}
    <div class="flex flex-wrap gap-3 text-xs text-gray-500">
        <span class="flex items-center gap-1"><span
                class="w-2 h-2 rounded-full bg-teal-400"></span>Non-Pembiayaan</span>
        <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-purple-400"></span>Pembiayaan
            Nasabah</span>
        <span class="flex items-center gap-1"><span class="badge bg-red-100 text-red-700">⚠</span>Melewati batas
            retensi</span>
        <span class="flex items-center gap-1"><span class="badge bg-orange-100 text-orange-700">⏰</span>Mendekati
            batas retensi (≤6 bln)</span>
    </div>

    @include('components.delete-confirm')
</div>
