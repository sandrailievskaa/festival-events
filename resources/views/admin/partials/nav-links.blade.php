@php
    $items = [
        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => __('Dashboard')],
        ['route' => 'admin.applications.index', 'match' => 'admin.applications.*', 'label' => __('Applications')],
        ['route' => 'admin.profile.edit', 'match' => 'admin.profile.*', 'label' => __('Profile')],
    ];
@endphp
@foreach ($items as $item)
    <a
        href="{{ route($item['route']) }}"
        class="admin-nav__link {{ request()->routeIs($item['match']) ? 'is-active' : '' }}"
    >{{ $item['label'] }}</a>
@endforeach
