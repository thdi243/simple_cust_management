@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">Dashboard</h1>
            <div id="customer-stats-chart" style="max-width: auto; height: 300px; margin: auto;"></div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $.ajax({
                url: '{{ route('dashboard.customer.stats') }}',
                method: 'GET',
                success: function(data) {
                    console.log("Customer stats data:", data);
                    var options = {
                        chart: {
                            type: 'bar'
                        },
                        series: [{
                            name: 'Customers',
                            data: [data.new, data.loyal]
                        }],
                        xaxis: {
                            categories: ['New Customers', 'Loyal Customers']
                        },
                        title: {
                            text: 'Customer Statistics',
                            align: 'center'
                        },
                        colors: ['#28a745', '#007bff'], // Hijau untuk 'New', Biru untuk 'Loyal'
                        plotOptions: {
                            bar: {
                                distributed: true // Membuat warna berbeda untuk setiap bar
                            }
                        }
                    };

                    var chart = new ApexCharts(document.querySelector("#customer-stats-chart"),
                        options);
                    chart.render();
                },
                error: function(error) {
                    console.error("Error fetching customer stats:", error);
                }
            });
        });
    </script>
@endsection
