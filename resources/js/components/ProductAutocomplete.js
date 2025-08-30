// =====================================================================

// resources/js/components/ProductAutocomplete.js

/**
 * Composant d'autocomplétion pour les produits
 */
class ProductAutocomplete {
    constructor(inputElement, options = {}) {
        this.input = inputElement;
        this.api = new ProductSearchApi();
        this.options = {
            minChars: options.minChars || 2,
            debounceDelay: options.debounceDelay || 300,
            maxResults: options.maxResults || 10,
            context: options.context || 'general',
            onSelect: options.onSelect || (() => {}),
            onError: options.onError || ((error) => console.error(error)),
            template: options.template || this.defaultTemplate.bind(this),
            ...options
        };

        this.searchTimeout = null;
        this.resultsContainer = null;
        this.selectedIndex = -1;
        this.currentResults = [];

        this.init();
    }

    init() {
        this.createResultsContainer();
        this.bindEvents();
    }

    createResultsContainer() {
        this.resultsContainer = document.createElement('div');
        this.resultsContainer.className = 'product-autocomplete-results position-absolute bg-white border rounded shadow-lg w-100 d-none';
        this.resultsContainer.style.zIndex = '1050';
        this.resultsContainer.style.maxHeight = '300px';
        this.resultsContainer.style.overflowY = 'auto';

        // Insérer après l'input
        this.input.parentNode.insertBefore(this.resultsContainer, this.input.nextSibling);
    }

    bindEvents() {
        // Recherche avec debounce
        this.input.addEventListener('input', (e) => {
            clearTimeout(this.searchTimeout);
            const query = e.target.value.trim();

            if (query.length >= this.options.minChars) {
                this.searchTimeout = setTimeout(() => {
                    this.performSearch(query);
                }, this.options.debounceDelay);
            } else {
                this.hideResults();
            }
        });

        // Navigation au clavier
        this.input.addEventListener('keydown', (e) => {
            if (!this.resultsContainer.classList.contains('d-none')) {
                switch (e.key) {
                    case 'ArrowDown':
                        e.preventDefault();
                        this.navigateResults(1);
                        break;
                    case 'ArrowUp':
                        e.preventDefault();
                        this.navigateResults(-1);
                        break;
                    case 'Enter':
                        e.preventDefault();
                        this.selectCurrentResult();
                        break;
                    case 'Escape':
                        this.hideResults();
                        break;
                }
            }
        });

        // Cliquer sur un résultat
        this.resultsContainer.addEventListener('click', (e) => {
            const resultItem = e.target.closest('.autocomplete-item');
            if (resultItem) {
                const index = parseInt(resultItem.dataset.index);
                this.selectResult(index);
            }
        });

        // Cacher les résultats en cliquant ailleurs
        document.addEventListener('click', (e) => {
            if (!this.input.contains(e.target) && !this.resultsContainer.contains(e.target)) {
                this.hideResults();
            }
        });
    }

    async performSearch(query) {
        try {
            this.showLoading();

            const results = await this.api.search(query, {
                context: this.options.context,
                limit: this.options.maxResults,
                includeOutOfStock: this.options.includeOutOfStock
            });

            this.currentResults = results;
            this.displayResults(results);
        } catch (error) {
            this.options.onError(error);
            this.hideResults();
        }
    }

    showLoading() {
        this.resultsContainer.innerHTML = '<div class="p-3 text-center"><i class="fas fa-spinner fa-spin"></i> Recherche...</div>';
        this.resultsContainer.classList.remove('d-none');
    }

    displayResults(results) {
        if (results.length === 0) {
            this.resultsContainer.innerHTML = '<div class="p-3 text-muted">Aucun produit trouvé</div>';
        } else {
            this.resultsContainer.innerHTML = results.map((product, index) => 
                `<div class="autocomplete-item p-2 border-bottom cursor-pointer" data-index="${index}" style="cursor: pointer;">
                    ${this.options.template(product)}
                </div>`
            ).join('');
        }
        
        this.resultsContainer.classList.remove('d-none');
        this.selectedIndex = -1;
    }

    defaultTemplate(product) {
        const stockBadge = product.stock_quantity > 0 
            ? `<span class="badge badge-success">Stock: ${product.stock_quantity}</span>`
            : '<span class="badge badge-danger">Rupture</span>';
            
        return `
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong>${product.name}</strong>
                    <div class="text-muted">${product.description}</div>
                </div>
                <div>${stockBadge}</div>
            </div>
        `;        
    }
}
