@props(['status'])

@php
$alertClass = null;
$iconClass = null;
$message = null;

switch ($status) {
    case \App\Enums\OrderStatus::DELIVERED:
        $alertClass = 'alert-success';
        $iconClass = 'fa-check-circle';
        $message = 'Cette commande est complétée.';
        break;
    case \App\Enums\OrderStatus::CANCELLED:
        $alertClass = 'alert-danger';
        $iconClass = 'fa-times-circle';
        $message = 'Cette commande a été annulée.';
        break;
}
@endphp

@if($alertClass)
<div class="alert {{ $alertClass }} text-center">
    <i class="fas {{ $iconClass }} fa-2x mb-2"></i><br>
    {{ $message }}
</div>
@endif