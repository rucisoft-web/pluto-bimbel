@php $layout = auth()->check() ? 'layouts.app' : 'layouts.guest'; @endphp
<x-dynamic-component :component="$layout" title="Panduan penggunaan" subtitle="Langkah demi langkah untuk setiap peran, dilengkapi tangkapan layar">
<div class="{{ auth()->check() ? '' : 'max-w-6xl mx-auto px-4 py-8' }}">
    @guest<h1 class="text-2xl lg:text-3xl font-bold">Panduan penggunaan</h1><p class="text-slate-500 mb-6">Langkah demi langkah untuk setiap peran, dilengkapi tangkapan layar.</p>@endguest
    <div class="grid lg:grid-cols-4 gap-6">
        <aside class="lg:col-span-1">
            <nav class="card p-2 lg:sticky lg:top-20 text-sm">
                @foreach ($sections as $key => [$title, $icon, $desc, $steps])
                    <a href="#{{ $key }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-slate-50 font-medium text-slate-700 {{ $key === $focus ? 'bg-brand-50 text-brand-700' : '' }}"><x-icon :name="$icon" class="w-4 h-4"/> {{ $title }} <span class="ml-auto b-gray">{{ count($steps) }}</span></a>
                @endforeach
                <div class="border-t border-slate-100 mt-2 pt-2 px-3 pb-1 text-xs text-slate-500">Tangkapan layar diambil dari data demo.</div>
            </nav>
        </aside>
        <div class="lg:col-span-3 space-y-10">
            @foreach ($sections as $key => [$title, $icon, $desc, $steps])
                <section id="{{ $key }}" class="scroll-mt-24">
                    <div class="flex items-center gap-3 mb-4"><span class="w-10 h-10 rounded-xl bg-brand-600 text-white grid place-items-center"><x-icon :name="$icon"/></span><div><h2 class="text-xl font-semibold">{{ $title }}</h2><p class="text-sm text-slate-500">{{ $desc }}</p></div></div>
                    <div class="space-y-4">
                        @foreach ($steps as $n => [$t, $d, $img])
                            <div class="card overflow-hidden">
                                <div class="card-b flex gap-4">
                                    <span class="w-8 h-8 shrink-0 rounded-full bg-accent-500 text-brand-900 font-bold grid place-items-center">{{ $n + 1 }}</span>
                                    <div><h3 class="font-semibold">{{ $t }}</h3><p class="text-sm text-slate-600 mt-1 leading-relaxed">{{ $d }}</p></div>
                                </div>
                                @if ($img && file_exists(public_path('img/panduan/'.$img.'.jpg')))
                                    <a href="{{ asset('img/panduan/'.$img.'.jpg') }}" target="_blank" class="block border-t border-slate-100 bg-slate-50 p-3"><img src="{{ asset('img/panduan/'.$img.'.jpg') }}" alt="Tangkapan layar: {{ $t }}" loading="lazy" class="rounded-lg border border-slate-200 shadow-sm w-full"></a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </div>
</div>
</x-dynamic-component>
