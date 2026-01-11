<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h2 class="mb-4 fw-bold">Dashboard</h2>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stats-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-label">Total Cars</div>
                        <div class="stats-value">248</div>
                        <div class="stats-change up">
                            <i class="bi bi-arrow-up"></i> +12.5%
                        </div>
                    </div>
                    <div class="stats-icon">
                        <i class="bi bi-car-front"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stats-card blue">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-label">Active Rentals</div>
                        <div class="stats-value">32</div>
                        <div class="stats-change up">
                            <i class="bi bi-arrow-up"></i> +8.2%
                        </div>
                    </div>
                    <div class="stats-icon">
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stats-card dark">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-label">Total Revenue</div>
                        <div class="stats-value">$125K</div>
                        <div class="stats-change up">
                            <i class="bi bi-arrow-up"></i> +15.3%
                        </div>
                    </div>
                    <div class="stats-icon">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stats-card gradient-blue">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stats-label">Active Customers</div>
                        <div class="stats-value">156</div>
                        <div class="stats-change up">
                            <i class="bi bi-arrow-up"></i> +5.7%
                        </div>
                    </div>
                    <div class="stats-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-3">Sales Overview</h5>
                    <div style="height: 300px;" class="d-flex align-items-center justify-content-center bg-light rounded">
                        <div class="text-center text-muted">
                            <i class="bi bi-bar-chart-line fs-1"></i>
                            <p class="mt-2">Chart will be displayed here</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-3">Recent Activity</h5>
                    <div class="activity-list">
                        <div class="d-flex mb-3 pb-3 border-bottom">
                            <div class="flex-shrink-0">
                                <div class="bg-primary bg-opacity-10 p-2 rounded">
                                    <i class="bi bi-check-circle text-primary"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-1 small fw-semibold">New deal closed</p>
                                <p class="mb-0 small text-muted">2 hours ago</p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-3 pb-3 border-bottom">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-opacity-10 p-2 rounded">
                                    <i class="bi bi-plus-circle text-success"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-1 small fw-semibold">New listing added</p>
                                <p class="mb-0 small text-muted">5 hours ago</p>
                            </div>
                        </div>
                        
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-opacity-10 p-2 rounded">
                                    <i class="bi bi-clock text-warning"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-1 small fw-semibold">Bid pending review</p>
                                <p class="mb-0 small text-muted">1 day ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 
    
    <!-- Recent Cars Table -->
    <div class="row">
        <div class="col-12">
            <div class="data-card">
                <div class="data-card-header">
                    <h5>Recent Cars</h5>
                    <a href="<?= base_url('cars') ?>" class="btn-primary-custom">
                        <i class="bi bi-plus-circle me-2"></i>Add New Car
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Vehicle</th>
                                <th>Type</th>
                                <th>Price/Day</th>
                                <th>Status</th>
                                <th>Added</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="car-img me-3">
                                            <i class="bi bi-car-front"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Toyota Camry 2023</div>
                                            <small class="text-muted">ABC-123</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Sedan</td>
                                <td class="fw-semibold">$45/day</td>
                                <td><span class="status-badge active">Available</span></td>
                                <td>Dec 10, 2025</td>
                                <td>
                                    <div class="action-btns">
                                        <button class="btn btn-view" title="View">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-edit" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-delete" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="car-img me-3">
                                            <i class="bi bi-car-front"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Honda CR-V 2024</div>
                                            <small class="text-muted">XYZ-789</small>
                                        </div>
                                    </div>
                                </td>
                                <td>SUV</td>
                                <td class="fw-semibold">$65/day</td>
                                <td><span class="status-badge pending">Rented</span></td>
                                <td>Dec 09, 2025</td>
                                <td>
                                    <div class="action-btns">
                                        <button class="btn btn-view" title="View">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-edit" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-delete" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="car-img me-3">
                                            <i class="bi bi-car-front"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">Ford F-150 2023</div>
                                            <small class="text-muted">DEF-456</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Truck</td>
                                <td class="fw-semibold">$80/day</td>
                                <td><span class="status-badge completed">Available</span></td>
                                <td>Dec 08, 2025</td>
                                <td>
                                    <div class="action-btns">
                                        <button class="btn btn-view" title="View">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-edit" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-delete" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div> 


<?= $this->endSection() ?>
