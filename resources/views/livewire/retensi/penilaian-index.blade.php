@section('title', 'Daftar Penilaian Retensi')
@section('page-title', 'Daftar Penilaian Retensi')
@section('page-subtitle', 'M4 — Riwayat dan status seluruh penilaian retensi arsip')

<div class="space-y-4">
    @include('components.flash')

    <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
        <div class="flex gap-2 flex-1">
            <div class="relative max-w-xs flex-1">
                <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input wire:model.live.debounce.300ms="search" placeholder="Cari no. penilaian..."
                    class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500">
            </div>
            <select wire:model.live="filterStatus" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
                <option value="">Semua Status</option>
                <option value="draft">Draft</option>
                <option value="proses">Proses Review</option>
                <option value="selesai">Selesai</option>
            </select>
        </div>
        <a href="{{ route('arsip.retensi.index') }}" class="btn-secondary text-sm flex items-center gap-2">
            ← Kembali ke Dashboard
        </a>
    </div>

    <div class="card overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b">
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">No. Penilaian</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">
                        Tanggal</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">
                        Deskripsi</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Jumlah Arsip
                    </th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Status</th>
                    <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($items as $item)
                    @php
                        $sc = match ($item->status) {
                            'selesai' => 'bg-green-100 text-green-700',
                            'proses' => 'bg-blue-100 text-blue-700',
                            default => 'bg-yellow-100 text-yellow-700',
                        };
                        $icon = match ($item->status) {
                            'selesai' => '✅',
                            'proses' => '🔄',
                            default => '📝',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono text-sm font-bold text-teal-700">{{ $item->no_penilaian }}</td>
                        <td class="px-4 py-3 text-gray-600 text-xs hidden md:table-cell">
                            {{ $item->tanggal_penilaian?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-gray-600 text-xs hidden md:table-cell max-w-48 truncate">
                            {{ $item->deskripsi ?? '—' }}</td>
                        <td class="px-4 py-3 text-center"><span
                                class="badge bg-blue-100 text-blue-700">{{ $item->detail_count }}</span></td>
                        <td class="px-4 py-3 text-center"><span class="badge {{ $sc }}">{{ $icon }}
                                {{ ucfirst($item->status) }}</span></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('arsip.retensi.penilaian.detail', $item->id) }}"
                                class="text-teal-600 hover:text-teal-800 text-xs font-medium px-2 py-1 rounded hover:bg-teal-50">
                                {{ $item->status === 'draft' ? 'Isi Penilaian' : 'Lihat Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-400">
                            <p class="font-medium">Belum ada penilaian retensi</p>
                            <p class="text-xs mt-1">Buat penilaian baru dari <a
                                    href="{{ route('arsip.retensi.index') }}"
                                    class="text-teal-600 hover:underline">Dashboard Retensi</a></p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if ($items->hasPages())
            <div class="px-4 py-3 border-t bg-gray-50">{{ $items->links() }}</div>
        @endif
    </div>
</div>
