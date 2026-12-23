<?php
$success = session()->getFlashdata('success');
$error = session()->getFlashdata('error');
$errors = session()->getFlashdata('errors');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Developer Dashboard | BugTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">
                BugTrack <span class="badge bg-secondary ms-1">Developer</span>
            </a>
            <div class="d-flex align-items-center gap-3 ms-auto">
                <span class="text-light small d-none d-sm-inline">Welcome, <strong><?= esc(session()->get('user_name') ?? 'Developer') ?></strong></span>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container page-container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h3 mb-1">Developer Dashboard</h1>
                <p class="text-muted mb-0">View bugs assigned to you and update their status.</p>
            </div>
            <span class="badge bg-primary fs-6">Assigned: <?= count($defects) ?></span>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= esc($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= esc($error) ?></div>
        <?php endif; ?>
        <?php if ($errors): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $validationError): ?>
                        <li><?= esc($validationError) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">Assigned Bugs</h2>
                <span class="badge bg-secondary"><?= count($defects) ?> total</span>
            </div>
            <div class="card-body p-0">
                <?php if ($defects !== []): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Bug Details</th>
                                    <th>Severity</th>
                                    <th>Priority</th>
                                    <th>Assigned To</th>
                                    <th>Screenshot</th>
                                    <th>Status</th>
                                    <th>Latest Message</th>
                                    <th>Update</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($defects as $defect): ?>
                                    <?php
                                        $statusClass = match (strtolower($defect['defect_status'])) {
                                            'new' => 'bg-primary',
                                            'assigned', 'in progress' => 'bg-warning text-dark',
                                            'resolved', 'fixed', 'closed' => 'bg-success',
                                            default => 'bg-secondary',
                                        };
                                    ?>
                                    <tr>
                                        <td><?= esc($defect['defect_id']) ?></td>
                                        <td>
                                            <div class="fw-semibold"><?= esc($defect['defect_title']) ?></div>
                                            <div class="small text-muted"><?= esc($defect['defect_description']) ?></div>
                                            <?php if (!empty($defect['steps_to_reproduce'])): ?>
                                                <details class="small mt-1">
                                                    <summary>Steps to reproduce</summary>
                                                    <div><?= nl2br(esc($defect['steps_to_reproduce'])) ?></div>
                                                </details>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-capitalize"><?= esc($defect['severity']) ?></td>
                                        <td class="text-capitalize"><?= esc($defect['priority']) ?></td>
                                        <td><?= esc($assignedTo) ?></td>
                                        <td>
                                            <?php if (!empty($defect['screenshot_path'])): ?>
                                                <a href="<?= base_url($defect['screenshot_path']) ?>" target="_blank" rel="noopener">View image</a>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge <?= $statusClass ?>"><?= esc($defect['defect_status']) ?></span></td>
                                        <td>
                                            <?= !empty($defect['status_message']) ? nl2br(esc($defect['status_message'])) : '<span class="text-muted">-</span>' ?>
                                        </td>
                                        <td>
                                            <?php if (in_array($defect['defect_status'], ['Resolved', 'Fixed', 'Closed'], true)): ?>
                                                <span class="text-muted">Locked</span>
                                            <?php else: ?>
                                                <form action="<?= base_url('developer/update-defect-status') ?>" method="post" class="d-flex flex-column gap-2">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="defect_id" value="<?= esc($defect['defect_id']) ?>">
                                                    <select class="form-select form-select-sm" name="defect_status" aria-label="Ticket status" required>
                                                        <option value="In Progress" <?= $defect['defect_status'] === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                                                        <option value="Resolved" <?= $defect['defect_status'] === 'Resolved' ? 'selected' : '' ?>>Resolved</option>
                                                    </select>
                                                    <textarea class="form-control form-control-sm" name="status_message" rows="2" maxlength="2000" placeholder="Optional update message"></textarea>
                                                    <button type="submit" class="btn btn-sm btn-primary text-nowrap">Save</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="p-4 text-center text-muted">
                        No bugs assigned to you yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
