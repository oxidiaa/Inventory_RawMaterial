@extends('layouts.app')

@section('page_title', 'Pengeluaran Item Raw Material')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-6">
        <h4 class="mb-1 text-bold">Pengeluaran Item</h4>
        <p class="text-muted small mb-0">Record and monitor items released for production or delivery.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 sticky-top" style="top: 80px; z-index: 100;">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center">
                <i data-feather="maximize" class="me-2 text-danger"></i> <h6 class="m-0 font-weight-bold text-dark">Release Item</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('outgoing.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="barcode" class="form-label fw-bold">Scan Barcode</label>
                        <div class="input-group border rounded p-1">
                            <span class="input-group-text border-0 bg-white"><i data-feather="camera"></i></span>
                            <input type="text" name="barcode" id="barcode" class="form-control border-0 ps-0" placeholder="Scan or type barcode" required autofocus>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="quantity" class="form-label fw-bold">Quantity Released</label>
                        <input type="number" name="quantity" id="quantity" class="form-control" placeholder="0.00" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label for="destination" class="form-label fw-bold small text-muted">Destination (Optional)</label>
                        <input type="text" name="destination" id="destination" class="form-control" placeholder="e.g. Production Line 1">
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-danger d-flex align-items-center justify-content-center gap-2">
                            <i data-feather="minus-circle" style="width: 18px; height: 18px;"></i> Release Stock
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-dark"><i data-feather="list" class="me-2 text-danger"></i> Recent Outgoing Logs</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Item Name</th>
                                <th>Barcode</th>
                                <th>Quantity</th>
                                <th>Destination</th>
                                <th class="pe-4">Release Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($outgoings as $outgoing)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm rounded-circle bg-light p-2 me-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i data-feather="box" class="text-danger" style="width: 16px; height: 16px;"></i>
                                            </div>
                                            <div>
                                                <div class="text-dark font-weight-bold">{{ $outgoing->material->item_name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><code>{{ $outgoing->barcode }}</code></td>
                                    <td><span class="badge bg-light text-danger border px-2 py-1">- {{ $outgoing->quantity }} {{ $outgoing->material->unit }}</span></td>
                                    <td class="text-muted small">{{ $outgoing->destination ?? '-' }}</td>
                                    <td class="pe-4 text-muted small">{{ \Carbon\Carbon::parse($outgoing->release_date)->format('d M Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">No outgoing transactions recorded today.</td>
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
