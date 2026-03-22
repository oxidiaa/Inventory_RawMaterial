@extends('layouts.app')

@section('page_title', 'Master Materials')

@section('content')
<div class="row items-center justify-between mb-4">
    <div class="col-md-6"><h4 class="mb-0">Materials Register</h4></div>
    <div class="col-md-6 text-end">
        <a href="{{ route('materials.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
            <i data-feather="plus-circle" style="width: 18px; height: 18px;"></i> Register New Item
        </a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Item Code (Barcode)</th>
                        <th>Item Name</th>
                        <th>Unit</th>
                        <th>Min Stock</th>
                        <th class="pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materials as $material)
                        <tr>
                            <td class="ps-4"><code>{{ $material->item_code }}</code></td>
                            <td class="fw-bold">{{ $material->item_name }}</td>
                            <td>{{ $material->unit }}</td>
                            <td><span class="badge bg-light text-muted border px-2 py-1">{{ $material->min_stock }}</span></td>
                            <td class="pe-4 d-flex gap-2">
                                <button class="btn btn-sm btn-outline-primary btn-icon d-flex align-items-center justify-content-center" title="Edit"><i data-feather="edit-2" style="width: 14px; height: 14px;"></i></button>
                                <button class="btn btn-sm btn-outline-danger btn-icon d-flex align-items-center justify-content-center" title="Delete"><i data-feather="trash-2" style="width: 14px; height: 14px;"></i></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No materials registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
