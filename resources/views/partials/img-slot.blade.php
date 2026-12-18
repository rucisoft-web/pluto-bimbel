{{-- $name, $value (array|null), $label --}}
<div x-data="imgSlot(@js($value ?? null))" class="rounded-lg border border-dashed border-slate-300 p-2 text-xs">
    <input type="hidden" name="{{ $name }}" :value="json">
    <template x-if="img"><div class="flex items-start gap-2"><img :src="img.url" :alt="img.alt" class="q-img max-h-24"><div class="flex-1"><div class="text-slate-500" x-text="img.alt"></div><button type="button" class="text-rose-600 mt-1" @click="img=null">Hapus gambar</button></div></div></template>
    <template x-if="!img"><div class="flex flex-wrap items-center gap-2">
        <x-icon name="image" class="w-4 h-4 text-slate-400"/><span class="text-slate-500">{{ $label ?? 'Gambar (opsional)' }}</span>
        <input x-model="alt" class="input py-1 text-xs flex-1 min-w-32" placeholder="Deskripsi gambar (wajib)">
        <label class="btn-light btn-sm cursor-pointer"><span x-text="busy ? 'Mengunggah…' : 'Pilih berkas'"></span><input type="file" accept="image/png,image/jpeg,image/webp,image/gif" class="sr-only" @change="upload"></label>
    </div></template>
    <p x-show="err" x-text="err" class="text-rose-600 mt-1"></p>
</div>
