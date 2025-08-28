@extends('backend.layouts.admin-master')
@section('title', 'Expense Manage')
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
                <a href="{{ route('expenses.create') }}" class="btn btn-info" style="margin-left: auto;">
                    Create New
                </a>
            </div>
            <div class="ibox-body">

                @if(session()->has('message'))
                    <div class="alert alert-success">
                        {{ session()->get('message') }}
                    </div>
                @endif

                <table class="table table-striped table-bordered table-hover" id="example-table" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>Sl. No.</th>
                            <th>Title</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Category</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $expense)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $expense->title }}</td>
                            <td>{{ $expense->amount }}</td>
                            <td>{{ $expense->date }}</td>
                            <td>{{ $expense->category->name }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">No expenses found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@push('scripts')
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
@endpush
@endsection

