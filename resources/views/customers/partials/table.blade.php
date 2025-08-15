@if($customers->isEmpty())
    <div class="alert alert-info">
        No customers found.
    </div>
@else
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>
                    <a href="{{ route('customers.index', array_merge(request()->query(), ['sort' => 'name', 'direction' => request('direction') === 'asc' && request('sort') === 'name' ? 'desc' : 'asc'])) }}">
                        Name @if(request('sort') === 'name') {{ request('direction') === 'asc' ? '↑' : '↓' }} @endif
                    </a>
                </th>
                <th>
                    <a href="{{ route('customers.index', array_merge(request()->query(), ['sort' => 'email', 'direction' => request('direction') === 'asc' && request('sort') === 'email' ? 'desc' : 'asc'])) }}">
                        Email @if(request('sort') === 'email') {{ request('direction') === 'asc' ? '↑' : '↓' }} @endif
                    </a>
                </th>
                <th>Phone</th>
                <th>
                    <a href="{{ route('customers.index', array_merge(request()->query(), ['sort' => 'created_at', 'direction' => request('direction') === 'asc' && request('sort') === 'created_at' ? 'desc' : 'asc'])) }}">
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
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td>{{ $customer->created_at->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{ $customers->appends(request()->query())->links() }}
    </div>
@endif
