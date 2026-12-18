<x-layouts.guest title="Daftar">
<div class="max-w-2xl mx-auto px-4 py-10" x-data="{ role: '{{ old('role', $role) }}' }">
    <div class="card">
        <div class="card-h"><h1 class="card-t text-lg">Buat akun Pluto Bimbel</h1></div>
        <form method="post" action="{{ route('register') }}" class="card-b space-y-4">
            @csrf
            @if ($errors->any())<div class="rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-3 py-2 text-sm"><ul class="list-disc pl-4">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
            <div>
                <span class="label">Saya mendaftar sebagai</span>
                <div class="grid grid-cols-3 gap-2">
                    @foreach (['student' => 'Siswa', 'teacher' => 'Guru les', 'guardian' => 'Orang tua/wali'] as $k => $v)
                        <label class="cursor-pointer rounded-lg border px-3 py-2 text-sm text-center" :class="role==='{{ $k }}' ? 'border-brand-600 bg-brand-50 text-brand-700 font-medium' : 'border-slate-300'">
                            <input type="radio" name="role" value="{{ $k }}" x-model="role" class="sr-only">{{ $v }}</label>
                    @endforeach
                </div>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2"><label class="label">Nama lengkap <span class="text-rose-600">*</span></label><input name="name" value="{{ old('name') }}" class="input" required></div>
                <div><label class="label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="input"></div>
                <div><label class="label">Nomor ponsel</label><input name="phone" value="{{ old('phone') }}" class="input" placeholder="08…"></div>
                <div><label class="label">Kata sandi <span class="text-rose-600">*</span></label><input type="password" name="password" class="input" required></div>
                <div><label class="label">Ulangi kata sandi <span class="text-rose-600">*</span></label><input type="password" name="password_confirmation" class="input" required></div>
                <div x-show="role==='student'"><label class="label">Kelas <span class="text-rose-600">*</span></label>
                    <select name="grade_id" class="input">@foreach ($grades as $g)<option value="{{ $g->id }}" @selected(old('grade_id') == $g->id)>{{ $g->level->code }} · {{ $g->name }}</option>@endforeach</select></div>
                <div x-show="role==='student'"><label class="label">Kode ajakan guru (opsional)</label><input name="referral_code" value="{{ old('referral_code', $ref) }}" class="input"></div>
                <div x-show="role==='teacher'" class="sm:col-span-2"><span class="label">Mata pelajaran yang diajar</span>
                    <div class="flex flex-wrap gap-2">@foreach ($subjects as $s)<label class="b-gray cursor-pointer"><input type="checkbox" name="subject_ids[]" value="{{ $s->id }}" class="mr-1">{{ $s->name }}</label>@endforeach</div></div>
            </div>
            <label class="flex items-start gap-2 text-sm text-slate-600"><input type="checkbox" name="consent" class="mt-1 rounded border-slate-300"> Saya menyetujui syarat layanan dan kebijakan privasi. Pengguna di bawah 18 tahun mendaftar dengan sepengetahuan orang tua/wali.</label>
            <div class="flex justify-end"><button class="btn-primary">Daftar</button></div>
        </form>
    </div>
</div>
</x-layouts.guest>
