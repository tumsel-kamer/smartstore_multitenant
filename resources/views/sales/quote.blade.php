@extends('layouts.app')

@section('title', 'Devis ' . $quote->quote_number)

@push('styles')
<style>
    .quote-container {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        padding: 30px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    
    .quote-header {
        text-align: center;
        margin-bottom: 30px;
        border-bottom: 2px solid #007bff;
        padding-bottom: 20px;
    }
    
    .company-info {
        text-align: center;
        margin-bottom: 20px;
    }
    
    .quote-info {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }
    
    .quote-info > div {
        flex: 1;
        min-width: 200px;
        margin-bottom: 15px;
    }
    
    .quote-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
    }
    
    .quote-table th,
    .quote-table td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: left;
    }
    
    .quote-table th {
        background-color: #f8f9fa;
        font-weight: bold;
    }
    
    .quote-table td.number {
        text-align: right;
    }
    
    .quote-totals {
        float: right;
        width: 300px;
        clear: both;
    }
    
    .quote-totals table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .quote-totals td {
        padding: 8px;
        border-bottom: 1px solid #ddd;
    }
    
    .quote-totals .total-row {
        font-weight: bold;
        font-size: 1.1em;
        background-color: #f8f9fa;
        border-top: 2px solid #007bff;
    }
    
    .quote-footer {
        margin-top: 50px;
        text-align: center;
        font-size: 0.9em;
        color: #666;
        clear: both;
    }
    
    .status-badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.8em;
        font-weight: bold;
    }
    
    .status-pending { background-color: #fff3cd; color: #856404; }
    .status-approved { background-color: #d4edda; color: #155724; }
    .status-rejected { background-color: #f8d7da; color: #721c24; }
    .status-expired { background-color: #e2e3e5; color: #495057; }
    
    .actions {
        margin-top: 30px;
        text-align: center;
    }
    
    @media print {
        body { margin: 0; font-size: 12px; }
        .no-print { display: none !important; }
        .quote-container { box-shadow: none; padding: 0; }
        .actions { display: none; }
    }
    
    @media (max-width: 768px) {
        .quote-info {
            flex-direction: column;
        }
        .quote-totals {
            float: none;
            width: 100%;
            margin-top: 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="quote-container">
    <!-- Company Information -->
    <div class="company-info no-print">
        @if($company ?? null)
            <h3>{{ $company->name }}</h3>
            <p>{{ $company->address }}</p>
            <p>Tél: {{ $company->phone }} | Email: {{ $company->email }}</p>
        @endif
    </div>

    <!-- Quote Header -->
    <div class="quote-header">
        <h1>DEVIS</h1>
        <h2>{{ $quote->quote_number }}</h2>
        <p>Date d'émission: {{ $quote->created_at->format('d/m/Y') }}</p>
        @if($quote->status ?? null)
            <span class="status-badge status-{{ $quote->status }}">
                {{ ucfirst($quote->status) }}
            </span>
        @endif
    </div>

    <!-- Quote Information -->
    <div class="quote-info">
        <div>
            <strong>Client:</strong><br>
            @if($quote->customer)
                {{ $quote->customer->name }}<br>
                @if($quote->customer->email)
                    Email: {{ $quote->customer->email }}<br>
                @endif
                @if($quote->customer->phone)
                    Tél: {{ $quote->customer->phone }}<br>
                @endif
                @if($quote->customer->address)
                    {{ $quote->customer->address }}
                @endif
            @else
                Client anonyme
            @endif
        </div>
        
        <div>
            <strong>Détails du devis:</strong><br>
            Numéro: {{ $quote->quote_number }}<br>
            Date: {{ $quote->created_at->format('d/m/Y') }}<br>
            @if($quote->valid_until)
                Valide jusqu'au: {{ $quote->valid_until->format('d/m/Y') }}<br>
            @else
                Validité: 30 jours<br>
            @endif
            @if($quote->user)
                Commercial: {{ $quote->user->name }}
            @endif
        </div>
    </div>

    <!-- Quote Items Table -->
    <table class="quote-table">
        <thead>
            <tr>
                <th style="width: 50%">Article</th>
                <th style="width: 10%">Qté</th>
                <th style="width: 15%">Prix unitaire</th>
                <th style="width: 10%">Remise</th>
                <th style="width: 15%">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($quote->items as $item)
            <tr>
                <td>
                    <strong>{{ $item->product->name ?? $item->product_name }}</strong>
                    @if($item->product && $item->product->code)
                        <br><small class="text-muted">Réf: {{ $item->product->code }}</small>
                    @endif
                    @if($item->description)
                        <br><small class="text-muted">{{ $item->description }}</small>
                    @endif
                </td>
                <td class="number">{{ number_format($item->quantity, 0, ',', ' ') }}</td>
                <td class="number">{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</td>
                <td class="number">
                    @if($item->discount_amount > 0)
                        {{ number_format($item->discount_amount, 0, ',', ' ') }} FCFA
                    @elseif($item->discount_percentage > 0)
                        {{ $item->discount_percentage }}%
                    @else
                        -
                    @endif
                </td>
                <td class="number">{{ number_format($item->total_price, 0, ',', ' ') }} FCFA</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted">Aucun article dans ce devis</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Quote Totals -->
    <div class="quote-totals">
        <table>
            <tr>
                <td>Sous-total:</td>
                <td class="number">{{ number_format($quote->subtotal_amount, 0, ',', ' ') }} FCFA</td>
            </tr>
            @if($quote->discount_amount > 0)
            <tr>
                <td>Remise globale:</td>
                <td class="number">-{{ number_format($quote->discount_amount, 0, ',', ' ') }} FCFA</td>
            </tr>
            @endif
            @if($quote->tax_amount > 0)
            <tr>
                <td>TVA ({{ $quote->tax_rate ?? 19.25 }}%):</td>
                <td class="number">{{ number_format($quote->tax_amount, 0, ',', ' ') }} FCFA</td>
            </tr>
            @endif
            @if($quote->shipping_amount > 0)
            <tr>
                <td>Frais de livraison:</td>
                <td class="number">{{ number_format($quote->shipping_amount, 0, ',', ' ') }} FCFA</td>
            </tr>
            @endif
            <tr class="total-row">
                <td><strong>TOTAL:</strong></td>
                <td class="number"><strong>{{ number_format($quote->total_amount, 0, ',', ' ') }} FCFA</strong></td>
            </tr>
        </table>
    </div>

    <!-- Notes and Terms -->
    @if($quote->notes || $quote->terms)
    <div style="clear: both; margin-top: 30px;">
        @if($quote->notes)
        <div class="mb-3">
            <strong>Notes:</strong><br>
            {{ $quote->notes }}
        </div>
        @endif
        
        @if($quote->terms)
        <div class="mb-3">
            <strong>Conditions:</strong><br>
            {!! nl2br(e($quote->terms)) !!}
        </div>
        @endif
    </div>
    @endif

    <!-- Footer -->
    <div class="quote-footer">
        <p>
            <strong>Validité:</strong> 
            @if($quote->valid_until)
                Ce devis est valable jusqu'au {{ $quote->valid_until->format('d/m/Y') }}.
            @else
                Ce devis est valable 30 jours à compter de sa date d'émission.
            @endif
        </p>
        
        @if($quote->payment_terms)
        <p><strong>Conditions de paiement:</strong> {{ $quote->payment_terms }}</p>
        @endif
        
        <p style="margin-top: 20px;">
            <em>Merci de votre confiance!</em>
        </p>
    </div>

    <!-- Action Buttons -->
    <div class="actions no-print">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Imprimer
        </button>
        
        @if(request()->routeIs('quotes.show'))
            <a href="{{ route('quotes.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
            
            @can('update', $quote)
            <a href="{{ route('quotes.edit', $quote) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Modifier
            </a>
            @endcan
            
            @if($quote->status === 'pending')
            <button onclick="convertToSale({{ $quote->id }})" class="btn btn-success">
                <i class="bi bi-check-circle"></i> Convertir en vente
            </button>
            @endif
        @else
            <button onclick="window.close()" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i> Fermer
            </button>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-print for popup windows
if (window.opener) {
    window.addEventListener('load', function() {
        setTimeout(() => window.print(), 500);
    });
}

// Convert quote to sale
function convertToSale(quoteId) {
    if (confirm('Êtes-vous sûr de vouloir convertir ce devis en vente?')) {
        // Store quote data in localStorage for the sales create page
        const quoteData = @json($quote->toArray());
        localStorage.setItem('pendingSaleFromQuote', JSON.stringify({
            customer_id: quoteData.customer_id,
            items: quoteData.items,
            subtotal: quoteData.subtotal_amount,
            tax_amount: quoteData.tax_amount,
            total_amount: quoteData.total_amount,
            notes: quoteData.notes
        }));
        
        // Redirect to sales create page
        window.location.href = '{{ route("sales.create") }}';
    }
}

// Print shortcut
document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && e.key === 'p') {
        e.preventDefault();
        window.print();
    }
});
</script>
@endpush