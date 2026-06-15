@section('title','Daftarkan Arsip Baru')
@section('page-title','Daftarkan Arsip Baru')
@section('page-subtitle','M1 — Klasifikasi & Pengkodean Arsip sesuai SOP')

<div class="max-w-4xl space-y-5">
  @include('components.flash')

  {{-- Mode toggle --}}
  <div class="card p-4">
    <p class="text-sm font-semibold text-gray-700 mb-3">Jenis Arsip yang akan Didaftarkan</p>
    <div class="grid grid-cols-2 gap-3">
      <button wire:click="$set('isPembiayaan',false)"
        class="p-4 rounded-xl border-2 text-left transition-all {{ !$isPembiayaan ? 'border-teal-500 bg-teal-50' : 'border-gray-200 hover:border-gray-300' }}">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-lg flex items-center justify-center {{ !$isPembiayaan ? 'bg-teal-100' : 'bg-gray-100' }}">
            <span class="text-lg {{ !$isPembiayaan ? 'text-teal-700' : 'text-gray-400' }}">📂</span>
          </div>
          <div>
            <p class="font-semibold text-sm {{ !$isPembiayaan ? 'text-teal-800' : 'text-gray-600' }}">Arsip Non-Pembiayaan</p>
            <p class="text-xs text-gray-500">Kode otomatis: KF.KS.KC-YYYY-NNN</p>
          </div>
        </div>
      </button>
      <button wire:click="$set('isPembiayaan',true)"
        class="p-4 rounded-xl border-2 text-left transition-all {{ $isPembiayaan ? 'border-purple-500 bg-purple-50' : 'border-gray-200 hover:border-gray-300' }}">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-lg flex items-center justify-center {{ $isPembiayaan ? 'bg-purple-100' : 'bg-gray-100' }}">
            <span class="text-lg {{ $isPembiayaan ? 'text-purple-700' : 'text-gray-400' }}">🏦</span>
          </div>
          <div>
            <p class="font-semibold text-sm {{ $isPembiayaan ? 'text-purple-800' : 'text-gray-600' }}">Arsip Pembiayaan Nasabah</p>
            <p class="text-xs text-gray-500">Kode: No. Register nasabah</p>
          </div>
        </div>
      </button>
    </div>
  </div>

  <form wire:submit.prevent="save" class="space-y-5">

    {{-- Bagian A: Kode Arsip --}}
    <div class="card p-5">
      <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
        <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold" style="background:#1A3A5C">A</span>
        @if(!$isPembiayaan) Klasifikasi & Kode Arsip (Auto-Generate)
        @else Data Identitas Pembiayaan Nasabah
        @endif
      </h3>

      @if(!$isPembiayaan)
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="form-label">Kode Fungsi (KF) <span class="text-red-500">*</span></label>
          <select wire:model.live="kode_fungsi_id" class="form-input">
            <option value="0">-- Pilih Fungsi Utama --</option>
            @foreach($fungsiList as $kf)
            <option value="{{ $kf->id }}">{{ $kf->kode }} — {{ $kf->nama }}</option>
            @endforeach
          </select>
          @error('kode_fungsi_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="form-label">Sub-Fungsi (KS) <span class="text-red-500">*</span></label>
          <select wire:model.live="kode_sub_fungsi_id" class="form-input" {{ !$kode_fungsi_id ? 'disabled' : '' }}>
            <option value="0">-- {{ $kode_fungsi_id ? 'Pilih Sub-Fungsi' : 'Pilih fungsi terlebih dahulu' }} --</option>
            @foreach($subFungsiList as $ks)
            <option value="{{ $ks->id }}">{{ $ks->kode }} — {{ $ks->nama }}</option>
            @endforeach
          </select>
          @error('kode_sub_fungsi_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="form-label">Kode Cabang (KC) <span class="text-red-500">*</span></label>
          <select wire:model.live="kode_cabang_id" class="form-input">
            <option value="0">-- Pilih Kantor/Cabang --</option>
            @foreach($cabangList as $kc)
            <option value="{{ $kc->id }}">{{ $kc->kode }} — {{ $kc->nama }}</option>
            @endforeach
          </select>
          @error('kode_cabang_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="form-label">Tahun Arsip <span class="text-red-500">*</span></label>
          <input wire:model.live="tahun_arsip" type="number" min="2000" max="2099" class="form-input" placeholder="2026">
          @error('tahun_arsip')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
      </div>

      {{-- Kode Preview --}}
      @if($showKodePreview && $kodePreview)
      <div class="mt-4 p-3 rounded-lg border-2 border-teal-400 bg-teal-50 flex items-center gap-3">
        <svg class="w-5 h-5 text-teal-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
        <div>
          <p class="text-xs text-teal-700 font-medium">Kode Arsip yang Akan Ditetapkan:</p>
          <p class="font-mono font-bold text-lg text-teal-900">{{ $kodePreview }}</p>
        </div>
      </div>
      @endif

      @else
      {{-- Mode Pembiayaan --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="form-label">No. Register <span class="text-red-500">*</span></label>
          <input wire:model="no_register" type="text" class="form-input font-mono" placeholder="Contoh: 4220100001">
          @error('no_register')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="form-label">Nama Nasabah <span class="text-red-500">*</span></label>
          <input wire:model="nama_nasabah" type="text" class="form-input" placeholder="Nama lengkap nasabah">
          @error('nama_nasabah')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="form-label">No. Kontrak</label>
          <input wire:model="no_kontrak" type="text" class="form-input font-mono">
        </div>
        <div>
          <label class="form-label">No. CIF</label>
          <input wire:model="no_cif" type="text" class="form-input font-mono">
        </div>
      </div>
      @endif
    </div>

    {{-- Bagian B: Metadata --}}
    <div class="card p-5">
      <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
        <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold" style="background:#0D7A8A">B</span>
        Metadata Arsip
      </h3>
      <div class="space-y-4">
        <div>
          <label class="form-label">Judul / Nama Dokumen <span class="text-red-500">*</span></label>
          <input wire:model="judul" type="text" class="form-input" placeholder="Deskripsi singkat yang jelas tentang isi arsip">
          @error('judul')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="form-label">Deskripsi / Keterangan Tambahan</label>
          <textarea wire:model="deskripsi" rows="2" class="form-input resize-none" placeholder="Informasi tambahan tentang arsip (opsional)"></textarea>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label class="form-label">Tanggal Dibuat <span class="text-red-500">*</span></label>
            <input wire:model="tanggal_dibuat" type="date" class="form-input">
            @error('tanggal_dibuat')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="form-label">Unit Kerja / Kantor <span class="text-red-500">*</span></label>
            <select wire:model="unit_kerja_id" class="form-input">
              <option value="0">-- Pilih Unit Kerja --</option>
              @foreach($unitKerjaList as $uk)
              <option value="{{ $uk->id }}">{{ $uk->nama }}</option>
              @endforeach
            </select>
            @error('unit_kerja_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="form-label">Tingkat Kerahasiaan <span class="text-red-500">*</span></label>
            <select wire:model="tingkat_kerahasiaan_id" class="form-input">
              <option value="0">-- Pilih --</option>
              @foreach($kerahasiaanList as $k)
              <option value="{{ $k->id }}">{{ $k->kode }} — {{ $k->nama }}</option>
              @endforeach
            </select>
            @error('tingkat_kerahasiaan_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          </div>
        </div>
      </div>
    </div>

    {{-- Bagian C: Retensi --}}
    <div class="card p-5">
      <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
        <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold" style="background:#E67E22">C</span>
        Retensi Arsip (JRA)
      </h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="form-label">Tanggal Mulai Retensi <span class="text-red-500">*</span></label>
          <input wire:model="tanggal_mulai_retensi" type="date" class="form-input">
          @error('tanggal_mulai_retensi')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
          <p class="mt-1 text-xs text-gray-400">Biasanya sama dengan tanggal terima arsip</p>
        </div>
        <div>
          <label class="form-label">Acuan JRA <span class="text-red-500">*</span></label>
          <select wire:model="jra_master_id" class="form-input">
            <option value="0">-- Pilih JRA --</option>
            @foreach($jraList as $j)
            <option value="{{ $j['id'] }}">{{ $j['label'] }}</option>
            @endforeach
          </select>
          @error('jra_master_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
      </div>

      {{-- JRA info box --}}
      @if($retensiInfo)
      <div class="mt-3 p-3 rounded-lg {{ $jraAutoLoaded ? 'bg-green-50 border border-green-200' : 'bg-yellow-50 border border-yellow-200' }}">
        <p class="text-xs {{ $jraAutoLoaded ? 'text-green-700' : 'text-yellow-700' }}">
          {{ $jraAutoLoaded ? '✅' : '⚠️' }} {{ $retensiInfo }}
        </p>
      </div>
      @endif
    </div>

    {{-- Bagian D: Status --}}
    <div class="card p-5">
      <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
        <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold bg-gray-500">D</span>
        Status & Catatan
      </h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="form-label">Status Awal</label>
          <select wire:model="status" class="form-input">
            <option value="aktif">Aktif</option>
            <option value="inaktif">Inaktif (langsung ke Record Center)</option>
          </select>
        </div>
        <div>
          <label class="form-label">Catatan</label>
          <input wire:model="catatan" type="text" class="form-input" placeholder="Catatan opsional">
        </div>
      </div>
    </div>

    {{-- Tombol --}}
    <div class="flex items-center justify-between pt-2">
      <a href="{{ route('arsip.index') }}" class="btn-secondary">Batal</a>
      <button type="submit" class="btn-primary px-8" wire:loading.attr="disabled">
        <span wire:loading.remove>💾 Daftarkan Arsip</span>
        <span wire:loading>Menyimpan...</span>
      </button>
    </div>
  </form>
</div>
