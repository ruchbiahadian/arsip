@section('title','Catat Penerimaan Arsip')
@section('page-title','Catat Penerimaan Arsip Baru')
@section('page-subtitle','M2 — Form TTA-01 sesuai SOP Penerimaan dan Pencatatan Arsip')

<div class="max-w-3xl space-y-5">
  @include('components.flash')

  <form wire:submit.prevent="save" class="space-y-5">

    {{-- No. TTA (auto) --}}
    <div class="card p-4 flex items-center gap-4">
      <div>
        <p class="text-xs text-gray-500 font-medium">Nomor Form TTA-01</p>
        <p class="font-mono font-bold text-xl text-teal-700">{{ $no_tta }}</p>
        <p class="text-xs text-gray-400 mt-0.5">Nomor dibuat otomatis oleh sistem</p>
      </div>
      <div class="flex-1"></div>
      <div>
        <p class="text-xs text-gray-500">Petugas Penerima</p>
        <p class="font-semibold text-sm text-gray-900">{{ auth()->user()->name }}</p>
      </div>
    </div>

    {{-- Bagian A: Info Pengirim --}}
    <div class="card p-5">
      <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
        <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold" style="background:#1A3A5C">A</span>
        Informasi Pengirim & Tanggal
      </h3>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="form-label">Tanggal Terima <span class="text-red-500">*</span></label>
          <input wire:model="tanggal_terima" type="date" class="form-input">
          @error('tanggal_terima')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
          <label class="form-label">Nama / Asal Pengirim <span class="text-red-500">*</span></label>
          <input wire:model="asal_pengirim" type="text" class="form-input" placeholder="Nama unit kerja, nama nasabah, notaris, atau instansi pengirim">
          @error('asal_pengirim')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="form-label">Jabatan / Unit Pengirim</label>
          <input wire:model="jabatan_pengirim" type="text" class="form-input" placeholder="Opsional">
        </div>
        <div>
          <label class="form-label">Jenis Arsip <span class="text-red-500">*</span></label>
          <select wire:model="jenis_arsip" class="form-input">
            @foreach(['pembiayaan'=>'Pembiayaan Nasabah','voucher'=>'Voucher Transaksi','surat_masuk'=>'Surat Masuk','laporan'=>'Laporan','perjanjian'=>'Perjanjian/Kontrak','agunan'=>'Dokumen Agunan','identitas'=>'Dokumen Identitas','lainnya'=>'Lainnya'] as $v=>$l)
            <option value="{{ $v }}">{{ $l }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="form-label">Unit Kerja Tujuan</label>
          <input wire:model="unit_tujuan" type="text" class="form-input" placeholder="Unit yang menerima arsip ini">
        </div>
      </div>
    </div>

    {{-- Bagian B: Identitas Dokumen --}}
    <div class="card p-5">
      <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
        <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold" style="background:#0D7A8A">B</span>
        Identitas Dokumen
      </h3>
      <div class="space-y-4">
        <div>
          <label class="form-label">Judul / Nama Dokumen <span class="text-red-500">*</span></label>
          <input wire:model="judul_dokumen" type="text" class="form-input" placeholder="Nama atau deskripsi singkat dokumen yang diterima">
          @error('judul_dokumen')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="form-label">Nama Nasabah (jika ada)</label>
            <input wire:model="nama_nasabah" type="text" class="form-input" placeholder="Nama nasabah jika ini arsip pembiayaan">
          </div>
          <div>
            <label class="form-label">Jumlah Lembar</label>
            <input wire:model="jumlah_lembar" type="number" min="1" class="form-input" placeholder="Jumlah halaman">
          </div>
        </div>
      </div>
    </div>

    {{-- Bagian C: Kondisi --}}
    <div class="card p-5">
      <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
        <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold" style="background:#E67E22">C</span>
        Kondisi Arsip Diterima
      </h3>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="form-label">Kondisi <span class="text-red-500">*</span></label>
          <div class="grid grid-cols-2 gap-2 mt-1">
            @foreach(['baik'=>['✅','Baik dan Lengkap','border-green-300 bg-green-50'],'kurang_baik'=>['⚠️','Kurang Baik','border-yellow-300 bg-yellow-50'],'tidak_lengkap'=>['📋','Tidak Lengkap','border-orange-300 bg-orange-50'],'rusak'=>['💔','Rusak','border-red-300 bg-red-50']] as $v=>[$icon,$label,$cls])
            <label class="cursor-pointer p-2 rounded-lg border-2 flex items-center gap-1.5 transition-all {{ $kondisi===$v ? $cls : 'border-gray-200 hover:border-gray-300' }}">
              <input type="radio" wire:model.live="kondisi" value="{{ $v }}" class="sr-only">
              <span class="text-sm">{{ $icon }}</span>
              <span class="text-xs font-medium {{ $kondisi===$v ? 'text-gray-800' : 'text-gray-500' }}">{{ $label }}</span>
            </label>
            @endforeach
          </div>
        </div>
        <div>
          <label class="form-label">Keterangan Kondisi</label>
          <textarea wire:model="keterangan_kondisi" rows="3" class="form-input resize-none text-sm" placeholder="{{ $kondisi !== 'baik' ? 'Jelaskan kondisi yang kurang baik...' : 'Opsional' }}"></textarea>
        </div>
      </div>
    </div>

    {{-- Bagian D: Link ke Arsip (opsional) --}}
    <div class="card p-5">
      <h3 class="text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
        <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold bg-gray-500">D</span>
        Hubungkan ke Arsip yang Sudah Terdaftar (Opsional)
      </h3>
      <p class="text-xs text-gray-500 mb-3">Jika arsip ini sudah terdaftar di Register Arsip, hubungkan di sini. Jika belum, biarkan kosong dan daftarkan arsip setelah menyimpan penerimaan ini.</p>

      @if($linked_arsip_id)
      <div class="flex items-center gap-2 p-3 bg-teal-50 border border-teal-200 rounded-lg">
        <svg class="w-4 h-4 text-teal-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
        <span class="text-sm text-teal-800 font-medium flex-1">{{ $linked_arsip_label }}</span>
        <button type="button" wire:click="clearArsipLink" class="text-teal-500 hover:text-teal-700">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>
      @else
      <div class="relative">
        <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input wire:model.live.debounce.400ms="arsipSearch" type="text" placeholder="Cari kode arsip, judul, atau no. register (min. 3 karakter)..." class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500">
      </div>
      @if(count($arsipResults) > 0)
      <div class="mt-1 border rounded-lg shadow-lg overflow-hidden">
        @foreach($arsipResults as $ar)
        <button type="button" wire:click="selectArsip({{ $ar['id'] }},'{{ $ar['kode_arsip'] }}','{{ addslashes($ar['judul']) }}')"
                class="w-full text-left px-4 py-2.5 hover:bg-teal-50 border-b last:border-b-0 flex items-center gap-3 transition-colors">
          <span class="font-mono text-xs font-bold text-teal-700">{{ $ar['kode_arsip'] }}</span>
          <span class="text-sm text-gray-700 truncate">{{ $ar['judul'] }}</span>
        </button>
        @endforeach
      </div>
      @endif
      @endif
    </div>

    {{-- Bagian E: Status distribusi + flag --}}
    <div class="card p-5">
      <h3 class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
        <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold" style="background:#1A7A4A">E</span>
        Status & Tindak Lanjut
      </h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="form-label">Status Distribusi</label>
          <select wire:model="status_distribusi" class="form-input">
            <option value="menunggu">Menunggu Distribusi</option>
            <option value="sudah_distribusi">Langsung Distribusikan</option>
            <option value="ditahan">Ditahan (tidak lengkap/rusak)</option>
          </select>
        </div>
        <div>
          <label class="form-label">Catatan</label>
          <input wire:model="catatan" type="text" class="form-input" placeholder="Opsional">
        </div>
      </div>
      @if(!$linked_arsip_id)
      <div class="mt-4 flex items-center gap-2 p-3 bg-blue-50 border border-blue-200 rounded-lg">
        <input wire:model="buatArsipBaru" type="checkbox" id="buat_arsip" class="rounded border-blue-300 text-blue-600">
        <label for="buat_arsip" class="text-sm text-blue-800">Setelah menyimpan, langsung diarahkan ke form pendaftaran arsip baru</label>
      </div>
      @endif
    </div>

    {{-- Tombol --}}
    <div class="flex items-center justify-between pt-2">
      <a href="{{ route('arsip.penerimaan') }}" class="btn-secondary">Batal</a>
      <button type="submit" class="btn-primary px-8" wire:loading.attr="disabled">
        <span wire:loading.remove>💾 Simpan Penerimaan</span>
        <span wire:loading>Menyimpan...</span>
      </button>
    </div>
  </form>
</div>
