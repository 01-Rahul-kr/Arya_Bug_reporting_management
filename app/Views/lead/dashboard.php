<?php
$success = session()->getFlashdata('success');
$error = session()->getFlashdata('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Lead Dashboard | Bug Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
</head>
<body class="portal-body">
    <nav class="navbar navbar-expand-lg portal-navbar shadow-sm">
        <div class="container">
            <a class="navbar-brand brand-lockup" href="<?= base_url('/') ?>">
                <span class="brand-mark">B</span><span>BugTrack</span><span class="portal-role-pill">Team Lead</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-light small d-none d-sm-inline">Welcome, <strong><?= esc(session()->get('user_name') ?? 'Team Lead') ?></strong></span>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">Logout</a>
            </div>
        </div>
    </nav>

    <main class="portal-main">
        <div class="portal-intro">
            <div>
                <span class="eyebrow">Team lead workspace</span>
                <h1 class="portal-title mt-2 mb-2">Bug triage</h1>
                <p class="portal-subtitle">Review reports, choose an owner, and keep the team aligned.</p>
            </div>
            <div class="stat-card">
                <span class="stat-label">Total bug reports</span>
                <strong class="stat-value"><?= count($defects) ?></strong>
            </div>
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
                    <h2 class="h5 fw-bold mb-1">All bug reports</h2>
                    <p class="small text-muted mb-0">Assign open bugs or review resolved work.</p>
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
                                    <th>Reported by</th>
                                    <th>Screenshot</th>
                                    <th>Status</th>
                                    <th>Latest message</th>
                                    <th>Assigned developer</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($defects as $defect): ?>
                                    <?php
                                        $statusClass = match (strtolower($defect['defect_status'])) {
                                            'new' => 'bg-primary',
                                            'assigned', 'in progress' => 'bg-warning text-dark',
                                            'reopened' => 'bg-info text-dark',
                                            'resolved', 'fixed', 'closed' => 'bg-success',
                                            default => 'bg-secondary',
                                        };
                                        $assignment = $assignmentsByDefect[$defect['defect_id']] ?? null;
                                        $isFinal = in_array($defect['defect_status'], ['Resolved', 'Fixed', 'Closed'], true);
                                        $resolvedBy = $defect['resolved_by'] ?? $assignment['developer_id'] ?? null;
                                        $assignedDeveloperId = $defect['defect_status'] === 'Resolved'
                                            ? $resolvedBy
                                            : ($assignment['developer_id'] ?? null);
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
                                        <td><?= esc($usersById[$defect['reported_by']]['user_name'] ?? 'Unknown user') ?></td>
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
                                            <?php if ($isFinal): ?>
                                                <?php if ($defect['defect_status'] === 'Closed'): ?>
                                                    <span class="small text-muted">Unassigned</span>
                                                <?php else: ?>
                                                    <select class="form-select form-select-sm" aria-label="Assigned developer" disabled>
                                                        <option selected>
                                                            <?= esc($usersById[$assignedDeveloperId]['user_name'] ?? 'Developer unavailable') ?>
                                                        </option>
                                                    </select>
                                                <?php endif; ?>
                                                <form action="<?= base_url('lead/reopen-defect') ?>" method="post" class="mt-2">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="defect_id" value="<?= esc($defect['defect_id']) ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-primary w-100">Reopen</button>
                                                </form>
                                                <?php if ($defect['defect_status'] !== 'Closed'): ?>
                                                    <form action="<?= base_url('lead/close-defect') ?>" method="post" class="mt-2">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="defect_id" value="<?= esc($defect['defect_id']) ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger w-100">Close bug</button>
                                                    </form>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <?php if ($developers !== []): ?>
                                                    <form action="<?= base_url('lead/assign-defect') ?>" method="post" class="d-flex gap-2">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="defect_id" value="<?= esc($defect['defect_id']) ?>">
                                                        <select class="form-select form-select-sm" name="developer_id" aria-label="Assign developer" required>
                                                            <option value="" disabled <?= $assignment === null ? 'selected' : '' ?>>Choose...</option>
                                                            <?php foreach ($developers as $developer): ?>
                                                                <option value="<?= esc($developer['user_id']) ?>" <?= $assignment && (int) $assignment['developer_id'] === (int) $developer['user_id'] ? 'selected' : '' ?>>
                                                                    <?= esc($developer['user_name']) ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <button type="submit" class="btn btn-sm btn-primary text-nowrap">
                                                            <?= $assignment ? 'Reassign' : 'Assign' ?>
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="small text-muted">No developers registered</span>
                                                <?php endif; ?>
                                                <form action="<?= base_url('lead/close-defect') ?>" method="post" class="mt-2">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="defect_id" value="<?= esc($defect['defect_id']) ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">Close bug</button>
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
                        <h3 class="h6 fw-bold">No reports to review</h3>
                        <p class="mb-0">New tester reports will appear here.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>
