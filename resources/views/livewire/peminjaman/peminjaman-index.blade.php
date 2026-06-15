@section('title', 'Peminjaman Arsip')
@section('page-title', 'Peminjaman & Pengembalian Arsip')
@section('page-subtitle', 'M5 — Form PA-01 digital sesuai SOP Peminjaman dan Pengembalian Arsip')

<div class="space-y-4">
    @include('components.flash')

    {{-- Stats --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="card p-4 border-l-4 border-orange-400">
            <p class="text-2xl font-bold text-orange-600">{{ $stats['aktif'] }}</p>
            <p class="text-sm text-gray-500 mt-0.5">Sedang Dipinjam</p>
        </div>
        <div class="card p-4 border-l-4 border-red-500">
            <p class="text-2xl font-bold text-red-600">{{ $stats['terlambat'] }}</p>
            <p class="text-sm text-gray-500 mt-0.5">Terlambat Dikembalikan</p>
            @if ($stats['terlambat'] > 0)
                <p class="text-xs text-red-500 mt-1">⚠ Perlu tindak lanjut segera</p>
            @endif
        </div>
        <div class="card p-4 border-l-4 border-yellow-400">
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['hari_ini'] }}</p>
            <p class="text-sm text-gray-500 mt-0.5">Jatuh Tempo Hari Ini</p>
            @if ($stats['hari_ini'] > 0)
                <p class="text-xs text-yellow-600 mt-1">⏰ Kirim pengingat</p>
            @endif
        </div>
    </div>

    {{-- Tabs + Filter --}}
    <div class="flex flex-wrap gap-2 items-center">
        <div class="flex rounded-lg border border-gray-300 overflow-hidden text-sm">
            @foreach (['aktif' => '⚡ Aktif', 'terlambat' => '⚠ Terlambat', 'semua' => 'Semua'] as $v => $l)
                <button wire:click="$set('tab','{{ $v }}')"
                    class="px-4 py-2 transition-colors {{ $tab === $v ? 'text-white font-semibold' : 'bg-white text-gray-600 hover:bg-gray-50' }}"
                    style="{{ $tab === $v ? 'background:#1A3A5C' : '' }}">{{ $l }}</button>
            @endforeach
        </div>
        <div class="relative flex-1 min-w-48">
            <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input wire:model.live.debounce.300ms="search" placeholder="Cari no. PA-01, peminjam, atau kode arsip..."
                class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500">
        </div>
        <select wire:model.live="filterJenis" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
            <option value="">Semua Jenis</option>
            <option value="fisik">Fisik</option>
            <option value="digital">Digital</option>
            <option value="keduanya">Keduanya</option>
        </select>
        <input wire:model.live="dateFrom" type="date" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
        <div class="ml-auto">
            @can('peminjaman.create')
                <a href="{{ route('arsip.peminjaman.create') }}" class="btn-primary flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Catat Peminjaman Baru
                </a>
            @endcan
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">No. PA-01</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Arsip</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Peminjam</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Jenis</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Tgl Pinjam
                        </th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Wajib
                            Kembali</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Status</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($items as $item)
                        @php
                            $isOverdue = $item->status === 'dipinjam' && now()->isAfter($item->tanggal_wajib_kembali);
                            $sisa = $item->sisa_hari;
                            $sc = match ($item->status) {
                                'dikembalikan' => 'bg-green-100 text-green-700',
                                'terlambat' => 'bg-red-100 text-red-700',
                                'hilang' => 'bg-purple-100 text-purple-700',
                                default => $isOverdue
                                    ? 'bg-red-100 text-red-700'
                                    : ($sisa <= 1
                                        ? 'bg-yellow-100 text-yellow-700'
                                        : 'bg-orange-100 text-orange-700'),
                            };
                            $statusLabel =
                                $item->status === 'dikembalikan'
                                    ? '✅ Dikembalikan'
                                    : ($item->status === 'terlambat' || $isOverdue
                                        ? '⚠ Terlambat ' . abs($sisa) . ' hari'
                                        : ($sisa === 0
                                            ? '⏰ Jatuh Tempo Hari Ini'
                                            : ($sisa <= 1
                                                ? '⏰ Besok'
                                                : '📤 Dipinjam')));
                        @endphp
                        <tr class="hover:bg-gray-50 {{ $isOverdue ? 'bg-red-50/20' : '' }}">
                            <td class="px-4 py-3 font-mono text-xs font-bold text-teal-700">{{ $item->no_pa }}</td>
                            <td class="px-4 py-3 max-w-xs">
                                <p class="font-mono text-xs font-bold text-navy-900" style="color:#1A3A5C">
                                    {{ $item->arsip?->kode_arsip }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $item->arsip?->judul }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-gray-900 text-sm">{{ $item->nama_peminjam }}</p>
                                <p class="text-xs text-gray-400">{{ $item->unit_kerja_peminjam }}</p>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @php
                                    $jc = match ($item->jenis_akses) {
                                        'fisik' => 'bg-gray-100 text-gray-600',
                                        'digital' => 'bg-blue-100 text-blue-700',
                                        default => 'bg-teal-100 text-teal-700',
                                    };
                                @endphp
                                <span
                                    class="badge {{ $jc }} text-xs">{{ ucfirst($item->jenis_akses) }}</span>
                            </td>
                            <td class="px-4 py-3 text-center text-xs text-gray-600">
                                {{ $item->tanggal_pinjam?->format('d/m/Y') }}</td>
                            <td
                                class="px-4 py-3 text-center text-xs {{ $isOverdue ? 'text-red-600 font-bold' : 'text-gray-600' }}">
                                {{ $item->tanggal_wajib_kembali?->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 text-center"><span
                                    class="badge {{ $sc }} text-xs">{{ $statusLabel }}</span></td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('arsip.peminjaman.detail', $item->id) }}"
                                    class="text-teal-600 hover:text-teal-800 text-xs font-medium px-2 py-1 rounded hover:bg-teal-50">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-gray-400">
                                <p class="font-medium">Tidak ada data peminjaman</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($items->hasPages())
            <div class="px-4 py-3 border-t bg-gray-50 flex items-center justify-between">
                <p class="text-xs text-gray-500">{{ $items->total() }} peminjaman</p>{{ $items->links() }}
            </div>
        @endif
    </div>
</div>
