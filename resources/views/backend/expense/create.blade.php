@extends('backend.layouts.admin-master')
@section('title', 'Expense Create')
@section('content')
@push('styles')
<link href="{{ asset('backend') }}/assets/vendors/summernote/dist/summernote.css" rel="stylesheet" />
@endpush

    <div class="row">
        <div class="col-md-12">
            <div class="ibox">
                <div class="ibox-head d-flex justify-content-between align-items-center">
                    <div class="ibox-title">Create Expense</div>
                    <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-dark">Back to List</a>
                </div>

                <div class="ibox-body">
                    {{-- @if(session('message'))
                        <div class="alert alert-success">{{ session('message') }}</div>
                    @endif --}}

                    <form action="{{ route('expenses.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Title -->
                        <div class="form-group">
                            <label for="title">Title <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                name="title" 
                                id="title" 
                                value="{{ old('title') }}" 
                                class="form-control @error('title') is-invalid @enderror"
                                placeholder="Enter Title">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        

                        <!-- Amount -->
                        <div class="form-group">
                            <label for="amount">Amount <span class="text-danger">*</span></label>
                            <input 
                                type="number" 
                                name="amount" 
                                id="amount"
                                step="0.01" 
                                value="{{ old('amount') }}" 
                                class="form-control @error('amount') is-invalid @enderror"placeholder="Enter Amount">
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Date -->
                        <div class="form-group">
                            <label for="date">Date <span class="text-danger">*</span></label>
                            <input 
                                type="date" 
                                name="date" 
                                id="date"
                                step="0.01" 
                                value="{{ old('date', date('Y-m-d')) }}" 
                                class="form-control @error('date') is-invalid @enderror">
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="form-group">
                            <label for="category_id">Category <span class="text-danger">*</span></label>
                            <select 
                                name="category_id" 
                                id="category_id" 
                                class="form-control @error('category_id') is-invalid @enderror">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        

                        <!-- Submit -->
                        <div class="form-group text-right">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Add Expense
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
    <script src="{{ asset('backend') }}/assets/vendors/summernote/dist/summernote.min.js" type="text/javascript"></script>
    <!-- PAGE LEVEL SCRIPTS-->
    <script type="text/javascript">
        $(function() {
            $('#summernote').summernote();
            $('#summernote_air').summernote({
                airMode: true
            });
        });
    </script>
@endpush
@endsection