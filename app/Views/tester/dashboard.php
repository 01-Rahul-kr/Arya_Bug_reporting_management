<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tester's Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    .dropdown{
        position: relative;
        display: inline-block;
        width: 300px;

        
    }
    </style>
<body class="bg-light">

    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand fw-semibold">Bug Tracker &bull; Tester Portal</span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-light small">Welcome, <strong><?= esc(session()->get('user_name') ?? 'Tester') ?></strong></span>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <!-- Page Header -->
        <div class="mb-4">
            <h1 class="h3 fw-bold mb-1">Welcome, <?= esc(session()->get('user_name') ?? 'Tester') ?>!</h1>
            <p class="text-muted mb-0">View reported defects and submit new issues below.</p>
        </div>

        <!-- Defects List Card -->
        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0 fw-semibold">Defects List</h2>
                <span class="badge bg-secondary"><?= !empty($defects) ? count($defects) : 0 ?> Total</span>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($defects)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Severity</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Reported By</th>
                                    <th>Created At</th>
                                    <th>Updated At</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($defects as $defect): ?>
                                    <?php
                                        $sevClass = match (strtolower($defect['severity'] ?? '')) {
                                            'blocker', 'critical' => 'bg-danger',
                                            'major'               => 'bg-warning text-dark',
                                            default               => 'bg-info text-dark',
                                        };
                                        $prioClass = match (strtolower($defect['priority'] ?? '')) {
                                            'high'   => 'text-danger fw-semibold',
                                            'medium' => 'text-warning-emphasis fw-semibold',
                                            default  => 'text-secondary',
                                        };
                                        $statusClass = match (strtolower($defect['defect_status'] ?? '')) {
                                            'new'      => 'bg-primary',
                                            'reopened' => 'bg-warning text-dark',
                                            'closed'   => 'bg-success',
                                            default    => 'bg-secondary',
                                        };
                                    ?>
                                    <tr>
                                        <td class="fw-semibold">#<?= esc($defect['defect_id']) ?></td>
                                        <td class="fw-medium"><?= esc($defect['defect_title']) ?></td>
                                        <td class="text-muted small" style="max-width: 240px;"><?= esc($defect['defect_description']) ?></td>
                                        <td><span class="badge <?= $sevClass ?> text-capitalize"><?= esc($defect['severity']) ?></span></td>
                                        <td><span class="<?= $prioClass ?> text-capitalize"><?= esc($defect['priority']) ?></span></td>
                                        <td><span class="badge <?= $statusClass ?>"><?= esc($defect['defect_status']) ?></span></td>
                                        <td><?= esc($defect['reported_by']) ?></td>
                                        <td class="small text-muted text-nowrap"><?= esc($defect['created_at']) ?></td>
                                        <td class="small text-muted text-nowrap"><?= esc($defect['updated_at']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="p-4 text-center text-muted">
                        No defects reported yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>

       
        
        
    </div>

</body>
</html>