<?php
$statusClass = match (strtolower($defect['defect_status'])) {
    'new' => 'bg-primary',
    'assigned', 'in progress' => 'bg-warning text-dark',
    'reopened' => 'bg-info text-dark',
    'resolved', 'fixed', 'closed' => 'bg-success',
    default => 'bg-secondary',
};
$severityClass = match (strtolower($defect['severity'])) {
    'blocker', 'critical' => 'bg-danger',
    'major' => 'bg-warning text-dark',
    default => 'bg-secondary',
};
$priorityClass = match (strtolower($defect['priority'])) {
    'high' => 'bg-danger',
    'medium' => 'bg-warning text-dark',
    default => 'bg-success',
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($defect['defect_title']) ?> | BugTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url($backUrl) ?>">
                BugTrack <span class="badge bg-secondary ms-1"><?= esc($roleLabel) ?></span>
            </a>
            <div class="d-flex align-items-center gap-3 ms-auto">
                <span class="text-light small d-none d-sm-inline">
                    Welcome, <strong><?= esc(session()->get('user_name') ?? $roleLabel) ?></strong>
                </span>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container page-container py-4 py-lg-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <a href="<?= base_url($backUrl) ?>" class="btn btn-outline-secondary">
                <span aria-hidden="true">&larr;</span> <?= esc($backLabel) ?>
            </a>
            <?php if ($editUrl !== null): ?>
                <a href="<?= base_url($editUrl) ?>" class="btn btn-primary">Edit report</a>
            <?php endif; ?>
        </div>

        <section class="bug-detail-hero shadow-sm mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-4">
                <div class="bug-detail-heading">
                    <div class="text-primary text-uppercase small fw-bold mb-2">
                        Bug report #<?= esc($defect['defect_id']) ?>
                    </div>
                    <h1 class="h2 fw-bold mb-3"><?= esc($defect['defect_title']) ?></h1>
                    <p class="text-muted mb-0">
                        Reported by <?= esc($reporterName) ?>
                        <?php if (!empty($defect['created_at'])): ?>
                            <span class="mx-1">&middot;</span><?= esc($defect['created_at']) ?>
                        <?php endif; ?>
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge rounded-pill <?= $statusClass ?> px-3 py-2"><?= esc($defect['defect_status']) ?></span>
                    <span class="badge rounded-pill <?= $severityClass ?> px-3 py-2 text-capitalize"><?= esc($defect['severity']) ?></span>
                    <span class="badge rounded-pill <?= $priorityClass ?> px-3 py-2 text-capitalize"><?= esc($defect['priority']) ?> priority</span>
                </div>
            </div>
        </section>

        <div class="row g-4">
            <div class="col-lg-8">
                <section class="card bug-detail-card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">Description</h2>
                        <div class="bug-detail-copy"><?= nl2br(esc($defect['defect_description'])) ?></div>
                    </div>
                </section>

                <?php if (!empty($defect['steps_to_reproduce'])): ?>
                    <section class="card bug-detail-card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h2 class="h5 fw-bold mb-3">Steps to reproduce</h2>
                            <div class="bug-detail-copy"><?= nl2br(esc($defect['steps_to_reproduce'])) ?></div>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if (!empty($defect['screenshot_path'])): ?>
                    <section class="card bug-detail-card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
                                <h2 class="h5 fw-bold mb-0">Screenshot</h2>
                                <a href="<?= esc(base_url($defect['screenshot_path'])) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                                    Open full size
                                </a>
                            </div>
                            <a href="<?= esc(base_url($defect['screenshot_path'])) ?>" target="_blank" rel="noopener">
                                <img
                                    src="<?= esc(base_url($defect['screenshot_path'])) ?>"
                                    alt="Screenshot for <?= esc($defect['defect_title']) ?>"
                                    class="bug-detail-screenshot"
                                >
                            </a>
                        </div>
                    </section>
                <?php endif; ?>
            </div>

            <aside class="col-lg-4">
                <section class="card bug-detail-card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-4">Report information</h2>
                        <dl class="bug-detail-meta mb-0">
                            <div>
                                <dt>Assigned to</dt>
                                <dd><?= esc($assignedTo) ?></dd>
                            </div>
                            <div>
                                <dt>Reported</dt>
                                <dd><?= esc($defect['created_at'] ?? 'Not available') ?></dd>
                            </div>
                            <div>
                                <dt>Last updated</dt>
                                <dd><?= esc($defect['updated_at'] ?? 'Not available') ?></dd>
                            </div>
                        </dl>
                    </div>
                </section>

                <?php if (!empty($defect['status_message'])): ?>
                    <section class="card bug-detail-card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h2 class="h5 fw-bold mb-3">Latest update</h2>
                            <div class="bug-detail-copy"><?= nl2br(esc($defect['status_message'])) ?></div>
                        </div>
                    </section>
                <?php endif; ?>
            </aside>
        </div>
    </main>
</body>
</html>
