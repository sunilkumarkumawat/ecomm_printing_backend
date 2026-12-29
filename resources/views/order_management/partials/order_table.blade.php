<table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
        <tr>
            <th>SR</th>
            <th>Customer Name</th>
            <th>Order ID</th>
            <th>Order Date</th>
            <th>Total Amount</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $key => $order)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $order->customer_name ?? 'N/A' }}</td>
                <td>{{ $order->order_id }}</td>
                <td>{{ $order->order_date }}</td>
                <td>₹ {{ number_format($order->total_amount, 2) }}</td>
                <td>
                    @if($order->status === 'pending')
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-success acceptOrder" data-id="{{ $order->id }}">Accept</button>
                            <button class="btn btn-sm btn-danger cancelOrder" data-id="{{ $order->id }}">Cancel</button>
                        </div>
                    @elseif($order->status === 'cancelled')
                        <span class="badge bg-danger">Cancelled</span>
                    @elseif($order->status === 'shipped')
                        <span class="badge bg-primary">Shipped</span>
                    @else
                        <select class="form-select form-select-sm orderStatus" data-id="{{ $order->id }}">
                            @foreach(['processing','packed','shipped'] as $status)
                                <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_',' ',$status)) }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">No Orders Found</td>
            </tr>
        @endforelse
    </tbody>
</table>
