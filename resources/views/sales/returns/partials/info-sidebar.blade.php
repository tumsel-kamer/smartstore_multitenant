{{-- ===================================================
     Info Sidebar for Sale Returns
     Affiche des informations utiles et raccourcis
     =================================================== --}}

<div class="card mb-3">
    <div class="card-header bg-primary text-white">
        <h6 class="mb-0">
            <i class="fas fa-info-circle me-2"></i>Instructions
        </h6>
    </div>
    <div class="card-body">
        <h6 class="fw-bold">Créer un retour de vente</h6>
        <ol class="small mb-3">
            <li>Entrez l'ID de la vente</li>
            <li>Cliquez sur "Load Sale"</li>
            <li>Sélectionnez les articles à retourner</li>
            <li>Indiquez la quantité et la raison</li>
            <li>Validez le retour</li>
        </ol>

        <div class="alert alert-warning alert-sm">
            <i class="fas fa-exclamation-triangle me-1"></i>
            <small><strong>Note :</strong> Vous ne pouvez retourner que les quantités non déjà retournées.</small>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header bg-secondary text-white">
        <h6 class="mb-0">
            <i class="fas fa-list me-2"></i>Raisons de retour
        </h6>
    </div>
    <div class="card-body">
        <ul class="list-unstyled small mb-0">
            <li><i class="fas fa-circle text-danger fa-xs me-2"></i>Produit défectueux</li>
            <li><i class="fas fa-circle text-warning fa-xs me-2"></i>Erreur de commande</li>
            <li><i class="fas fa-circle text-info fa-xs me-2"></i>Changement d'avis client</li>
            <li><i class="fas fa-circle text-primary fa-xs me-2"></i>Produit endommagé</li>
            <li><i class="fas fa-circle text-secondary fa-xs me-2"></i>Autre</li>
        </ul>
    </div>
</div>

<div class="card">
    <div class="card-header bg-success text-white">
        <h6 class="mb-0">
            <i class="fas fa-question-circle me-2"></i>Besoin d'aide ?
        </h6>
    </div>
    <div class="card-body">
        <p class="small mb-2">
            En cas de problème, contactez le support ou consultez la documentation.
        </p>
        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-primary w-100 mb-2">
            <i class="fas fa-home me-1"></i>Retour au tableau de bord
        </a>
        <a href="{{ route('sales.returns.index') }}" class="btn btn-sm btn-outline-secondary w-100">
            <i class="fas fa-list me-1"></i>Liste des retours
        </a>
    </div>
</div>
```

---

## 🗂️ **Structure Complète des Fichiers à Créer**
```
resources/
└── views/
    ├── partials/
    │   ├── validation-errors.blade.php     ← CRÉER
    │   └── session-alerts.blade.php        ← CRÉER
    └── sales/
        └── returns/
            ├── create.blade.php                (existe déjà)
            └── partials/
                └── info-sidebar.blade.php      ← CRÉER