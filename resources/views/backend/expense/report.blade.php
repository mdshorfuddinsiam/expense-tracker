@extends('backend.layouts.admin-master')
@section('title', 'Expense Report')
@section('content')
@push('styles')
<!-- PLUGINS STYLES-->
<link href="{{ asset('backend') }}/assets/vendors/DataTables/datatables.min.css" rel="stylesheet" />
<style>
    .dropdown-menu>li>a {
        width: 80% !important;
    }
    .dropdown-item {
        width: 80% !important;
    }
</style>
@endpush

    <div class="page-content fade-in-up">
        <div class="ibox">
            <div class="ibox-head" style="display: flex; justify-content: space-between; align-items: center;">
                <div class="ibox-title" style="margin: 0;">Product Create</div>
                <a href="{{ route('expenses.index') }}" class="btn btn-info" style="margin-left: auto;">
                    Expense Manage
                </a>
            </div>
            <div class="ibox-body">
                {{-- @if(session()->has('message'))
                    <div class="alert alert-success">
                        {{ session()->get('message') }}
                    </div>
                @endif --}}

                <table class="table table-striped table-bordered table-hover" id="example-table" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report as $category => $amount)
                        <tr>
                            <td>{{ $category }}</td>
                            <td>{{ $amount }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total</th>
                            <th>{{ $total }}</th>
                        </tr>
                    </tfoot>
                </table>

                <canvas id="expenseChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>

@push('scripts')
    <!-- CHART PLUGINS-->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- PAGE LEVEL PLUGINS-->
    <script src="{{ asset('backend') }}/assets/vendors/DataTables/datatables.min.js" type="text/javascript"></script>
    <!-- PAGE LEVEL SCRIPTS-->
    <script type="text/javascript">
        $(function() {
            $('#example-table').DataTable({
                pageLength: 10,
                //"ajax": './assets/demo/data/table_data.json',
                /*"columns": [
                    { "data": "name" },
                    { "data": "office" },
                    { "data": "extn" },
                    { "data": "start_date" },
                    { "data": "salary" }
                ]*/
            });
        })
    </script>
    <script>
    $(document).ready(function() {
        let labels = {!! json_encode(array_keys($report)) !!};
        let data   = {!! json_encode(array_values($report)) !!};

        let ctx = $("#expenseChart");
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Monthly Expenses',
                    data: data,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    });
</script>
@endpush
@endsection

