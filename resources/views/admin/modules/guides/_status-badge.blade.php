@php($classes = $status === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700')
<span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $classes }}">{{ str($status)->title() }}</span>
