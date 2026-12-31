<div>
    <!-- Act only according to that maxim whereby you can, at the same time, will that it should become a universal law. - Immanuel Kant -->
    <div class="header">
        <div class="logo">UKM<b>OLAHRAGA</b></div>
        <ul>
            @foreach (config('menu') as $menu => $data)
                <li>
                    <a href="{{ route($menu .'.'. array_key_first($data['sub'])) }}"
                    class="{{ request()}}">
                        {{ $data['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
