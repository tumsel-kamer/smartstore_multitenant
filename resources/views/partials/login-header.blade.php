<!-- Header Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('dashboard') }}">
            @if ($storeLogo)
                <img src="{{ asset($storeLogo) }}" alt="{{ $storeName ?? 'Logo BestComputer' }}" style="max-height: 50px;" class="me-2">
                <span>{{ $storeName ?? 'BestComputer' }}</span>
            @else
                <i class="fas fa-store me-2"></i>{{ $storeName ?? 'BestComputer' }}
            @endif
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">{{ __('Bienvenue chez BestComputer - Le meilleur des Laptops !') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('register') }}">{{ __('Créer un compte') }}</a>
                </li>
            </ul>
        </div>
    </div>
</nav>