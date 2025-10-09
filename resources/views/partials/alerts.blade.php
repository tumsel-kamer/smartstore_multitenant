{{-- resources/views/partials/alerts.blade.php --}}
{{--
    Ce partiel centralise l'affichage de tous les messages d'alerte :
    - Erreurs de validation du formulaire
    - Messages flash de session (succès, erreur, avertissement, info)
--}}
<div class="container-fluid mb-3" id="alert-container">

    {{-- 1. Erreurs de validation --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Erreur(s) de validation :</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    {{-- 2. Messages de session --}}
    @php
        // Mappe les types d'alerte aux classes Bootstrap et aux icônes FontAwesome
        $alertTypes = [
            'success'   => ['class' => 'success', 'icon' => 'check-circle', 'keys' => ['success', 'succès']],
            'error'     => ['class' => 'danger',  'icon' => 'exclamation-triangle', 'keys' => ['error', 'erreur']],
            'warning'   => ['class' => 'warning', 'icon' => 'exclamation-triangle', 'keys' => ['warning', 'attention', 'avertissement']],
            'info'      => ['class' => 'info',    'icon' => 'info-circle', 'keys' => ['info', 'information', 'status']],
        ];
    @endphp

    @foreach ($alertTypes as $type => $details)
        @foreach ($details['keys'] as $key)
            @if (session($key))
                <div class="alert alert-{{ $details['class'] }} alert-dismissible fade show" role="alert">
                    <i class="fas fa-{{ $details['icon'] }} me-2"></i>
                    {{ session($key) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
                @break {{-- On n'affiche qu'une seule alerte par type, même si plusieurs clés sont présentes --}}
            @endif
        @endforeach
    @endforeach

</div>

{{--
    Script pour faire disparaître automatiquement les alertes de session après 5 secondes.
    Les erreurs de validation ne sont pas affectées pour que l'utilisateur ait le temps de les lire.
--}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Sélectionne toutes les alertes qui ne sont pas des erreurs de validation
        const autoDismissAlerts = document.querySelectorAll('#alert-container .alert:not(.alert-danger)');

        autoDismissAlerts.forEach(function(alert) {
            setTimeout(function() {
                // Utilise l'API de Bootstrap pour fermer l'alerte avec une animation
                if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    if (bsAlert) {
                        bsAlert.close();
                    }
                }
            }, 5000); // 5000 millisecondes = 5 secondes
        });
    });
</script>
@endpush