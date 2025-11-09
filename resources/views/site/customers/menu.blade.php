<ul class="nav nav-pills">
    <li class="nav-item" >
        <a class="nav-link " href="/" >
            <img src="/icons/calendar.png" alt="kalendorius" />
            Užsakyti žaidimą
        </a>
    </li>
    <li class="nav-item" >
        <a class="nav-link @if(isset($currentPage) && $currentPage=='reservations') active @endif" href="{{ $customerPages['reservations']->category_link }}" >
            @svg('mano-rezervacijos.svg', 'mano-rezervacijos')
            {{ $customerPages['reservations']->name }}
        </a>
    </li>
    <li class="nav-item" >
        <a class="nav-link @if(isset($currentPage) && $currentPage=='affiliate') active @endif" href="{{ $customerPages['affiliate']->category_link }}" >
            @svg('lojalumo.svg', 'lojalumas')
            {{ $customerPages['affiliate']->name }}
        </a>
    </li>
    <li class="nav-item" >
        <a class="nav-link @if(isset($currentPage) && $currentPage=='index')active @endif" href="{{ $customerPages['index']->category_link }}" >
            @svg('personal-info.svg', 'profilis')
            {{ $customerPages['index']->name }}
        </a>
    </li>
</ul>