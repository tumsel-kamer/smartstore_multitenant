@props([
    'title' => null,
    'actions' => null,
    'footer' => null,
])

<div {{ $attributes->merge(['class' => 'card shadow']) }}>
    @if ($title)
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">{!! $title !!}</h6>
            {{ $actions }}
        </div>
    @endif

    <div class="card-body">
        {{ $slot }}
    </div>

    @if ($footer)
        <div class="card-footer">{{ $footer }}</div>
    @endif
</div>