@extends('layouts.app') {{-- Assuming you have a main layout file --}}

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Block a New IP Address</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">IP Details</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.blocked-ips.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="ip_address">IP Address</label>
                    <input type="text" class="form-control @error('ip_address') is-invalid @enderror" id="ip_address" name="ip_address" value="{{ old('ip_address') }}" required>
                    @error('ip_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="reason">Reason (Optional)</label>
                    <textarea class="form-control @error('reason') is-invalid @enderror" id="reason" name="reason" rows="3">{{ old('reason') }}</textarea>
                    @error('reason')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-lock"></i> Block IP
                    </button>
                    <a href="{{ route('admin.blocked-ips.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
