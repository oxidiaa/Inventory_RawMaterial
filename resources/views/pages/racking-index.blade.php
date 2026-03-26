@extends('layouts.app')

@section('page_title', 'Racking System')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-6"><h4 class="mb-0">Racking & Shelf Management</h4></div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-body p-5 text-center">
                <div class="mb-4 text-center">
                    <i data-feather="grid" class="text-primary" style="width: 64px; height: 64px;"></i>
                </div>
                <h5 class="text-dark fw-bold">Racking Layout and Monitoring</h5>
                <p class="text-muted mx-auto" style="max-width: 500px;"> Visualization of warehouse racking positions and item localization. This module helps in space optimization and picking efficiency.</p>
                <div class="mt-4">
                    <button class="btn btn-primary px-4 py-2 d-inline-flex align-items-center gap-2">
                        <i data-feather="plus" style="width: 18px; height: 18px;"></i> Add New Rack
                    </button>
                    <button class="btn btn-outline-secondary px-4 py-2 d-inline-flex align-items-center gap-2">
                        <i data-feather="eye" style="width: 18px; height: 18px;"></i> View Layout
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
