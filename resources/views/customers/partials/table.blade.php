@if($customers->isEmpty())
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        No customers found.
    </div>
@else
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>
                    <a href="{{ route('customers.index', array_merge(request()->query(), ['sort' => 'customer_code', 'direction' => request('direction') === 'asc' && request('sort') === 'customer_code' ? 'desc' : 'asc'])) }}" class="text-white text-decoration-none">
                        Code @if(request('sort') === 'customer_code') {{ request('direction') === 'asc' ? '↑' : '↓' }} @endif
                    </a>
                </th>
                <th>
                    <a href="{{ route('customers.index', array_merge(request()->query(), ['sort' => 'name', 'direction' => request('direction') === 'asc' && request('sort') === 'name' ? 'desc' : 'asc'])) }}" class="text-white text-decoration-none">
                        Name @if(request('sort') === 'name') {{ request('direction') === 'asc' ? '↑' : '↓' }} @endif
                    </a>
                </th>
                <th>Type</th>
                <th>
                    <a href="{{ route('customers.index', array_merge(request()->query(), ['sort' => 'email', 'direction' => request('direction') === 'asc' && request('sort') === 'email' ? 'desc' : 'asc'])) }}" class="text-white text-decoration-none">
                        Email @if(request('sort') === 'email') {{ request('direction') === 'asc' ? '↑' : '↓' }} @endif
                    </a>
                </th>
                <th>Phone</th>
                <th>
                    <a href="{{ route('customers.index', array_merge(request()->query(), ['sort' => 'status', 'direction' => request('direction') === 'asc' && request('sort') === 'status' ? 'desc' : 'asc'])) }}" class="text-white text-decoration-none">
                        Status @if(request('sort') === 'status') {{ request('direction') === 'asc' ? '↑' : '↓' }} @endif
                    </a>
                </th>
                <th>
                    <a href="{{ route('customers.index', array_merge(request()->query(), ['sort' => 'created_at', 'direction' => request('direction') === 'asc' && request('sort') === 'created_at' ? 'desc' : 'asc'])) }}" class="text-white text-decoration-none">
                        Created At @if(request('sort') === 'created_at') {{ request('direction') === 'asc' ? '↑' : '↓' }} @endif
                    </a>
                </th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $customer)
                <tr>
                    <td>{{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}</td>
                    <td>
                        <code class="bg-light px-2 py-1 rounded">{{ $customer->customer_code }}</code>
                    </td>
                    <td>
                        <strong>{{ $customer->display_name ?? $customer->name }}</strong>
                        @if($customer->company_name && $customer->type === 'individual')
                            <br><small class="text-muted">{{ $customer->company_name }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $customer->type === 'company' ? 'bg-info' : 'bg-secondary' }}">
                            {{ ucfirst($customer->type ?? 'Unknown') }}
                        </span>
                    </td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->phone ?: $customer->mobile }}</td>
                    <td>
                        {{-- ✅ Proper enum handling for status --}}
                        @if($customer->status)
                            <span class="badge {{ $customer->status->badgeClass() }}">
                                {{ $customer->status->label() }}
                            </span>
                        @else
                            <span class="badge bg-secondary">Unknown</span>
                        @endif
                    </td>
                    <td>{{ $customer->created_at->format('Y-m-d') }}</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-info" title="View Customer">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-warning" title="Edit Customer">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('customers.destroy', $customer->id) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this customer?')" title="Delete Customer">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{ $customers->appends(request()->query())->links() }}
    </div>
@endif