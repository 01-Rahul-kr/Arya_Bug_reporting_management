<?php
$success = session()->getFlashdata('success');
$error = session()->getFlashdata('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bug Reports | Bug Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
</head>
<body class="portal-body">
    <nav class="navbar navbar-expand-lg portal-navbar shadow-sm">
        <div class="container">
            <a class="navbar-brand brand-lockup" href="<?= base_url('/') ?>">
                <span class="brand-mark">B</span><span>BugTrack</span><span class="portal-role-pill">Tester</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-light small d-none d-sm-inline">Welcome, <strong><?= esc(session()->get('user_name') ?? 'Tester') ?></strong></span>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">Logout</a>
            </div>
        </div>
    </nav>

    <main class="portal-main">
        <div class="portal-intro">
            <div>
                <span class="eyebrow">Tester workspace</span>
                <h1 class="portal-title mt-2 mb-2">My Bug Reports</h1>
                <p class="portal-subtitle">Review your submitted bugs and track their progress.</p>
            </div>
            <a href="<?= base_url('tester/dashboard') ?>" class="btn btn-outline-primary rounded-pill px-4">Report a bug</a>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= esc($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= esc($error) ?></div>
        <?php endif; ?>

        <section class="portal-card">
            <div class="portal-card-header">
                <div>
                    <h2 class="h5 fw-bold mb-1">Submitted reports</h2>
                    <p class="small text-muted mb-0">Your tickets, owners, and latest status updates.</p>
                </div>
                <span class="badge rounded-pill bg-light text-dark"><?= count($defects) ?> total</span>
            </div>
            <div class="card-body p-0">
                <?php if ($defects !== []): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle portal-table">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Bug details</th>
                                    <th>Severity</th>
                                    <th>Priority</th>
                                    <th>Assigned to</th>
                                    <th>Latest message</th>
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
                                        <td class="fw-semibold">#<?= esc($defect['defect_id']) ?></td>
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
                                            <?= !empty($defect['status_message']) ? nl2br(esc($defect['status_message'])) : '<span class="text-muted">&mdash;</span>' ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($defect['screenshot_path'])): ?>
                                                <a href="<?= base_url($defect['screenshot_path']) ?>" target="_blank" rel="noopener">View image</a>
                                            <?php else: ?>
                                                <span class="text-muted">&mdash;</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="small text-nowrap"><?= esc($defect['created_at'] ?? '') ?></td>
                                        <td>
                                            <?php if ($canManage): ?>
                                                <div class="d-flex flex-column gap-2">
                                                    <a href="<?= base_url('tester/reports/' . $defect['defect_id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                                    <form action="<?= base_url('tester/reports/' . $defect['defect_id'] . '/delete') ?>" method="post" onsubmit="return confirm('Delete this bug report?')">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-sm btn-outline-danger w-100">Delete</button>
                                                    </form>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted">&mdash;</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge <?= $statusClass ?>"><?= esc($defect['defect_status']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="table-empty">
                        <div class="feature-number mx-auto mb-3">0</div>
                        <h3 class="h6 fw-bold">No reports yet</h3>
                        <p class="mb-3">Your submitted bug reports will appear here.</p>
                        <a href="<?= base_url('tester/dashboard') ?>" class="btn btn-primary rounded-pill px-4">Report a bug</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>
