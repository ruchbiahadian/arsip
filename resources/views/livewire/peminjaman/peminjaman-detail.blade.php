@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman Arsip')
@section('page-subtitle', 'PA-01 — Pengembalian dan perpanjangan peminjaman')

<div class="max-w-4xl space-y-5">
    @include('components.flash')

    @php
        $p = $peminjaman;
        $isOverdue = $p->status === 'dipinjam' && now()->isAfter($p->tanggal_wajib_kembali);
        $sisa = $p->sisa_hari;
    @endphp

    {{-- Header --}}
    <div class="card p-5 flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
        <div>
            <div class="flex items-center gap-3 mb-1">
                <span class="font-mono font-bold text-xl text-teal-700">{{ $p->no_pa }}</span>
                @php
                    $sc = match (true) {
                        $p->status === 'dikembalikan' => 'bg-green-100 text-green-700',
                        $p->status === 'hilang' => 'bg-purple-100 text-purple-700',
                        $isOverdue => 'bg-red-100 text-red-700',
                        $sisa === 0 => 'bg-yellow-100 text-yellow-700',
                        $sisa <= 1 => 'bg-yellow-100 text-yellow-700',
                        default => 'bg-orange-100 text-orange-700',
                    };
                    $slabel = match (true) {
                        $p->status === 'dikembalikan' => '✅ Dikembalikan',
                        $isOverdue => '⚠ Terlambat ' . abs($sisa) . ' hari',
                        $sisa === 0 => '⏰ Jatuh Tempo Hari Ini',
                        default => '📤 Dipinjam',
                    };
                @endphp
                <span class="badge {{ $sc }} text-sm">{{ $slabel }}</span>
            </div>
            <p class="text-sm text-gray-600">Dipinjam: {{ $p->tanggal_pinjam?->isoFormat('D MMM Y') }} · Wajib kembali:
                <strong
                    class="{{ $isOverdue ? 'text-red-600' : '' }}">{{ $p->tanggal_wajib_kembali?->isoFormat('D MMM Y') }}</strong>
            </p>
        </div>
        <div class="flex gap-2 flex-wrap">
            @if (in_array($p->status, ['dipinjam', 'terlambat']))
                @can('peminjaman.create')
                    <button wire:click="openKembali" class="btn-primary text-sm">📦 Catat Pengembalian</button>
                @endcan
                @can('peminjaman.approve')
                    <button wire:click="openPerpanjang" class="btn-secondary text-sm">🔄 Ajukan Perpanjangan</button>
                @endcan
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 space-y-5">

            {{-- Arsip info --}}
            <div class="card p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-3 border-b pb-2">Arsip yang Dipinjam</h3>
                <dl class="grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <dt class="text-xs text-gray-500 mb-0.5">Kode Arsip</dt>
                        <dd class="font-mono font-bold text-teal-700">{{ $p->arsip?->kode_arsip }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 mb-0.5">Judul</dt>
                        <dd class="font-medium">{{ $p->arsip?->judul }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 mb-0.5">Kerahasiaan</dt>
                        <dd><span class="badge bg-gray-100 text-gray-600">{{ $p->arsip?->tingkatKerahasiaan?->kode }} —
                                {{ $p->arsip?->tingkatKerahasiaan?->nama }}</span></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 mb-0.5">Jenis Akses</dt>
                        <dd>{{ ucfirst($p->jenis_akses) }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Peminjam --}}
            <div class="card p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-3 border-b pb-2">Data Peminjam</h3>
                <dl class="grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <dt class="text-xs text-gray-500 mb-0.5">Nama</dt>
                        <dd class="font-semibold">{{ $p->nama_peminjam }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 mb-0.5">Jabatan</dt>
                        <dd>{{ $p->jabatan_peminjam ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 mb-0.5">NIK</dt>
                        <dd class="font-mono text-xs">{{ $p->nik_peminjam ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 mb-0.5">Unit Kerja</dt>
                        <dd>{{ $p->unit_kerja_peminjam ?? '—' }}</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-xs text-gray-500 mb-0.5">Keperluan</dt>
                        <dd class="text-gray-700">{{ $p->keperluan ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Pengembalian (jika sudah kembali) --}}
            @if ($p->status === 'dikembalikan')
                <div class="card p-5 border-l-4 border-green-500">
                    <h3 class="text-sm font-semibold text-green-700 mb-3">✅ Arsip Telah Dikembalikan</h3>
                    <dl class="grid grid-cols-2 gap-3 text-sm">
                        <div>
                            <dt class="text-xs text-gray-500 mb-0.5">Tanggal Kembali</dt>
                            <dd class="font-semibold">{{ $p->tanggal_kembali_aktual?->isoFormat('D MMM Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 mb-0.5">Kondisi</dt>
                            @php
                                $kc = match ($p->kondisi_kembali) {
                                    'sesuai' => 'bg-green-100 text-green-700',
                                    'tidak_lengkap' => 'bg-orange-100 text-orange-700',
                                    'rusak' => 'bg-red-100 text-red-600',
                                    default => 'bg-gray-100',
                                };
                            @endphp
                            <dd><span
                                    class="badge {{ $kc }}">{{ ucfirst(str_replace('_', ' ', $p->kondisi_kembali ?? '—')) }}</span>
                            </dd>
                        </div>
                        @if ($p->keterangan_kerusakan)
                            <div class="col-span-2">
                                <dt class="text-xs text-gray-500 mb-0.5">Keterangan</dt>
                                <dd class="text-gray-700 italic text-xs">{{ $p->keterangan_kerusakan }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            @endif

            {{-- Riwayat perpanjangan --}}
            @if ($p->perpanjangan->count() > 0)
                <div class="card overflow-hidden">
                    <div class="px-5 py-3 border-b bg-gray-50">
                        <h3 class="text-sm font-semibold text-gray-700">Riwayat Perpanjangan</h3>
                    </div>
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="bg-gray-50 border-b">
                                <th class="text-left px-4 py-2">Tgl Pengajuan</th>
                                <th class="text-left px-4 py-2">Tgl Baru Kembali</th>
                                <th class="text-left px-4 py-2">Alasan</th>
                                <th class="text-center px-4 py-2 w-24">Status</th>
                                <th class="text-right px-4 py-2 w-24">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach ($p->perpanjangan as $perp)
                                @php
                                    $ps = match ($perp->status) {
                                        'disetujui' => 'bg-green-100 text-green-700',
                                        'ditolak' => 'bg-red-100 text-red-600',
                                        default => 'bg-yellow-100 text-yellow-700',
                                    };
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2">{{ $perp->tanggal_pengajuan?->format('d/m/Y') }}</td>
                                    <td class="px-4 py-2 font-semibold">
                                        {{ $perp->tanggal_baru_kembali?->format('d/m/Y') }}</td>
                                    <td class="px-4 py-2 text-gray-500 max-w-32 truncate">{{ $perp->alasan }}</td>
                                    <td class="px-4 py-2 text-center"><span
                                            class="badge {{ $ps }}">{{ ucfirst($perp->status) }}</span></td>
                                    <td class="px-4 py-2 text-right">
                                        @if ($perp->status === 'menunggu')
                                            @can('peminjaman.approve')
                                                <button wire:click="openApprovalPerp({{ $perp->id }})"
                                                    class="text-blue-500 hover:text-blue-700 text-xs font-medium px-1 py-0.5 rounded">Putuskan</button>
                                            @endcan
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>

        {{-- Kolom kanan: timeline --}}
        <div class="space-y-5">
            <div class="card p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-4 border-b pb-2">Timeline</h3>
                <div class="space-y-4">
                    @foreach ([['📋', 'Peminjaman dicatat', $p->tanggal_pinjam?->isoFormat('D MMM Y'), 'green'], ['📅', 'Wajib dikembalikan', $p->tanggal_wajib_kembali?->isoFormat('D MMM Y'), $isOverdue ? 'red' : 'orange'], ['📦', 'Tanggal kembali aktual', $p->tanggal_kembali_aktual ? $p->tanggal_kembali_aktual->isoFormat('D MMM Y') : 'Belum dikembalikan', $p->tanggal_kembali_aktual ? 'green' : 'gray']] as [$ic, $lbl, $tgl, $col])
                        <div class="flex gap-3">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 text-sm"
                                style="background:{{ $col === 'green' ? '#d1fae5' : ($col === 'red' ? '#fee2e2' : ($col === 'orange' ? '#fef3c7' : '#f3f4f6')) }}">
                                {{ $ic }}</div>
                            <div>
                                <p class="text-xs font-medium text-gray-700">{{ $lbl }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $tgl }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Modal: Pengembalian --}}
    <div x-data="{ open: @entangle('showKembali') }" x-show="open" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-md" x-transition>
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="font-semibold text-gray-900">📦 Catat Pengembalian Arsip</h3><button
                    wire:click="$set('showKembali',false)" class="text-gray-400 hover:text-gray-600"><svg
                        class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" />
                    </svg></button>
            </div>
            <form wire:submit.prevent="simpanKembali" class="px-6 py-4 space-y-4">
                <div>
                    <label class="form-label">Kondisi Arsip Dikembalikan <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 gap-2 mt-1">
                        @foreach (['sesuai' => ['✅', 'Baik & Lengkap', 'border-green-300 bg-green-50'], 'tidak_lengkap' => ['📋', 'Tidak Lengkap', 'border-orange-300 bg-orange-50'], 'rusak' => ['💔', 'Rusak', 'border-red-300 bg-red-50'], 'hilang' => ['❌', 'Hilang', 'border-purple-300 bg-purple-50']] as $v => [$ic, $l, $cls])
                            <label
                                class="cursor-pointer p-2 rounded-lg border-2 flex items-center gap-1.5 transition-all {{ $kondisi_kembali === $v ? $cls : 'border-gray-200' }}">
                                <input type="radio" wire:model.live="kondisi_kembali" value="{{ $v }}"
                                    class="sr-only">
                                <span>{{ $ic }}</span><span
                                    class="text-xs font-medium">{{ $l }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                @if ($kondisi_kembali !== 'sesuai')
                    <div><label class="form-label">Keterangan Kerusakan / Kekurangan</label>
                        <textarea wire:model="keterangan_kerusakan" rows="2" class="form-input resize-none"
                            placeholder="Jelaskan kondisi yang tidak sesuai..."></textarea>
                    </div>
                @endif
                <div class="flex justify-end gap-2 pt-2"><button type="button"
                        wire:click="$set('showKembali',false)" class="btn-secondary">Batal</button><button
                        type="submit" class="btn-primary" wire:loading.attr="disabled"><span
                            wire:loading.remove>Simpan Pengembalian</span><span
                            wire:loading>Menyimpan...</span></button></div>
            </form>
        </div>
    </div>

    {{-- Modal: Perpanjangan --}}
    <div x-data="{ open: @entangle('showPerpanjang') }" x-show="open" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-md" x-transition>
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="font-semibold text-gray-900">🔄 Ajukan Perpanjangan Peminjaman</h3><button
                    wire:click="$set('showPerpanjang',false)" class="text-gray-400 hover:text-gray-600"><svg
                        class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" />
                    </svg></button>
            </div>
            <form wire:submit.prevent="ajukanPerpanjangan" class="px-6 py-4 space-y-4">
                <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-xs text-yellow-800">⚠ Perpanjangan hanya dapat dilakukan <strong>1 kali</strong>.
                        Pastikan tanggal yang dipilih memadai.</p>
                </div>
                <div><label class="form-label">Tanggal Baru Wajib Kembali <span
                            class="text-red-500">*</span></label><input wire:model="tanggal_baru_kembali"
                        type="date" class="form-input">
                    @error('tanggal_baru_kembali')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div><label class="form-label">Alasan Perpanjangan <span class="text-red-500">*</span></label>
                    <textarea wire:model="alasan_perpanjang" rows="2" class="form-input resize-none"
                        placeholder="Jelaskan alasan perpanjangan (min. 10 karakter)..."></textarea>
                    @error('alasan_perpanjang')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end gap-2"><button type="button" wire:click="$set('showPerpanjang',false)"
                        class="btn-secondary">Batal</button><button type="submit" class="btn-primary"
                        wire:loading.attr="disabled"><span wire:loading.remove>Ajukan Perpanjangan</span><span
                            wire:loading>Mengajukan...</span></button></div>
            </form>
        </div>
    </div>

    {{-- Modal: Approval perpanjangan --}}
    <div x-data="{ open: @entangle('showApprovalPerpanjang') }" x-show="open" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-sm" x-transition>
            <div class="px-6 py-4 border-b">
                <h3 class="font-semibold text-gray-900">Keputusan Perpanjangan</h3>
            </div>
            <form wire:submit.prevent="putuskanPerpanjangan" class="px-6 py-4 space-y-4">
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 cursor-pointer"><input type="radio"
                            wire:model="keputusanPerpanjangan" value="disetujui" class="text-green-600"><span
                            class="text-sm text-green-700 font-semibold">✅ Setujui</span></label>
                    <label class="flex items-center gap-2 cursor-pointer"><input type="radio"
                            wire:model="keputusanPerpanjangan" value="ditolak" class="text-red-500"><span
                            class="text-sm text-red-600 font-semibold">❌ Tolak</span></label>
                </div>
                <div><label class="form-label">Catatan</label>
                    <textarea wire:model="catatanPerpanjangan" rows="2" class="form-input resize-none" placeholder="Opsional"></textarea>
                </div>
                <div class="flex justify-end gap-2"><button type="button"
                        wire:click="$set('showApprovalPerpanjang',false)" class="btn-secondary">Batal</button><button
                        type="submit" class="btn-primary">Simpan</button></div>
            </form>
        </div>
    </div>

    <a href="{{ route('arsip.peminjaman.index') }}" class="btn-secondary">← Kembali</a>
</div>
