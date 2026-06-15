@section('title','Detail Penilaian Retensi')
@section('page-title','Detail Penilaian Retensi')
@section('page-subtitle','M4 — Isi rekomendasi dan proses approval')

<div class="max-w-5xl space-y-5">
  @include('components.flash')

  {{-- Header --}}
  <div class="card p-5">
    <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
      <div>
        <div class="flex items-center gap-3 mb-1">
          <span class="font-mono font-bold text-xl text-teal-700">{{ $penilaian->no_penilaian }}</span>
          @php $sc = match($penilaian->status) { 'selesai'=>'bg-green-100 text-green-700','proses'=>'bg-blue-100 text-blue-700',default=>'bg-yellow-100 text-yellow-700' }; @endphp
          <span class="badge {{ $sc }} text-sm">{{ ucfirst($penilaian->status) }}</span>
        </div>
        <p class="text-sm text-gray-600">{{ $penilaian->tanggal_penilaian?->isoFormat('D MMMM Y') }} · {{ $penilaian->detail->count() }} arsip</p>
        @if($penilaian->deskripsi)<p class="text-xs text-gray-400 mt-0.5">{{ $penilaian->deskripsi }}</p>@endif
      </div>
      {{-- Progress bar --}}
      <div class="min-w-48">
        @php $prog = $this->progress; @endphp
        <div class="flex justify-between text-xs text-gray-500 mb-1"><span>Progress Penilaian</span><span>{{ $prog['diisi'] }}/{{ $prog['total'] }}</span></div>
        <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden"><div class="h-full bg-teal-500 rounded-full transition-all" style="width:{{ $prog['persen'] }}%"></div></div>
        <p class="text-xs text-gray-400 mt-0.5 text-right">{{ $prog['persen'] }}% selesai</p>
      </div>
    </div>

    {{-- Workflow steps --}}
    <div class="mt-4 flex items-center gap-2 text-xs">
      @foreach([['📝','Isi Rekomendasi','draft'],['🔄','Review Kabag','proses'],['✅','Final Direksi','proses'],['🏁','Selesai','selesai']] as [$ic,$lb,$activeStatus])
      <div class="flex items-center gap-1">
        <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs {{ $penilaian->status===$activeStatus||($activeStatus==='selesai'&&$penilaian->status==='selesai')?'bg-teal-600 text-white':'bg-gray-200 text-gray-500' }}" style="{{ $penilaian->status===$activeStatus?'background:#0D7A8A':'' }}">{{ $ic }}</span>
        <span class="hidden sm:inline {{ $penilaian->status===$activeStatus?'font-semibold text-teal-700':'text-gray-400' }}">{{ $lb }}</span>
      </div>
      @if(!$loop->last)<div class="flex-1 h-px bg-gray-200 min-w-4"></div>@endif
      @endforeach
    </div>
  </div>

  {{-- Table rekomendasi --}}
  <div class="card overflow-hidden">
    <div class="px-5 py-3 border-b bg-gray-50 flex items-center justify-between">
      <h3 class="text-sm font-semibold text-gray-700">Daftar Arsip yang Dinilai</h3>
      @if($penilaian->status === 'draft')
      @can('retensi.edit')
      <button wire:click="simpanRekomendasi" class="btn-primary text-sm" wire:loading.attr="disabled">
        <span wire:loading.remove>💾 Simpan & Ajukan ke Kabag</span>
        <span wire:loading>Menyimpan...</span>
      </button>
      @endcan
      @elseif(in_array($penilaian->status,['proses']))
      @if(auth()->user()->hasAnyRole(['kabag_sispro','direksi']))
      <button wire:click="openApproval" class="btn-primary text-sm">
        {{ auth()->user()->hasRole('direksi') ? '🏛 Final Approval Direksi' : '✅ Review Kabag' }}
      </button>
      @endif
      @endif
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead><tr class="bg-gray-50 border-b">
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Kode Arsip</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Judul</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-36">Akhir Retensi</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Nasib JRA</th>
          <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-48">Rekomendasi</th>
          @if($penilaian->status !== 'selesai')<th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Alasan</th>@endif
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
          @foreach($penilaian->detail as $detail)
          @php
          $arsip     = $detail->arsip;
          $flag      = $arsip?->flag_retensi;
          $rekBadge  = match($detail->rekomendasi) { 'musnah'=>'bg-red-100 text-red-700','permanen'=>'bg-blue-100 text-blue-700','perpanjang'=>'bg-green-100 text-green-700',default=>'' };
          @endphp
          <tr class="hover:bg-gray-50 {{ !$detail->rekomendasi && $penilaian->status==='draft' ? 'bg-yellow-50/30' : '' }}">
            <td class="px-4 py-3 font-mono text-xs font-bold text-teal-700">{{ $arsip?->kode_arsip }}</td>
            <td class="px-4 py-3 max-w-xs"><p class="truncate text-sm">{{ $arsip?->judul }}</p>@if($arsip?->nama_nasabah)<p class="text-xs text-gray-400">{{ $arsip->nama_nasabah }}</p>@endif</td>
            <td class="px-4 py-3 text-center">
              <p class="text-xs {{ $flag==='melewati_batas'?'text-red-600 font-semibold':'text-gray-600' }}">{{ $arsip?->akhir_retensi_inaktif?->format('d/m/Y') ?? '—' }}</p>
              @if($flag==='melewati_batas')<p class="text-xs text-red-500">Lewat {{ abs($arsip->sisa_hari_retensi) }} hari</p>@endif
            </td>
            <td class="px-4 py-3 text-center">
              @php $nb = match($arsip?->jraMaster?->nasib_akhir) { 'P'=>'bg-blue-100 text-blue-700','M'=>'bg-red-100 text-red-700',default=>'bg-orange-100 text-orange-700' }; @endphp
              <span class="badge {{ $nb }} text-xs">{{ $arsip?->jraMaster?->nasib_akhir_label ?? '—' }}</span>
            </td>
            <td class="px-4 py-3 text-center">
              @if($penilaian->status === 'draft')
              <select wire:model="rekomendasi.{{ $detail->id }}" class="text-xs rounded-lg border border-gray-300 px-2 py-1.5 w-36 focus:ring-2 focus:ring-teal-500">
                <option value="">-- Pilih --</option>
                <option value="musnah">🗑 Musnah</option>
                <option value="permanen">🔒 Permanen</option>
                <option value="perpanjang">🔄 Perpanjang</option>
              </select>
              @if(isset($rekomendasi[$detail->id]) && $rekomendasi[$detail->id]==='perpanjang')
              <div class="mt-1 flex items-center gap-1 justify-center">
                <span class="text-xs text-gray-500">+</span>
                <input wire:model="perpanjangThn.{{ $detail->id }}" type="number" min="1" max="20" class="w-16 text-xs rounded border border-gray-300 px-1.5 py-1" placeholder="5">
                <span class="text-xs text-gray-500">thn</span>
              </div>
              @endif
              @else
              <span class="badge {{ $rekBadge }} text-xs">{{ $detail->rekomendasi ? ucfirst($detail->rekomendasi) : '—' }}</span>
              @if($detail->rekomendasi === 'perpanjang' && isset($perpanjangThn[$detail->id]))<p class="text-xs text-gray-400 mt-0.5">+{{ $perpanjangThn[$detail->id] }} thn</p>@endif
              @endif
            </td>
            @if($penilaian->status !== 'selesai')
            <td class="px-4 py-3">
              @if($penilaian->status === 'draft')
              <input wire:model="alasan.{{ $detail->id }}" type="text" class="text-xs rounded border border-gray-300 px-2 py-1.5 w-full focus:ring-1 focus:ring-teal-500" placeholder="Alasan rekomendasi...">
              @else
              <span class="text-xs text-gray-500">{{ $detail->alasan ?? '—' }}</span>
              @endif
            </td>
            @endif
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  {{-- Modal: Approval --}}
  <div x-data="{ open: @entangle('showApprove') }" x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-md" x-transition>
      <div class="px-6 py-4 border-b"><h3 class="font-semibold text-gray-900">{{ auth()->user()->hasRole('direksi') ? '🏛 Final Approval Direksi' : '✅ Review Kepala Bagian' }}</h3></div>
      <div class="px-6 py-4 space-y-4">
        <div>
          <label class="form-label">Keputusan <span class="text-red-500">*</span></label>
          <div class="flex gap-4 mt-1">
            <label class="flex items-center gap-2 cursor-pointer"><input type="radio" wire:model="keputusan" value="setujui" class="text-green-600"><span class="text-sm text-green-700 font-semibold">✅ Setujui</span></label>
            <label class="flex items-center gap-2 cursor-pointer"><input type="radio" wire:model="keputusan" value="tolak" class="text-red-500"><span class="text-sm text-red-600 font-semibold">❌ Kembalikan ke Draft</span></label>
          </div>
        </div>
        @if($keputusan === 'setujui' && auth()->user()->hasRole('direksi'))
        <div class="p-3 bg-orange-50 border border-orange-200 rounded-lg">
          <p class="text-xs text-orange-800 font-semibold">⚠ Perhatian: Setelah disetujui Direksi, status arsip akan langsung diperbarui:</p>
          <ul class="text-xs text-orange-700 mt-1 space-y-0.5">
            <li>• Rekomendasi "Musnah" → Status arsip jadi "Menunggu Musnah"</li>
            <li>• Rekomendasi "Permanen" → Status arsip jadi "Permanen"</li>
            <li>• Rekomendasi "Perpanjang" → Tanggal akhir retensi diperpanjang</li>
          </ul>
        </div>
        @endif
        <div>
          <label class="form-label">Catatan</label>
          <textarea wire:model="catatanApprove" rows="2" class="form-input resize-none" placeholder="Catatan keputusan (opsional)"></textarea>
        </div>
        <div class="flex justify-end gap-2">
          <button type="button" wire:click="$set('showApprove',false)" class="btn-secondary">Batal</button>
          @if(auth()->user()->hasRole('direksi'))
          <button wire:click="finalApproval" class="btn-primary" wire:loading.attr="disabled"><span wire:loading.remove>Terapkan Keputusan</span><span wire:loading>Memproses...</span></button>
          @else
          <button wire:click="reviewKabag" class="btn-primary" wire:loading.attr="disabled"><span wire:loading.remove>Simpan Review</span><span wire:loading>Menyimpan...</span></button>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="flex gap-2">
    <a href="{{ route('arsip.retensi.penilaian') }}" class="btn-secondary">← Kembali ke Daftar Penilaian</a>
  </div>
</div>
