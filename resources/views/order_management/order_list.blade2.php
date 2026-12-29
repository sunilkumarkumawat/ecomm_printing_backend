@extends('layout.app')
@section('title'){{ 'Order List' }}@endsection

@section('admins')
@php use Illuminate\Support\Str; @endphp
<div class="row">
    <div class="col-md-12">
        <div class="card card-orange-outline">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Order List</h4>
            </div>

            <div class="card-body table-responsive">
            
                <ul class="nav nav-tabs mb-3" id="orderTabs">
                    <li class="nav-item">
                        <a class="nav-link active" data-status="pending" href="#">
                            Pending ({{ $orders->where('status','pending')->count() }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-status="ready_to_ship" href="#">
                            Ready to Ship ({{ $orders->whereNotIn('status',['pending','cancelled','shipped'])->count() }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-status="shipped" href="#">
                            Shipped ({{ $orders->where('status','shipped')->count() }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-status="cancelled" href="#">
                            Cancelled ({{ $orders->where('status','cancelled')->count() }})
                        </a>
                    </li>
                </ul>
            
                <table class="table table-bordered table-striped align-middle" id="ordersTable">
                    <thead class="table-dark">
                        <tr>
                            <th>SR</th>
                            <th>Order ID</th>
                            <th>Order Date</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Payment Screenshot</th>
                            <th>Items</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $key => $order)
                            @php
                                // Fix image path dynamically
                                $imagePath = $order->payment_screenshot
                                    ? (Str::startsWith($order->payment_screenshot, ['http', 'https'])
                                        ? $order->payment_screenshot
                                        : (file_exists(public_path($order->payment_screenshot))
                                            ? asset($order->payment_screenshot)
                                            : asset('storage/' . ltrim($order->payment_screenshot, '/'))))
                                    : null;
                            @endphp

                            <tr class="order-row" data-status="{{ $order->status }}">
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $order->order_id }}</td>
                                <td>{{ $order->created_at }}</td>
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
                                            @foreach(['processing','packed','out_for_delivery','returned','refunded','shipped'] as $status)
                                                <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                                                    {{ ucfirst(str_replace('_',' ',$status)) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($imagePath)
                                        <a href="{{ $imagePath }}" target="_blank">
                                            <img src="{{ $imagePath }}" width="60" height="60" class="rounded border" alt=" Error Image">
                                        </a>
                                        <br>
                                        <a href="{{ $imagePath }}" download class="btn btn-sm btn-outline-primary mt-1">
                                            <i class="fa fa-download"></i> Download
                                        </a>
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                 <td>
                                <button class="btn btn-sm btn-primary viewItems" data-id="{{ $order->id }}">
                                    Order Items
                                </button>
                                 </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No Orders Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="itemsModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Order Items</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <h6 id="modalOrderId"></h6>

        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Product</th>
              <th>Brand</th>
              <th>Qty</th>
              <th>Price</th>
              <th>discount</th>
              <th>Custom Image</th>
            </tr>
          </thead>
          <tbody id="itemsTableBody"></tbody>
        </table>

      </div>

    </div>
  </div>
</div>

{{--JavaScript --}}
<script>
$(document).ready(function() {

    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "3000"
    };

    // Tab click filtering
    $('#orderTabs .nav-link').click(function(e) {
        e.preventDefault();
        $('#orderTabs .nav-link').removeClass('active');
        $(this).addClass('active');

        const selected = $(this).data('status');
        $('.order-row').hide();

        if (selected === 'ready_to_ship') {
            $('.order-row').filter(function() {
                const s = $(this).data('status');
                return s !== 'pending' && s !== 'cancelled' && s !== 'shipped';
            }).show();
        } else {
            $('.order-row[data-status="' + selected + '"]').show();
        }
    });

    // Accept Order
    $('.acceptOrder').click(function() {
        let id = $(this).data('id');
        if(!confirm('Accept this order?')) return;

        $.ajax({
            url: `/orders/${id}/update-status`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                status: 'processing'
            },
            success: function(res) {
                toastr.success('Order accepted successfully!');
                setTimeout(() => location.reload(), 1000);
            },
            error: function() {
                toastr.error('Error updating order!');
            }
        });
    });

    //Cancel Order
    $('.cancelOrder').click(function() {
        let id = $(this).data('id');
        if(!confirm('Are you sure you want to cancel this order?')) return;

        $.ajax({
            url: `/orders/${id}/update-status`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                status: 'cancelled'
            },
            success: function(res) {
                toastr.warning('Order cancelled!');
                setTimeout(() => location.reload(), 1000);
            },
            error: function() {
                toastr.error('Error updating order!');
            }
        });
    });

    //Dropdown Change
    $('.orderStatus').change(function() {
        let id = $(this).data('id');
        let status = $(this).val();

        if(!confirm('Change status to "' + status.replace(/_/g, ' ') + '"?')) {
            $(this).val($(this).find('option[selected]').val());
            return;
        }

        $.ajax({
            url: `/orders/${id}/update-status`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                status: status
            },
            success: function(res) {
                toastr.success(res.message);
                setTimeout(() => location.reload(), 1000);
            },
            error: function() {
                toastr.error('Error updating status!');
            }
        });
    });

    // Show only pending by default
    $('.order-row').hide();
    $('.order-row[data-status="pending"]').show();
});


document.addEventListener("click", function(e) {

    if (e.target.classList.contains("viewItems")) {

        let orderId = e.target.dataset.id;

        fetch("{{ url('order-items') }}/" + orderId)
            .then(res => res.json())
            .then(data => {

                // SET ORDER ID
                document.getElementById("modalOrderId").innerHTML =
                    "Order ID: " + data.items[0].order_ids;

                // SET TABLE DATA
                let html = "";
                data.items.forEach(row => {
                    
                    let img = row.image 
                        ? `/public/${row.image}` 
                        : '';
                        
                        
                    html += `
                        <tr>
                            <td>${row.product_name ?? 'N/A'}</td>
                            <td>${row.brand_name ?? 'N/A'}</td>
                            <td>${row.qty}</td>
                            <td>₹ ${row.price}</td>
                            <td>₹ ${row.discount}</td>
                            <td>
                             <a href="${img}" target="_blank">
                                             <img src="${img}" width="60" height="60" class="rounded border">
                                        </a>
                              
                            </td>
                        </tr>
                    `;
                });
                document.getElementById("itemsTableBody").innerHTML = html;

                new bootstrap.Modal(document.getElementById('itemsModal')).show();
            });
    }
});



</script>
@endsection
