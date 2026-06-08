@php
    $user         = Auth::user();
    $role         = $user->role ?? '';
    $current_page = request()->route()->getName();

    $role_icon = match($role) {
        'Super Admin'    => ['icon' => 'fa-crown',         'bg' => 'bg-amber-400'],
        'Admin'          => ['icon' => 'fa-shield-alt',    'bg' => 'bg-blue-600'],
        'Manager Gudang' => ['icon' => 'fa-warehouse',     'bg' => 'bg-emerald-500'],
        'Apoteker'       => ['icon' => 'fa-mortar-pestle', 'bg' => 'bg-purple-600'],
        'Kasir'          => ['icon' => 'fa-cash-register', 'bg' => 'bg-orange-500'],
        default          => ['icon' => 'fa-clock',         'bg' => 'bg-slate-400'],
    };

    $nav_base   = 'text-slate-400 hover:bg-slate-50 hover:text-blue-600';
    $active_cls = 'bg-blue-600 text-white shadow-xl shadow-blue-100';
@endphp

<aside class="w-20 md:w-64 bg-white border-r border-slate-100 flex flex-col items-center
              py-8 sticky top-0 h-screen z-50 overflow-y-auto">
    <div class="mb-10 w-10 h-10 {{ $role_icon['bg'] }} rounded-xl flex items-center
                justify-center text-white shadow-lg shrink-0">
        <i class="fas fa-pills text-lg"></i>
    </div>

    <nav class="flex flex-col gap-1.5 w-full px-4 font-bold h-full text-[12px]">

        @php
        function navLink($href, $icon, $label, $currentRoute, $routeName, $base, $active) {
            $is  = ($currentRoute === $routeName);
            $cls = $is ? $active : $base;
            return "<a href=\"$href\" class=\"flex items-center justify-center md:justify-start p-3 $cls rounded-xl transition\">
                <i class=\"fas $icon w-5 text-center\"></i>
                <span class=\"hidden md:inline ml-3\">$label</span>
            </a>";
        }
        @endphp

        @if($role === 'Kasir')
            {!! navLink(route('kasir.dashboard'), 'fa-home', 'Beranda', $current_page, 'kasir.dashboard', $nav_base, $active_cls) !!}
            {!! navLink(route('medicines.index'), 'fa-box', 'Stok Obat', $current_page, 'medicines.index', $nav_base, $active_cls) !!}
        @elseif($role === 'Super Admin')
            {!! navLink(route('super_admin.dashboard'), 'fa-home', 'Dashboard', $current_page, 'super_admin.dashboard', $nav_base, $active_cls) !!}
        @else
            {!! navLink(route('dashboard'), 'fa-home', 'Beranda', $current_page, 'dashboard', $nav_base, $active_cls) !!}
            {!! navLink(route('medicines.index'), 'fa-box', 'Stok Obat', $current_page, 'medicines.index', $nav_base, $active_cls) !!}
        @endif

        <div class="mt-auto flex flex-col gap-1.5 pt-2">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center md:justify-start p-3
                           text-red-500 hover:bg-red-50 rounded-xl transition">
                    <i class="fas fa-sign-out-alt w-5 text-center"></i>
                    <span class="hidden md:inline ml-3">Keluar</span>
                </button>
            </form>
        </div>
    </nav>
</aside>