{{-- Spinner de chargement --}}
<div class="text-center py-5">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Chargement...</span>
    </div>
    <p class="mt-2 text-muted">{{ $message ?? 'Chargement en cours...' }}</p>
</div>