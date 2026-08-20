@props(['title' => null])
<div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow-sm border border-slate-200 p-5']) }}>
    @if ($title)
        <h3 class="text-sm font-medium text-slate-500 mb-1">{{ $title }}</h3>
    @endif
    {{ $slot }}
</div>
