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
    <title>Developer Dashboard | Bug Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
</head>
<body class="portal-body">
    <nav class="navbar navbar-expand-lg portal-navbar shadow-sm">
        <div class="container">
            <a class="navbar-brand brand-lockup" href="<?= base_url('/') ?>">
                <span class="brand-mark">B</span><span>BugTrack</span><span class="portal-role-pill">Developer</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-light small d-none d-sm-inline">Welcome, <strong><?= esc(session()->get('user_name') ?? 'Developer') ?></strong></span>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">Logout</a>
            </div>
        </div>
    </nav>

    <main class="portal-main">
        <div class="portal-intro">
            <div>
                <span class="eyebrow">Developer workspace</span>
                <h1 class="portal-title mt-2 mb-2">Assigned Bug</h1>
                <p class="portal-subtitle">Review your work, share progress, and resolve Bugs.</p>
            </div>
            <div class="stat-card">
                <span class="stat-label">Bugs assigned to you</span>
                <strong class="stat-value"><?= count($defects) ?></strong>
            </div>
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

        <section class="portal-card">
            <div class="portal-card-header">
                <div>
                    <h2 class="h5 fw-bold mb-1">Bugs</h2>
                    <p class="small text-muted mb-0">Only bugs assigned to your account appear here.</p>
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
                                    <th>Screenshot</th>
                                    <th>Status</th>
                                    <th>Latest message</th>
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
                                        <td class="fw-semibold"><?= esc($defect['defect_id']) ?></td>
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
                                                <span class="text-muted">&mdash;</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge <?= $statusClass ?>"><?= esc($defect['defect_status']) ?></span></td>
                                        <td>
                                            <?= !empty($defect['status_message']) ? nl2br(esc($defect['status_message'])) : '<span class="text-muted">&mdash;</span>' ?>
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
                    <div class="table-empty">
                        <div class="feature-number mx-auto mb-3">0</div>
                        <h3 class="h6 fw-bold">No assigned bugs yet</h3>
                        <p class="mb-0">New work will appear here when a team lead assigns it to you.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>
