{{-- ─── USULAN INDEX ─────────────────────────────────────────────── --}}
{{-- resources/views/livewire/pemusnahan/usulan-index.blade.php --}}
@section('title', 'Pemusnahan Arsip')
@section('page-title', 'Pemusnahan Arsip')
@section('page-subtitle', 'M7 — Usulan, workflow persetujuan, dan Berita Acara Pemusnahan')

<div class="space-y-4">
    @include('components.flash')

    {{-- Stats --}}
    <div class="grid grid-cols-4 gap-4">
        <div class="card p-4 border-l-4 border-red-400">
            <p class="text-2xl font-bold text-red-600">{{ $stats['menunggu_musnah'] }}</p>
            <p class="text-sm text-gray-500 mt-0.5">Arsip Menunggu Musnah</p>
            @if ($stats['menunggu_musnah'] > 0)
                <a href="{{ route('arsip.pemusnahan.buat') }}"
                    class="text-xs text-red-600 hover:underline mt-1 block">Buat usulan →</a>
            @endif
        </div>
        <div class="card p-4 border-l-4 border-yellow-400">
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['draft'] }}</p>
            <p class="text-sm text-gray-500 mt-0.5">Usulan Draft</p>
        </div>
        <div class="card p-4 border-l-4 border-blue-400">
            <p class="text-2xl font-bold text-blue-600">{{ $stats['diajukan'] }}</p>
            <p class="text-sm text-gray-500 mt-0.5">Sedang Diproses</p>
        </div>
        <div class="card p-4 border-l-4 border-green-500">
            <p class="text-2xl font-bold text-green-600">{{ $stats['terlaksana'] }}</p>
            <p class="text-sm text-gray-500 mt-0.5">Sudah Terlaksana</p>
        </div>
    </div>

    {{-- Filter + tombol --}}
    <div class="flex flex-wrap gap-2 items-center">
        <div class="relative flex-1 min-w-48">
            <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input wire:model.live.debounce.300ms="search" placeholder="Cari nomor usulan..."
                class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500">
        </div>
        <select wire:model.live="filterStatus" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
            <option value="">Semua Status</option>
            @foreach (['draft' => 'Draft', 'diajukan' => 'Diajukan', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'terlaksana' => 'Terlaksana'] as $v => $l)
                <option value="{{ $v }}">{{ $l }}</option>
            @endforeach
        </select>
        <div class="ml-auto">
            @can('pemusnahan.create')
                <a href="{{ route('arsip.pemusnahan.buat') }}" class="btn-primary flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat Usulan Pemusnahan
                </a>
            @endcan
        </div>
    </div>

    <div class="card overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b">
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">No. Usulan</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">
                        Tanggal</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">
                        Deskripsi</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Jumlah</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Status</th>
                    <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($items as $item)
                    @php
                        $sc = match ($item->status) {
                            'terlaksana' => 'bg-green-100 text-green-700',
                            'disetujui' => 'bg-teal-100 text-teal-700',
                            'diajukan' => 'bg-blue-100 text-blue-700',
                            'ditolak' => 'bg-red-100 text-red-600',
                            default => 'bg-yellow-100 text-yellow-700',
                        };
                        $icon = match ($item->status) {
                            'terlaksana' => '✅',
                            'disetujui' => '🔓',
                            'diajukan' => '🔄',
                            'ditolak' => '❌',
                            default => '📝',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono text-sm font-bold text-red-600">{{ $item->no_usulan }}</td>
                        <td class="px-4 py-3 text-xs text-gray-600 hidden md:table-cell">
                            {{ $item->tanggal_usulan?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-xs text-gray-500 max-w-xs truncate hidden md:table-cell">
                            {{ $item->deskripsi ?? '—' }}</td>
                        <td class="px-4 py-3 text-center"><span
                                class="badge bg-red-100 text-red-700 font-bold">{{ $item->detail_count }}</span></td>
                        <td class="px-4 py-3 text-center"><span class="badge {{ $sc }}">{{ $icon }}
                                {{ ucfirst($item->status) }}</span></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('arsip.pemusnahan.detail', $item->id) }}"
                                class="text-teal-600 hover:text-teal-800 text-xs font-medium px-2 py-1 rounded hover:bg-teal-50">
                                {{ $item->status === 'draft' ? 'Proses' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-400">
                            <p class="text-xl mb-2">🗑</p>
                            <p class="font-medium">Belum ada usulan pemusnahan</p>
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
