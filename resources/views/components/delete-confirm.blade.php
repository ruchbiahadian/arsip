{{-- resources/views/components/delete-confirm.blade.php --}}
<div x-data="{ open: @entangle('showDelete') }" x-show="open" x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
  <div @click.stop class="bg-white rounded-xl shadow-2xl w-full max-w-sm p-6" x-transition>
    <div class="flex items-center gap-3 mb-4">
      <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
      </div>
      <div>
        <h3 class="font-semibold text-gray-900">Konfirmasi Hapus</h3>
        <p class="text-sm text-gray-500 mt-0.5">Data yang dihapus tidak dapat dikembalikan.</p>
      </div>
    </div>
    <div class="flex justify-end gap-2">
      <button wire:click="$set('showDelete',false)" class="btn-secondary">Batal</button>
      <button wire:click="delete" class="btn-danger" wire:loading.attr="disabled">
        <span wire:loading.remove>Ya, Hapus</span>
        <span wire:loading>Menghapus...</span>
      </button>
    </div>
  </div>
</div>
