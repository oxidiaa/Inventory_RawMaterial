@extends('layouts.app')

@section('page_title', 'K-Means Clustering Analysis')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-6"><h4 class="mb-0">K-Means Clustering Analysis</h4></div>
</div>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow-sm border-0 bg-primary text-white p-4">
             <div class="d-flex align-items-center">
                <i data-feather="pie-chart" class="me-3" style="width: 48px; height: 48px;"></i>
                <div>
                   <h5 class="mb-1 fw-bold text-white">Advanced Inventory Segmentation</h5>
                   <p class="mb-0 text-white-50 opacity-75">Use machine learning to group your stock based on usage frequency and volume.</p>
                </div>
             </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="m-0 font-weight-bold text-dark"><i data-feather="settings" class="me-2 text-primary"></i> Algorithm Config</h6>
            </div>
            <div class="card-body">
                <form action="#" method="get">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Number of Clusters (K)</label>
                        <select class="form-select">
                            <option value="2">2 Clusters (Fast/Slow)</option>
                            <option value="3" selected>3 Clusters (Fast/Medium/Slow)</option>
                            <option value="4">4 Clusters (Advanced Segment)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Iterated Times</label>
                        <input type="number" class="form-control" value="10">
                    </div>
                    <div class="d-grid">
                        <button type="button" class="btn btn-primary d-flex align-items-center justify-content-center gap-2">
                            <i data-feather="refresh-ccw" style="width: 18px; height: 18px;"></i> Perform Clustering
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow-sm border-0 h-100">
             <div class="card-header bg-white py-3 border-bottom">
                <h6 class="m-0 font-weight-bold text-dark"><i data-feather="trending-up" class="me-2 text-primary"></i> Data Visualization</h6>
            </div>
            <div class="card-body p-5 text-center">
                 <div class="d-flex flex-column align-items-center opacity-50 py-5">
                     <i data-feather="bar-chart-2" style="width: 80px; height: 80px;" class="mb-3 text-muted"></i>
                     <h6 class="text-muted">No analysis performed yet</h6>
                     <p class="small text-muted">Click the button to process your inventory data.</p>
                 </div>
            </div>
        </div>
    </div>
</div>
@endsection
