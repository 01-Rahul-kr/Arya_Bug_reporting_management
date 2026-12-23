<?php
$success = session()->getFlashdata('success');
$error = session()->getFlashdata('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bug Reports | BugTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">
                BugTrack <span class="badge bg-secondary ms-1">Tester</span>
            </a>
            <div class="d-flex align-items-center gap-3 ms-auto">
                <span class="text-light small d-none d-sm-inline">Welcome, <strong><?= esc(session()->get('user_name') ?? 'Tester') ?></strong></span>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container page-container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h3 mb-1">My Bug Reports</h1>
                <p class="text-muted mb-0">View your submitted bugs and their current status.</p>
            </div>
            <a href="<?= base_url('tester/dashboard') ?>" class="btn btn-primary">Report a Bug</a>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= esc($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= esc($error) ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">Submitted Reports</h2>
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
                                    <th>Latest Message</th>
                                    <th>Screenshot</th>
                                    <th>Reported</th>
                                    <th>Actions</th>
                                    <th>Status</th>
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
                                        $assignment = $assignmentsByDefect[$defect['defect_id']] ?? null;
                                        $resolvedBy = $defect['resolved_by'] ?? $assignment['developer_id'] ?? null;
                                        $resolvedByName = $resolvedBy === null
                                            ? 'Developer unavailable'
                                            : ($developerNames[$resolvedBy] ?? 'Developer unavailable');
                                        $canManage = in_array($defect['defect_status'], ['New', 'Reopened'], true)
                                            && $assignment === null;
                                    ?>
                                    <tr>
                                        <td>#<?= esc($defect['defect_id']) ?></td>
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
                                        <td>
                                            <?php if ($defect['defect_status'] === 'Closed'): ?>
                                                <span class="text-muted">Unassigned</span>
                                            <?php elseif ($defect['defect_status'] === 'Resolved'): ?>
                                                <?= esc($resolvedByName) ?>
                                            <?php else: ?>
                                                <?= $assignment ? esc($developerNames[$assignment['developer_id']] ?? 'Developer unavailable') : 'Not assigned yet' ?>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?= !empty($defect['status_message']) ? nl2br(esc($defect['status_message'])) : '<span class="text-muted">-</span>' ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($defect['screenshot_path'])): ?>
                                                <a href="<?= base_url($defect['screenshot_path']) ?>" target="_blank" rel="noopener">View image</a>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="small text-nowrap"><?= esc($defect['created_at'] ?? '') ?></td>
                                        <td>
                                            <?php if ($canManage): ?>
                                                <div class="d-flex flex-column gap-1">
                                                    <a href="<?= base_url('tester/reports/' . $defect['defect_id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                                    <form action="<?= base_url('tester/reports/' . $defect['defect_id'] . '/delete') ?>" method="post" onsubmit="return confirm('Delete this bug report?')">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-sm btn-outline-danger w-100">Delete</button>
                                                    </form>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge <?= $statusClass ?>"><?= esc($defect['defect_status']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="p-4 text-center text-muted">
                        <p class="mb-2">No bug reports submitted yet.</p>
                        <a href="<?= base_url('tester/dashboard') ?>" class="btn btn-primary btn-sm">Report a Bug</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
