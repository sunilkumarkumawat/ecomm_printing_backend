@extends('layout.app')
@section('title'){{('Dashboard')}}@endsection
@section('admins')
     <div class="row">
         
        {{-- 💰 Total Revenue --}}
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body text-center">
                    <img src="{{ asset('assets/images/5234299.png') }}" alt="icon" width="50" class="mb-2">
                    <h6 class="text-muted mb-1">Total Revenue</h6>
                    <h3 class="fw-bold text-success mb-0">₹ {{ number_format($totalRevenue, 2) }}</h3>
                </div>
            </div>
        </div>
         
        {{-- 🛍️ Total Products --}}
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body text-center">
                    <img src="{{ asset('assets/images/18188249.png') }}" alt="icon" width="50" class="mb-2">
                    <h6 class="text-muted mb-1">Total Products</h6>
                    <h3 class="fw-bold text-primary mb-0">{{ $totalProducts }}</h3>
                </div>
            </div>
        </div>
    
        {{-- ⏳ Pending Orders --}}
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body text-center">
                    <img src="{{ asset('assets/images/4903679.png') }}" alt="icon" width="50" class="mb-2">
                    <h6 class="text-muted mb-1">Pending Orders</h6>
                    <h3 class="fw-bold text-warning mb-0">{{ $pendingOrders }}</h3>
                </div>
            </div>
        </div>
    
        {{-- 📦 Ready to Ship Orders --}}
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body text-center">
                    <img src="{{ asset('assets/images/6828668.png') }}" alt="icon" width="50" class="mb-2">
                    <h6 class="text-muted mb-1">Ready to Ship</h6>
                    <h3 class="fw-bold text-info mb-0">{{ $readyToShipOrders }}</h3>
                </div>
            </div>
        </div>
    
        {{-- 🚚 Shipped Orders --}}
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body text-center">
                    <img src="{{ asset('assets/images/2271132.png') }}" alt="icon" width="50" class="mb-2">
                    <h6 class="text-muted mb-1">Shipped Orders</h6>
                    <h3 class="fw-bold text-success mb-0">{{ $shippedOrders }}</h3>
                </div>
            </div>
        </div>
    
        {{-- ❌ Cancelled Orders --}}
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body text-center">
                    <img src="{{ asset('assets/images/5486207.png') }}" alt="icon" width="50" class="mb-2">
                    <h6 class="text-muted mb-1">Cancelled Orders</h6>
                    <h3 class="fw-bold text-danger mb-0">{{ $cancelledOrders }}</h3>
                </div>
            </div>
        </div>
        
        {{-- Existing cards above this --}}
        <hr class="my-4">
        
        <div class="card shadow-sm border-0 rounded-3 p-3">
            <h5 class="mb-3 fw-bold">📊 Orders Summary (Last 30 Days)</h5>
            <canvas id="ordersChart" height="200"></canvas>
        </div>
    
    </div>
    
    <style>
        .card{
            margin-bottom: 12px;
        }
    </style>
    
    
    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('ordersChart').getContext('2d');
    
        const chart = new Chart(ctx, {
            type: 'line', // you can change to 'bar'
            data: {
                labels: {!! json_encode($dates->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'))) !!},
                datasets: [
                    {
                        label: 'Orders',
                        data: {!! json_encode($chartData['pending']) !!},
                        borderColor: '#f1c40f',
                        backgroundColor: 'rgba(241,196,15,0.3)',
                        fill: true,
                        tension: 0.3
                    },
                    {
                        label: 'Shipped',
                        data: {!! json_encode($chartData['shipped']) !!},
                        borderColor: '#2ecc71',
                        backgroundColor: 'rgba(46,204,113,0.3)',
                        fill: true,
                        tension: 0.3
                    },
                    {
                        label: 'Cancelled',
                        data: {!! json_encode($chartData['cancelled']) !!},
                        borderColor: '#e74c3c',
                        backgroundColor: 'rgba(231,76,60,0.3)',
                        fill: true,
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: { mode: 'index', intersect: false },
                stacked: false,
                plugins: {
                    legend: { position: 'top' },
                    title: { display: false }
                },
                scales: {
                        y: {
                            beginAtZero: true,
                            title: { display: true, text: 'Orders' },
                            ticks: {
                                stepSize: 1,     // 👈 ensures whole numbers only
                                precision: 1,    // 👈 removes decimals
                                callback: function(value) {
                                    return Number.isInteger(value) ? value : null;
                                }
                            }
                        },
                        x: {
                            title: { display: true, text: 'Date' }
                        }
                    }

            }
        });
    });
    </script>

@endsection