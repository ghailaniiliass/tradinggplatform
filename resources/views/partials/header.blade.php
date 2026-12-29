<header>
    <h2><a href="{{ route('trading.dashboard') }}" class="brand">TradingPlatform</a></h2>

    <nav class="site-nav">
        <a href="{{ route('trading.dashboard') }}">Market</a>

        @auth
            <a href="{{ route('wallet.show') }}">My wallet</a>
            <span class="muted">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" class="inline-form">
                @csrf
                <button type="submit" class="link-button">Sign out</button>
            </form>
        @else
            <a href="{{ route('login') }}">Sign in</a>
        @endauth

        <span class="status">● Binance Market Connected</span>
    </nav>
</header>
