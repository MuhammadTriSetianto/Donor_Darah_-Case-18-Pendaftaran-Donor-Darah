{{--
    File: resources/views/components/navigation/sidebar.blade.php
    View: components.navigation.sidebar
    Fungsi: Navigasi samping dashboard dengan menu dan status halaman aktif.
--}}
@props(['items'=>[],'label'=>'Navigasi','center'=>null])
@php
    $icons = ['user.dashboard'=>'home','staff.dashboard'=>'home','admin.dashboard'=>'home','user.schedules'=>'calendar',
        'user.bookings.index'=>'document','user.donations'=>'heart','inventory.summary'=>'drop','user.requests.index'=>'plus',
        'user.notifications'=>'bell','user.profile.edit'=>'person','account.security'=>'shield','admin.users.index'=>'person',
        'admin.staff.index'=>'shield','admin.master.index'=>'document','admin.audit.index'=>'clock'];
    $links = [['route'=>'home','label'=>'Beranda publik','icon'=>'home'], ...$items];
    $modules = config('utd-navigation');
@endphp
<nav aria-label="{{ $label }}" class="p-3">
<ul class="space-y-1">
@foreach($links as $item)
    @php
        $pattern = match($item['route']) {
            'user.bookings.index'=>'user.bookings.*', 'user.requests.index'=>'user.requests.*',
            'admin.users.index'=>'admin.users.*','admin.staff.index'=>'admin.staff.*','admin.master.index'=>'admin.master.*',
            default=>$item['route']
        };
        $current = request()->routeIs($pattern) && (!isset($item['params']['resource']) || request()->route('resource') === $item['params']['resource']);
    @endphp
    <li><a href="{{ route($item['route'],$item['params'] ?? []) }}" class="side-link" title="{{ $item['label'] }}" @if($current) aria-current="page" @endif>
        <x-icon :name="$item['icon'] ?? $icons[$item['route']] ?? 'document'"/><span>{{ $item['label'] }}</span>
    </a></li>
@endforeach
</ul>
@if($center && auth()->user()?->role === \App\Enums\UserRole::MedicalStaff)
<p class="mt-5 border-t border-slate-200 px-3 pt-4 text-sm font-bold">{{ $center->name }}</p>
<ul class="mt-2 space-y-1">
@foreach($modules as [$ability,$route,$title,$icon,$pattern])
@canany((array)$ability,$center)
<li><a class="side-link" title="{{ $title }}" href="{{ route($route,$center) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif><x-icon :name="$icon"/><span>{{ $title }}</span></a></li>
@endcanany
@endforeach
</ul>@endif
</nav>
