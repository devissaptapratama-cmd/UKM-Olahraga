@php
    $menu = explode ('.', Route::currentRouteName())[0];
@endphp

<div>
    <!-- It always seems impossible until it is done. - Nelson Mandela -->
    <div class="header">
        <div class="logo">UKM<b>OLAHRAGA</b></div>
        <ul>
            @foreach (config("menu.$menu.sub") as $page => $label)
                <li>
                    <a href="{{ route("$menu.$page") }}"
                    class="{{ request()->routeIs("$menu.$page") ? 'active' : '' }}">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
