<header>
<nav>
    <ul>
        <li><a href="/diary">Sākums</a></li>
        <li><a href="/todos">Visi uzdevumi</a></li>
        <li><a href="/why">Kāpēc</a></li>
        <li><a href="/diary">Dienasgāmata</a></li>
        <li><a href="/todos/create">Izveidot uzdevumu</a></li>
        <li><a href="/diary/create">Pievienot dienasgrāmatai</a></li>
        @auth
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Iziet</button>
                </form>
            </li>
        @endauth
    </ul>
</nav>
</header>
