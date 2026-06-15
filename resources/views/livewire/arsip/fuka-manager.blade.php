@section('title','Form FUKA')
@section('page-title','Formulir Usulan Kode Arsip (FUKA)')
@section('page-subtitle','Ajukan kode arsip baru jika jenis arsip belum tersedia di Daftar Klasifikasi (DKA)')

<div class="space-y-4">
  @include('components.flash')

  <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
    <div class="flex gap-2 flex-1">
      <div class="relative max-w-xs flex-1">
        <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input wire:model.live.debounce.300ms="search" placeholder="Cari no. FUKA atau pengusul..." class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500">
      </div>
      <select wire:model.live="filterStatus" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
        <option value="">Semua Status</option>
        <option value="menunggu">Menunggu Kajian</option>
        <option value="dikaji">Sedang Dikaji</option>
        <option value="disetujui">Disetujui</option>
        <option value="ditolak">Ditolak</option>
      </select>
    </div>
    <button wire:click="openCreate" class="btn-primary flex items-center gap-2 shrink-0">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Ajukan FUKA Baru
    </button>
  </div>

  {{-- Info box --}}
  <div class="card p-4 flex gap-3 items-start border-l-4 border-teal-500">
    <svg class="w-5 h-5 text-teal-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    <div class="text-sm text-gray-600">
      <p class="font-semibold text-gray-800">Kapan mengajukan FUKA?</p>
      <p class="mt-0.5">Gunakan formulir ini jika Anda perlu mendaftarkan arsip baru tetapi tidak menemukan kode sub-fungsi yang sesuai di Daftar Klasifikasi Arsip (DKA). Pengajuan akan dikaji oleh Bagian Sispro dalam maks. 5 hari kerja.</p>
    </div>
  </div>

  <div class="card overflow-hidden">
    <table class="w-full text-sm">
      <thead><tr class="bg-gray-50 border-b">
        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">No. FUKA</th>
        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Pengusul</th>
        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Jenis Arsip</th>
        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden lg:table-cell">Kode Usulan</th>
        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Status</th>
        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden xl:table-cell">Kode Ditetapkan</th>
        <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Aksi</th>
      </tr></thead>
      <tbody class="divide-y">
        @forelse($items as $item)
        @php $sc = match($item->status) { 'disetujui'=>'bg-green-100 text-green-700','ditolak'=>'bg-red-100 text-red-700','dikaji'=>'bg-blue-100 text-blue-700',default=>'bg-yellow-100 text-yellow-700' }; @endphp
        <tr class="hover:bg-gray-50">
          <td class="px-4 py-3 font-mono text-xs font-bold text-teal-700">{{ $item->no_fuka }}</td>
          <td class="px-4 py-3"><p class="font-medium text-gray-900 text-sm">{{ $item->pengusul }}</p><p class="text-xs text-gray-400">{{ $item->tanggal_pengajuan?->format('d/m/Y') }}</p></td>
          <td class="px-4 py-3 text-xs text-gray-600 hidden md:table-cell max-w-48 truncate">{{ $item->deskripsi_arsip }}</td>
          <td class="px-4 py-3 hidden lg:table-cell"><span class="font-mono text-xs">{{ $item->kode_usulan ?? '—' }}</span></td>
          <td class="px-4 py-3 text-center"><span class="badge {{ $sc }}">{{ ucfirst($item->status) }}</span></td>
          <td class="px-4 py-3 hidden xl:table-cell"><span class="font-mono font-bold text-teal-700 text-xs">{{ $item->kode_baru_ditetapkan ?? '—' }}</span></td>
          <td class="px-4 py-3 text-right space-x-1">
            @can('parameter.edit')
            @if(in_array($item->status,['menunggu','dikaji']))
            <button wire:click="openKajian({{ $item->id }})" class="text-blue-500 hover:text-blue-700 text-xs font-medium px-2 py-1 rounded hover:bg-blue-50">Kajian</button>
            @endif
            @endcan
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="px-4 py-10 text-center text-gray-400"><p class="font-medium">Belum ada pengajuan FUKA</p></td></tr>
        @endforelse
      </tbody>
    </table>
    @if($items->hasPages())<div class="px-4 py-3 border-t bg-gray-50">{{ $items->links() }}</div>@endif
  </div>

  {{-- Modal: Ajukan FUKA --}}
  <div x-data="{ open: @entangle('showForm') }" x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-lg max-h-screen overflow-y-auto" x-transition>
      <div class="px-6 py-4 border-b flex items-center justify-between sticky top-0 bg-white">
        <h3 class="font-semibold text-gray-900">Ajukan Formulir Usulan Kode Arsip (FUKA)</h3>
        <button wire:click="$set('showForm',false)" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg></button>
      </div>
      <form wire:submit.prevent="save" class="px-6 py-4 space-y-4">
        <div><label class="form-label">Nama Pengusul <span class="text-red-500">*</span></label><input wire:model="nama_pengusul" type="text" class="form-input">@error('nama_pengusul')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
        <div><label class="form-label">Deskripsi Jenis Arsip <span class="text-red-500">*</span></label><textarea wire:model="deskripsi_arsip" rows="3" class="form-input resize-none" placeholder="Jelaskan jenis arsip yang perlu dikodekan..."></textarea>@error('deskripsi_arsip')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="form-label">Fungsi Terkait (perkiraan)</label>
            <select wire:model="fungsi_terkait" class="form-input">
              <option value="">-- Tidak yakin --</option>
              @foreach($fungsiList as $kf)<option value="{{ $kf->kode }}">{{ $kf->kode }} — {{ $kf->nama }}</option>@endforeach
            </select>
          </div>
          <div><label class="form-label">Kode yang Diusulkan (opsional)</label><input wire:model="kode_usulan" type="text" class="form-input uppercase" placeholder="Contoh: PB.09"></div>
        </div>
        <div><label class="form-label">Alasan Kode Baru Diperlukan <span class="text-red-500">*</span></label><textarea wire:model="alasan" rows="3" class="form-input resize-none" placeholder="Jelaskan mengapa kode yang ada tidak mencukupi..."></textarea>@error('alasan')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
        <div class="flex justify-end gap-2 pt-2"><button type="button" wire:click="$set('showForm',false)" class="btn-secondary">Batal</button><button type="submit" class="btn-primary" wire:loading.attr="disabled"><span wire:loading.remove>Ajukan FUKA</span><span wire:loading>Mengajukan...</span></button></div>
      </form>
    </div>
  </div>

  {{-- Modal: Kajian --}}
  <div x-data="{ open: @entangle('showKajian') }" x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-md" x-transition>
      <div class="px-6 py-4 border-b flex items-center justify-between"><h3 class="font-semibold text-gray-900">Hasil Kajian FUKA</h3><button wire:click="$set('showKajian',false)" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg></button></div>
      <form wire:submit.prevent="simpanKajian" class="px-6 py-4 space-y-4">
        <div><label class="form-label">Keputusan <span class="text-red-500">*</span></label>
          <div class="flex gap-3">
            <label class="flex items-center gap-2 cursor-pointer"><input type="radio" wire:model="status_kajian" value="disetujui" class="text-green-600"><span class="text-sm text-green-700 font-medium">✅ Disetujui</span></label>
            <label class="flex items-center gap-2 cursor-pointer"><input type="radio" wire:model="status_kajian" value="ditolak" class="text-red-500"><span class="text-sm text-red-700 font-medium">❌ Ditolak</span></label>
          </div>
        </div>
        <div><label class="form-label">Hasil Kajian <span class="text-red-500">*</span></label><textarea wire:model="hasil_kajian" rows="3" class="form-input resize-none" placeholder="Penjelasan hasil kajian Sispro..."></textarea>@error('hasil_kajian')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
        <div><label class="form-label">Kode Baru yang Ditetapkan (jika disetujui)</label><input wire:model="kode_baru_ditetapkan" type="text" class="form-input uppercase font-mono" placeholder="Contoh: PB.09"></div>
        <div class="flex justify-end gap-2 pt-2"><button type="button" wire:click="$set('showKajian',false)" class="btn-secondary">Batal</button><button type="submit" class="btn-primary" wire:loading.attr="disabled">Simpan Keputusan</button></div>
      </form>
    </div>
  </div>
</div>
