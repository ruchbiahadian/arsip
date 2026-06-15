@section('title','JRA Master')
@section('page-title','Jadwal Retensi Arsip (JRA) Master')
@section('page-subtitle','Penetapan masa retensi berdasarkan jenis arsip sesuai Perka ANRI No. 27/2016')
<div class="space-y-4">
  @include('components.flash')
  <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
    <div class="flex gap-2 flex-wrap flex-1">
      <div class="relative max-w-xs flex-1">
        <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input wire:model.live.debounce.300ms="search" placeholder="Cari sub-fungsi..." class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500 focus:border-transparent">
      </div>
      <select wire:model.live="filterNasib" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
        <option value="">Semua Nasib Akhir</option>
        <option value="M">M — Musnah</option>
        <option value="P">P — Permanen</option>
        <option value="DK">DK — Dinilai Kembali</option>
      </select>
    </div>
    @can('parameter.create')
    <button wire:click="openCreate" class="btn-primary flex items-center gap-2 shrink-0">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Tambah JRA
    </button>
    @endcan
  </div>
  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead><tr class="bg-gray-50 border-b">
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Kode KS</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Jenis Arsip</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Aktif (thn)</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Inaktif (thn)</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-20">Total</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Nasib Akhir</th>
          <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Aksi</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($items as $item)
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 font-mono text-xs font-bold text-teal-800">{{ $item->kodeSubFungsi->kode ?? '?' }}</td>
            <td class="px-4 py-3">
              <p class="font-medium text-gray-900">{{ $item->kodeSubFungsi->nama ?? '?' }}</p>
              <p class="text-xs text-gray-400">{{ $item->kodeSubFungsi->kodeFungsi->kode ?? '' }} — {{ $item->dasar_hukum }}</p>
            </td>
            <td class="px-4 py-3 text-center font-semibold text-gray-700">{{ $item->retensi_aktif }}</td>
            <td class="px-4 py-3 text-center font-semibold text-gray-700">{{ $item->retensi_inaktif }}</td>
            <td class="px-4 py-3 text-center"><span class="badge bg-blue-100 text-blue-700 font-bold">{{ $item->total_retensi }}</span></td>
            <td class="px-4 py-3 text-center">
              @php $cls = match($item->nasib_akhir) { 'P'=>'bg-blue-100 text-blue-700', 'M'=>'bg-red-100 text-red-700', default=>'bg-orange-100 text-orange-700' }; @endphp
              <span class="badge {{ $cls }} font-semibold">{{ $item->nasib_akhir_label }}</span>
            </td>
            <td class="px-4 py-3 text-right space-x-1">
              @can('parameter.edit')<button wire:click="openEdit({{ $item->id }})" class="text-teal-600 hover:text-teal-800 text-xs font-medium px-2 py-1 rounded hover:bg-teal-50">Edit</button>@endcan
              @can('parameter.delete')<button wire:click="confirmDelete({{ $item->id }})" class="text-red-500 hover:text-red-700 text-xs font-medium px-2 py-1 rounded hover:bg-red-50">Hapus</button>@endcan
            </td>
          </tr>
          @empty
          <tr><td colspan="7" class="px-4 py-10 text-center text-gray-400"><p class="font-medium">Tidak ada data JRA</p></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($items->hasPages())<div class="px-4 py-3 border-t bg-gray-50">{{ $items->links() }}</div>@endif
  </div>
  {{-- Form Modal --}}
  <div x-data="{ open: @entangle('showForm') }" x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-lg" x-transition>
      <div class="px-6 py-4 border-b flex items-center justify-between">
        <h3 class="font-semibold text-gray-900">{{ $editId ? 'Edit JRA' : 'Tambah JRA Baru' }}</h3>
        <button wire:click="$set('showForm',false)" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg></button>
      </div>
      <form wire:submit.prevent="save" class="px-6 py-4 space-y-4">
        <div>
          <label class="form-label">Kode Sub-Fungsi <span class="text-red-500">*</span></label>
          <select wire:model="kode_sub_fungsi_id" class="form-input">
            <option value="0">-- Pilih Sub-Fungsi --</option>
            @foreach($subFungsiList as $sf)<option value="{{ $sf->id }}">{{ $sf->kode }} — {{ $sf->nama }}</option>@endforeach
          </select>
          @error('kode_sub_fungsi_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="form-label">Retensi Aktif (tahun) <span class="text-red-500">*</span></label>
            <input wire:model="retensi_aktif" type="number" min="0" max="99" class="form-input">
            @error('retensi_aktif')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="form-label">Retensi Inaktif (tahun) <span class="text-red-500">*</span></label>
            <input wire:model="retensi_inaktif" type="number" min="0" max="99" class="form-input">
            @error('retensi_inaktif')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>
        </div>
        <div>
          <label class="form-label">Nasib Akhir <span class="text-red-500">*</span></label>
          <select wire:model="nasib_akhir" class="form-input">
            <option value="M">M — Musnah</option>
            <option value="P">P — Permanen</option>
            <option value="DK">DK — Dinilai Kembali</option>
          </select>
        </div>
        <div>
          <label class="form-label">Dasar Hukum</label>
          <input wire:model="dasar_hukum" type="text" class="form-input" placeholder="Contoh: Perka ANRI No. 27/2016">
        </div>
        <div>
          <label class="form-label">Keterangan</label>
          <textarea wire:model="keterangan" rows="2" class="form-input resize-none"></textarea>
        </div>
        <div class="flex items-center gap-2"><input wire:model="is_aktif" type="checkbox" id="jra_aktif" class="rounded border-gray-300 text-teal-600"><label for="jra_aktif" class="text-sm text-gray-700">Aktif</label></div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" wire:click="$set('showForm',false)" class="btn-secondary">Batal</button>
          <button type="submit" class="btn-primary" wire:loading.attr="disabled"><span wire:loading.remove>Simpan</span><span wire:loading>Menyimpan...</span></button>
        </div>
      </form>
    </div>
  </div>
  @include('components.delete-confirm')
</div>
