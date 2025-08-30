@props([
    'headers' => [],       // array de colonnes ex: ['Nom', 'Email', 'Date']
    'rows' => [],          // collection de données
    'emptyMessage' => 'Aucune donnée disponible.',
    'format' => null,      // callback facultatif pour formater les données
])

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                @foreach($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($headers as $key => $header)
                        <td>
                            {{-- Si un callback de format est défini --}}
                            @if($format && is_callable($format))
                                {{ $format($row, $key) }}
                            @else
                                {{ $row[$key] ?? '' }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headers) }}" class="text-center text-muted">
                        {{ __($emptyMessage) }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination si rows est une instance de LengthAwarePaginator --}}
@if(method_exists($rows, 'links'))
    <div class="mt-3">
        {{ $rows->links() }}
    </div>
@elseif(method_exists($rows, 'onFirstPage') && method_exists($rows, 'hasMorePages'))
    {{-- Pour la pagination simple --}}
    <div class="mt-3 d-flex justify-content-between">
        @if($rows->onFirstPage())
            <span class="btn btn-outline-secondary disabled">Précédent</span>
        @else
            <a href="{{ $rows->previousPageUrl() }}" class="btn btn-outline-primary">
                Précédent
            </a>
        @endif
        
        @if($rows->hasMorePages())
            <a href="{{ $rows->nextPageUrl() }}" class="btn btn-outline-primary">
                Suivant
            </a>
        @else
            <span class="btn btn-outline-secondary disabled">Suivant</span>
        @endif
    </div>
@endif
