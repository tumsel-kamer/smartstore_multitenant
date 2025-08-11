<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ $action }}" method="GET" class="row g-3 align-items-center">
            <div class="col-md-3">
                <label for="search" class="visually-hidden">Rechercher</label>
                <input type="text" name="search" id="search" class="form-control" placeholder="Rechercher par nom, SKU..." value="{{ $search }}">
            </div>
            <div class="col-md-2">
                <label for="category_id" class="visually-hidden">Catégorie</label>
                <select name="category_id" id="category_id" class="form-select">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected($categoryId == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="stock_status" class="visually-hidden">Statut du stock</label>
                <select name="stock_status" id="stock_status" class="form-select">
                    <option value="">Tous les statuts</option>
                    <option value="in_stock" @selected($stockStatus == 'in_stock')>En stock</option>
                    <option value="out_of_stock" @selected($stockStatus == 'out_of_stock')>Rupture de stock</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="date_from" class="visually-hidden">Date d'entrée</label>
                <div class="input-group">
                    <input type="date" name="date_from" id="date_from" class="form-control" value="{{ $dateFrom }}" title="Date de début">
                    <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}" title="Date de fin">
                </div>
            </div>
            <div class="col-md-2 d-flex">
                <button type="submit" class="btn btn-primary me-2"><i class="fas fa-filter me-1"></i>Filtrer</button>
                @if($isFiltered)
                    <a href="{{ $action }}" class="btn btn-secondary"><i class="fas fa-times me-1"></i>Annuler</a>
                @endif
            </div>
        </form>
    </div>
</div>