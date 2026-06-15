{{-- AUDIT LOG VIEW --}}
{{-- resources/views/livewire/audit-log-index.blade.php --}}
@section('title','Audit Log')
@section('page-title','Audit Log')
@section('page-subtitle','Rekam jejak seluruh aktivitas pengguna dalam sistem')

<div class="space-y-4">
  <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center">
    <div class="relative max-w-xs flex-1">
      <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      <input wire:model.live.debounce.300ms="search" placeholder="Cari user atau aksi..." class="pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg w-full focus:ring-2 focus:ring-teal-500">
    </div>
    <select wire:model.live="filterAksi" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
      <option value="">Semua Aksi</option>
      @foreach($aksiList as $aksi)<option value="{{ $aksi }}">{{ $aksi }}</option>@endforeach
    </select>
    <input wire:model.live="dateFrom" type="date" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
    <input wire:model.live="dateTo" type="date" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
  </div>
  <div class="card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead><tr class="bg-gray-50 border-b">
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-36">Waktu</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">User</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Aksi</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Model</th>
          <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase hidden lg:table-cell">IP</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
          @forelse($logs as $log)
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
            <td class="px-4 py-3">
              <p class="font-medium text-gray-800 text-xs">{{ $log->nama_user ?? '—' }}</p>
            </td>
            <td class="px-4 py-3">
              @php $cls = match($log->aksi) {
                'create'=>'bg-green-100 text-green-700','update'=>'bg-blue-100 text-blue-700',
                'delete'=>'bg-red-100 text-red-600','login'=>'bg-purple-100 text-purple-700',
                'approve'=>'bg-teal-100 text-teal-700', default=>'bg-gray-100 text-gray-600' }; @endphp
              <span class="badge {{ $cls }} text-xs">{{ $log->aksi }}</span>
            </td>
            <td class="px-4 py-3 text-xs text-gray-600">
              {{ $log->model ?? '—' }}@if($log->model_id) <span class="text-gray-400">#{{ $log->model_id }}</span>@endif
            </td>
            <td class="px-4 py-3 text-xs text-gray-400 hidden lg:table-cell">{{ $log->ip_address ?? '—' }}</td>
          </tr>
          @empty
          <tr><td colspan="5" class="px-4 py-10 text-center text-gray-400"><p class="font-medium">Belum ada log aktivitas</p></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($logs->hasPages())<div class="px-4 py-3 border-t bg-gray-50">{{ $logs->links() }}</div>@endif
  </div>
</div>
