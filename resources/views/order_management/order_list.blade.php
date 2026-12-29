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
            Ready to Ship ({{ $orders->whereIn('status',['processing','packed'])->count() }})
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" data-status="shipped" href="#">
            Shipped ({{ $orders->where('status','shipped')->count() }})
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" data-status="out_for_delivery" href="#">
            Out for Delivery ({{ $orders->where('status','out_for_delivery')->count() }})
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" data-status="delivered" href="#">
            Delivered ({{ $orders->where('status','delivered')->count() }})
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" data-status="returned" href="#">
            Returned ({{ $orders->where('status','returned')->count() }})
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" data-status="refunded" href="#">
            Refunded ({{ $orders->where('status','refunded')->count() }})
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
                                            ? url($order->payment_screenshot)
                                            : url('storage/' . ltrim($order->payment_screenshot, '/'))))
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

    @else
        <select class="form-select form-select-sm orderStatus" data-id="{{ $order->id }}">
            @foreach([
                'processing',
                'packed',
                'shipped',
                'out_for_delivery',
                'delivered',
                'returned',
                'refunded'
            ] as $status)
                <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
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
  <div class="modal-dialog modal-xl">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Order Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <!-- Order Summary Section -->
        <div class="card mb-3">
          <div class="card-header bg-light">
            <h6 class="mb-0">Order Summary</h6>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <p><strong>Order ID:</strong> <span id="modalOrderId"></span></p>
                <p><strong>Order Date:</strong> <span id="modalOrderDate"></span></p>
                <p><strong>Total Amount:</strong> <span id="modalTotalAmount" class="text-primary fw-bold"></span></p>
              </div>
              <div class="col-md-6">
                <p><strong>Status:</strong> <span id="modalOrderStatus"></span></p>
              </div>
            </div>
          </div>
        </div>

        <!-- Shipping Address Section -->
        <div class="card mb-3">
          <div class="card-header bg-light">
            <h6 class="mb-0">Shipping Address</h6>
          </div>
          <div class="card-body">
            <p id="modalShippingAddress" class="mb-0"></p>
          </div>
        </div>

        <!-- Order Items Section -->
        <div class="card mb-3">
          <div class="card-header bg-light">
            <h6 class="mb-0">Order Items</h6>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered table-sm">
                <thead class="table-light">
                  <tr>
                    <th>Product</th>
                    <th>Color/Type</th>
                    <th>Qty</th>
                    <th>Selling Price</th>
                    <th>Subtotal</th>
                  </tr>
                </thead>
                <tbody id="itemsTableBody"></tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Customizable Products Section -->
        <div id="customizableSection" style="display: none;">
          <div class="card mb-3">
            <div class="card-header bg-light">
              <h6 class="mb-0">Custom Designs</h6>
            </div>
            <div class="card-body" id="customizableContent"></div>
          </div>
        </div>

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

        // Fetch complete order details from API
        fetch("{{ url('/getOrderDetail') }}/" + orderId)
            .then(res => res.json())
            .then(data => {

                if (!data.status || !data.data) {
                    alert('Error loading order details');
                    return;
                }

                const order = data.data;

                // Set Order Summary
                document.getElementById("modalOrderId").innerHTML = order.order_id;
                document.getElementById("modalOrderDate").innerHTML = new Date(order.order_date).toLocaleDateString();
                document.getElementById("modalTotalAmount").innerHTML = '₹ ' + parseFloat(order.total_amount).toFixed(2);
                document.getElementById("modalOrderStatus").innerHTML = `<span class="badge bg-primary">${order.status}</span>`;

                // Set Shipping Address
                document.getElementById("modalShippingAddress").innerHTML = order.user_address || 'N/A';

                // Set Order Items
                let itemsHtml = "";
                let hasCustomizable = false;
                let customizableHtml = "";

                order.items.forEach((item, idx) => {
                    const variantParts = [];
                    if (item.color) variantParts.push(item.color);
                    if (item.size) variantParts.push(item.size);
                    const variantText = variantParts.length ? variantParts.join(' / ') : 'N/A';

                    itemsHtml += `
                        <tr>
                            <td>${item.product_name || 'N/A'}</td>
                            <td>${variantText}</td>
                            <td>${item.quantity}</td>
                            <td>₹ ${parseFloat(item.price).toFixed(2)}</td>
                            <td>₹ ${(parseFloat(item.quantity) * parseFloat(item.price)).toFixed(2)}</td>
                        </tr>
                    `;

                    console.log('Item:', item.product_name, 'Customizable:', item.customizable, 'Mockup ID:', item.mockup_id, 'Mockup Images:', item.mockup_images);

                    // Check if product is customizable - convert to lowercase for comparison
                    const isCustomizable = String(item.customizable).toLowerCase() === 'yes' || item.customizable === 1;

                    if (isCustomizable && item.mockup_images && item.mockup_images.length > 0) {
                        hasCustomizable = true;

                        // Loop through ALL mockup images for this product
                        item.mockup_images.forEach((designSet, designIdx) => {
                            customizableHtml += `
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-3">${item.product_name} - Design ${designIdx + 1}</h6>
                                    <div class="row">
                            `;

                            // Show mockup image if available
                            if (designSet.mockup_image) {
                                customizableHtml += `
                                    <div class="col-md-6 mb-3">
                                        <div class="card">
                                            <div class="card-header bg-secondary text-white p-2">
                                                <small class="fw-bold">Mockup Design</small>
                                            </div>
                                            <div class="card-body text-center p-2">
                                                <img src="${designSet.mockup_image}" class="img-fluid rounded" style="max-height: 300px;" alt="Mockup Design" onerror="this.src='/images/no-image.png'">
                                            </div>
                                            <div class="card-footer p-2 text-center">
                                                <a href="${designSet.mockup_image}" download class="btn btn-sm btn-primary">
                                                    <i class="fa fa-download"></i> Download
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            }

                            // Show design image if available
                            if (designSet.design_image) {
                                customizableHtml += `
                                    <div class="col-md-6 mb-3">
                                        <div class="card">
                                            <div class="card-header bg-secondary text-white p-2">
                                                <small class="fw-bold">Design File</small>
                                            </div>
                                            <div class="card-body text-center p-2">
                                                <img src="${designSet.design_image}" class="img-fluid rounded" style="max-height: 300px;" alt="Design File" onerror="this.src='/images/no-image.png'">
                                            </div>
                                            <div class="card-footer p-2 text-center">
                                                <a href="${designSet.design_image}" download class="btn btn-sm btn-primary">
                                                    <i class="fa fa-download"></i> Download
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            }

                            customizableHtml += `
                                    </div>
                                </div>
                            `;
                        });
                    }
                });

                document.getElementById("itemsTableBody").innerHTML = itemsHtml;

                // Show/hide customizable section
                if (hasCustomizable) {
                    document.getElementById("customizableSection").style.display = "block";
                    document.getElementById("customizableContent").innerHTML = customizableHtml;
                } else {
                    document.getElementById("customizableSection").style.display = "none";
                    document.getElementById("customizableContent").innerHTML = "";
                }

                new bootstrap.Modal(document.getElementById('itemsModal')).show();
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Error loading order details');
            });
    }
});



</script>
@endsection
