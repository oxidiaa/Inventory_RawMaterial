@extends('layouts.app')

@section('page_title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm p-3">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-4 p-3 me-3 bg-primary-light text-primary">
                    <i data-feather="package" style="width: 28px; height: 28px;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small text-uppercase fw-bold letter-spacing-1">Total Materials</h6>
                    <h3 class="mb-0 text-bold">{{ $totalItems }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm p-3">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-4 p-3 me-3 bg-success-subtle text-success" style="background-color: rgba(25, 135, 84, 0.1);">
                    <i data-feather="database" style="width: 28px; height: 28px;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small text-uppercase fw-bold letter-spacing-1">Current Stock</h6>
                    <h3 class="mb-0 text-bold">{{ number_format($totalStock, 2) }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm p-3">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-4 p-3 me-3 bg-danger-subtle text-danger" style="background-color: rgba(220, 53, 69, 0.1);">
                    <i data-feather="alert-triangle" style="width: 28px; height: 28px;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small text-uppercase fw-bold letter-spacing-1">Low Stock Warning</h6>
                    <h3 class="mb-0 text-bold">{{ $lowStockItems }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-dark"><i data-feather="download" class="me-2 text-primary"></i> Recent Incoming Stock</h6>
                <a href="{{ route('incoming.index') }}" class="btn btn-sm btn-link text-decoration-none p-0 text-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 text-muted small text-uppercase font-weight-bold">Item Name</th>
                                <th class="py-3 text-muted small text-uppercase font-weight-bold">Quantity</th>
                                <th class="pe-4 py-3 text-muted small text-uppercase font-weight-bold">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentIncomes as $income)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm rounded-circle bg-light p-2 me-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i data-feather="box" class="text-primary" style="width: 16px; height: 16px;"></i>
                                            </div>
                                            <div>
                                                <div class="text-dark font-weight-500">{{ $income->material->item_name }}</div>
                                                <div class="text-muted small">Barcode: {{ $income->barcode }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-primary border px-2 py-1">+ {{ $income->quantity }} {{ $income->material->unit }}</span></td>
                                    <td class="pe-4 text-muted small">{{ \Carbon\Carbon::parse($income->arrival_date)->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">No recent incoming stock</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-dark"><i data-feather="upload" class="me-2 text-danger"></i> Recent Outgoing Stock</h6>
                <a href="{{ route('outgoing.index') }}" class="btn btn-sm btn-link text-decoration-none p-0 text-danger">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 text-muted small text-uppercase font-weight-bold">Item Name</th>
                                <th class="py-3 text-muted small text-uppercase font-weight-bold">Quantity</th>
                                <th class="pe-4 py-3 text-muted small text-uppercase font-weight-bold">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOutgoings as $outgoing)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm rounded-circle bg-light p-2 me-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i data-feather="box" class="text-danger" style="width: 16px; height: 16px;"></i>
                                            </div>
                                            <div>
                                                <div class="text-dark font-weight-500">{{ $outgoing->material->item_name }}</div>
                                                <div class="text-muted small">To: {{ $outgoing->destination ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-danger border px-2 py-1">- {{ $outgoing->quantity }} {{ $outgoing->material->unit }}</span></td>
                                    <td class="pe-4 text-muted small">{{ \Carbon\Carbon::parse($outgoing->release_date)->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">No recent outgoing stock</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
