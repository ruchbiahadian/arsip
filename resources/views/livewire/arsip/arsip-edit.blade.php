@section('title','Edit Arsip')
@section('page-title','Edit Data Arsip')
@section('page-subtitle','Perbarui informasi arsip yang sudah terdaftar')

<div class="max-w-4xl space-y-5">
  @include('components.flash')

  {{-- Header info arsip --}}
  <div class="card p-4 flex items-center gap-4">
    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white text-xl" style="background:{{ $arsip->is_pembiayaan ? '#5D3A8E' : '#1A3A5C' }}">
      {{ $arsip->is_pembiayaan ? '🏦' : '📂' }}
    </div>
    <div>
      <p class="font-mono font-bold text-navy-900" style="color:#1A3A5C">{{ $arsip->kode_arsip }}</p>
      <p class="text-sm text-gray-600">{{ $arsip->judul }}</p>
    </div>
    <div class="ml-auto text-right">
      <p class="text-xs text-gray-400">Kode arsip tidak dapat diubah setelah ditetapkan</p>
    </div>
  </div>

  <form wire:submit.prevent="save" class="space-y-5">

    {{-- Metadata --}}
    <div class="card p-5">
      <h3 class="text-sm font-semibold text-gray-700 mb-4 border-b pb-2">Metadata Arsip</h3>
      <div class="space-y-4">
        <div>
          <label class="form-label">Judul / Nama Dokumen <span class="text-red-500">*</span></label>
          <input wire:model="judul" type="text" class="form-input">
          @error('judul')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="form-label">Deskripsi</label>
          <textarea wire:model="deskripsi" rows="2" class="form-input resize-none"></textarea>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label class="form-label">Tanggal Dibuat <span class="text-red-500">*</span></label>
            <input wire:model="tanggal_dibuat" type="date" class="form-input">
            @error('tanggal_dibuat')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="form-label">Unit Kerja <span class="text-red-500">*</span></label>
            <select wire:model="unit_kerja_id" class="form-input">
              <option value="0">-- Pilih --</option>
              @foreach($unitKerjaList as $uk)<option value="{{ $uk->id }}">{{ $uk->nama }}</option>@endforeach
            </select>
            @error('unit_kerja_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="form-label">Tingkat Kerahasiaan <span class="text-red-500">*</span></label>
            <select wire:model="tingkat_kerahasiaan_id" class="form-input">
              @foreach($kerahasiaanList as $k)<option value="{{ $k->id }}">{{ $k->kode }} — {{ $k->nama }}</option>@endforeach
            </select>
          </div>
        </div>
        @if($arsip->is_pembiayaan)
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div><label class="form-label">Nama Nasabah</label><input wire:model="nama_nasabah" type="text" class="form-input"></div>
          <div><label class="form-label">No. Kontrak</label><input wire:model="no_kontrak" type="text" class="form-input font-mono"></div>
          <div><label class="form-label">No. CIF</label><input wire:model="no_cif" type="text" class="form-input font-mono"></div>
        </div>
        @endif
      </div>
    </div>

    {{-- Retensi --}}
    <div class="card p-5">
      <h3 class="text-sm font-semibold text-gray-700 mb-4 border-b pb-2">Retensi Arsip</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="form-label">Tanggal Mulai Retensi <span class="text-red-500">*</span></label>
          <input wire:model="tanggal_mulai_retensi" type="date" class="form-input">
          @error('tanggal_mulai_retensi')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="form-label">Acuan JRA</label>
          <select wire:model="jra_master_id" class="form-input">
            <option value="0">-- Pilih JRA --</option>
            @foreach($jraList as $j)<option value="{{ $j->id }}">{{ $j->kodeSubFungsi?->kode }} — {{ $j->retensi_aktif }}+{{ $j->retensi_inaktif }} thn ({{ $j->nasib_akhir }})</option>@endforeach
          </select>
        </div>
      </div>
      <div class="mt-3 flex items-center gap-2">
        <input wire:model="rekalkulasiRetensi" type="checkbox" id="rekalkulasi" class="rounded border-gray-300 text-teal-600">
        <label for="rekalkulasi" class="text-sm text-gray-700">Rekalkulasi tanggal akhir retensi berdasarkan perubahan di atas</label>
      </div>
    </div>

    {{-- Status --}}
    <div class="card p-5">
      <h3 class="text-sm font-semibold text-gray-700 mb-4 border-b pb-2">Status & Catatan</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="form-label">Status Arsip <span class="text-red-500">*</span></label>
          <select wire:model="status" class="form-input">
            @foreach(['aktif'=>'Aktif','inaktif'=>'Inaktif','didigitalisasi'=>'Didigitalisasi','menunggu_musnah'=>'Menunggu Musnah','permanen'=>'Permanen'] as $v=>$l)
            <option value="{{ $v }}">{{ $l }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="form-label">Catatan</label>
          <input wire:model="catatan" type="text" class="form-input">
        </div>
      </div>
    </div>

    {{-- Tombol --}}
    <div class="flex items-center justify-between pt-2">
      <a href="{{ route('arsip.show', $arsip->id) }}" class="btn-secondary">Batal</a>
      <button type="submit" class="btn-primary px-8" wire:loading.attr="disabled">
        <span wire:loading.remove>💾 Simpan Perubahan</span>
        <span wire:loading>Menyimpan...</span>
      </button>
    </div>
  </form>
</div>
