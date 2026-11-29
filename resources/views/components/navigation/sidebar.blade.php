@props(['items' => [], 'label' => 'Navigasi'])
<nav aria-label="{{ $label }}" class="self-start rounded-2xl border border-slate-200 bg-white p-3">
    <ul class="space-y-1">
        <li><a href="{{ route('home') }}" class="nav-link block rounded-lg px-4">Beranda publik</a></li>
        @foreach ($items as $item)
            @php
                $current = request()->routeIs($item['route']) && (!isset($item['params']['resource']) || request()->route('resource') === $item['params']['resource']);
            @endphp
            <li><a href="{{ route($item['route'], $item['params'] ?? []) }}" @if ($current) aria-current="page" @endif
                @class(['nav-link block rounded-lg px-4', 'bg-red-50 text-primary' => $current])>{{ $item['label'] }}</a></li>
        @endforeach
    </ul>
</nav>
