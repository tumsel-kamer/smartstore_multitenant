<!-- Header Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('login') }}">
            @if($storeLogo && file_exists(public_path($storeLogo)))
                <img src="{{ asset($storeLogo) }}" 
                     alt="{{ $storeName }}" 
                     style="max-height: 50px; max-width: 150px; object-fit: contain;" 
                     class="me-2"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                <span style="display: none;">{{ $storeName }}</span>
            @else
                <i class="fas fa-store me-2"></i>
                <span>{{ $storeName }}</span>
            @endif
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">
                        {{ __('Bienvenue chez :store - Le meilleur des Laptops !', ['store' => $storeName]) }}
                    </a>
                </li>
                @if(Route::has('register'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('register') }}">
                        {{ __('Créer un compte') }}
                    </a>
                </li>
                @endif
            </ul>
        </div>
    </div>
</nav>