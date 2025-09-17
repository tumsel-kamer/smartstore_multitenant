@extends('layouts.app')

@section('title', 'Create Global Order Return')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Create Global Order Return') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('orders-returns.store') }}">
                        @csrf
                        
                        <!-- Add your form fields here -->
                        <div class="form-group mb-3">
                            <label for="order_id" class="form-label">Order ID</label>
                            <input type="text" class="form-control @error('order_id') is-invalid @enderror" 
                                   id="order_id" name="order_id" value="{{ old('order_id') }}" required>
                            @error('order_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="reason" class="form-label">Return Reason</label>
                            <textarea class="form-control @error('reason') is-invalid @enderror" 
                                      id="reason" name="reason" rows="3" required>{{ old('reason') }}</textarea>
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <button type="submit" class="btn btn-primary">Create Return</button>
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection