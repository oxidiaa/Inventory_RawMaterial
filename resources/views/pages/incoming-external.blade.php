@extends('layouts.app')

@section('page_title', 'Stock External')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-6"><h4 class="mb-0">Stock External Management</h4></div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-body p-5 text-center">
                <div class="mb-4">
                    <i data-feather="external-link" class="text-primary" style="width: 64px; height: 64px;"></i>
                </div>
                <h5 class="text-dark fw-bold">External Stock Monitoring</h5>
                <p class="text-muted mx-auto" style="max-width: 500px;"> This page will display stock levels from external suppliers or third-party warehouses. Integrated tracking coming soon.</p>
                <div class="mt-4">
                    <button class="btn btn-outline-primary px-4 py-2 d-inline-flex align-items-center gap-2">
                        <i data-feather="refresh-cw" style="width: 18px; height: 18px;"></i> Sync External Data
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
