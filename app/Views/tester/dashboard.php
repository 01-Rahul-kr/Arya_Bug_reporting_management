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
    <title>Tester Dashboard | Bug Tracker</title>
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
                <h1 class="portal-title mt-2 mb-2">Report a bug</h1>
                <p class="portal-subtitle">Share clear details so your team can reproduce and fix the issue.</p>
            </div>
        </div>

        <section class="portal-card mb-4">
            <div class="portal-card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <span class="eyebrow">Stay up to date</span>
                    <h2 class="h5 fw-semibold mt-2 mb-1">Track your bug reports</h2>
                    <p class="text-muted mb-0">See your submitted bugs, assigned developers, screenshots, and status updates.</p>
                </div>
                <a href="<?= base_url('tester/reports') ?>" class="btn btn-primary text-nowrap rounded-pill px-4">
                    My Bug Reports <span class="badge bg-light text-primary ms-1"><?= esc($defectCount) ?></span>
                </a>
            </div>
        </section>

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

        <section class="portal-card mb-4">
            <div class="portal-card-header">
                <div>
                    <h2 class="h5 fw-bold mb-1">New bug report</h2>
                    <p class="small text-muted mb-0">Fields marked as required must be completed.</p>
                </div>
            </div>
            <div class="portal-card-body">
                <form action="<?= base_url('report_defect') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="defect_title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="defect_title" name="defect_title" maxlength="100" required>
                        </div>
                        <div class="col-md-4">
                            <label for="severity" class="form-label">Severity</label>
                            <select class="form-select" id="severity" name="severity" required>
                                <option value="blocker">Blocker</option>
                                <option value="critical">Critical</option>
                                <option value="major">Major</option>
                                <option value="minor" selected>Minor</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="priority" class="form-label">Priority</label>
                            <select class="form-select" id="priority" name="priority" required>
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label for="screenshot" class="form-label">Screenshot <span class="text-muted">(optional, JPG/PNG/GIF/WebP, up to 5 MB)</span></label>
                            <input type="file" class="form-control" id="screenshot" name="screenshot" accept="image/jpeg,image/png,image/gif,image/webp">
                        </div>
                        <div class="col-12">
                            <label for="defect_description" class="form-label">What happened?</label>
                            <textarea class="form-control" id="defect_description" name="defect_description" rows="4" minlength="10" required></textarea>
                        </div>
                        <div class="col-12">
                            <label for="steps_to_reproduce" class="form-label">Steps to reproduce <span class="text-muted">(optional)</span></label>
                            <textarea class="form-control" id="steps_to_reproduce" name="steps_to_reproduce" rows="3" placeholder="1. Open...&#10;2. Select...&#10;3. Observe..."></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary rounded-pill px-4">Submit bug report</button>
                        </div>
                    </div>
                </form>
            </div>
        </section>

    </main>
</body>
</html>
