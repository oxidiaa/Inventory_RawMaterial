@extends('layouts.app')

@section('page_title', 'Inventory Stock Control')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-6">
        <h4 class="mb-1 text-bold">Production Report</h4>
        <p class="text-muted small mb-0">Monitor real-time stock levels and material status.</p>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-dark"><i data-feather="activity" class="me-2 text-primary"></i> Current Stock Levels</h6>
        <div class="d-flex gap-2">
            <input type="text" class="form-control form-control-sm" placeholder="Search item...">
            <button class="btn btn-sm btn-outline-secondary"><i data-feather="filter" style="width: 14px; height: 14px;"></i></button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">No.</th>
                        <th>Material Item</th>
                        <th>Barcode</th>
                        <th>Current Stock</th>
                        <th>Min. Stock</th>
                        <th class="pe-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inventories as $index => $inventory)
                        <tr>
                            <td class="ps-4 text-muted small">{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $inventory->material->item_name }}</td>
                            <td><code>{{ $inventory->material->item_code }}</code></td>
                            <td>
                                <span class="h6 mb-0 {{ $inventory->current_stock <= $inventory->material->min_stock ? 'text-danger' : 'text-success' }}">
                                    {{ $inventory->current_stock }} {{ $inventory->material->unit }}
                                </span>
                            </td>
                            <td>{{ $inventory->material->min_stock }} {{ $inventory->material->unit }}</td>
                            <td class="pe-4 text-center">
                                @if($inventory->current_stock <= 0)
                                    <span class="badge bg-danger rounded-pill px-3 py-2">Out of Stock</span>
                                @elseif($inventory->current_stock <= $inventory->material->min_stock)
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Low Stock</span>
                                @else
                                    <span class="badge bg-success rounded-pill px-3 py-2">Safe</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i data-feather="database" style="width: 48px; height: 48px; opacity: 0.2;" class="mb-2 d-block mx-auto"></i>
                                No stock data available. Add materials and incoming stock to see them here.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
