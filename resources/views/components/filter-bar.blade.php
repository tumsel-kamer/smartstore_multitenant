<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ $action }}" method="GET" class="row g-3 align-items-center">
            <div class="col-md-5">
                <label for="search" class="visually-hidden">Rechercher</label>
                <input type="text" name="search" id="search" class="form-control" placeholder="Rechercher par nom, SKU..." value="{{ $search }}">
            </div>
            <div class="col-md-4">
                <label for="category_id" class="visually-hidden">Catégorie</label>
                <select name="category_id" id="category_id" class="form-select">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex">
                <button type="submit" class="btn btn-primary me-2"><i class="fas fa-filter me-1"></i>Filtrer</button>
                @if($isFiltered)
                    <a href="{{ $action }}" class="btn btn-secondary"><i class="fas fa-times me-1"></i>Annuler</a>
                @endif
            </div>
        </form>
    </div>
</div>