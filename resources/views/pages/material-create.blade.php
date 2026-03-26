@extends('layouts.app')

@section('page_title', 'Register Material')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="m-0 font-weight-bold text-dark"><i data-feather="plus-circle" class="me-2 text-primary"></i> Add New Material</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('materials.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="item_code" class="form-label fw-bold">Item Barcode</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i data-feather="maximize"></i></span>
                            <input type="text" name="item_code" id="item_code" class="form-control border-start-0 ps-0" placeholder="Scan or type barcode" required autofocus>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="item_name" class="form-label fw-bold">Material Name</label>
                        <input type="text" name="item_name" id="item_name" class="form-control" placeholder="e.g. Iron Sheet - Type A" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="unit" class="form-label fw-bold">Unit</label>
                                <select name="unit" id="unit" class="form-select">
                                    <option value="Kg">Kg</option>
                                    <option value="Pcs">Pcs</option>
                                    <option value="Litre">Litre</option>
                                    <option value="Roll">Roll</option>
                                    <option value="Box">Box</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="min_stock" class="form-label fw-bold">Minimum Stock</label>
                                <input type="number" name="min_stock" id="min_stock" class="form-control" value="0" step="0.01">
                            </div>
                        </div>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary d-flex align-items-center justify-content-center gap-2">
                            <i data-feather="check-circle" style="width: 18px; height: 18px;"></i> Register Item
                        </button>
                    </div>
                </form>
            </div>
            <div class="card-footer bg-light border-top text-center p-3">
                <a href="{{ route('materials.index') }}" class="text-muted small text-decoration-none">Cancel and go back</a>
            </div>
        </div>
    </div>
</div>
@endsection
