@props(['order', 'status', 'text', 'icon', 'class' => 'btn-primary'])

<form action="{{ route('orders.updateStatus', $order) }}" method="POST">
    @csrf
    @method('PATCH')
    <input type="hidden" name="status" value="{{ $status }}">
    <button type="submit" class="btn {{ $class }} w-100">
        <i class="fas {{ $icon }} me-2"></i>{{ $text }}
    </button>
</form>
