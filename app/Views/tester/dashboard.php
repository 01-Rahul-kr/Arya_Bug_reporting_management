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
    <title>Tester Dashboard | BugTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
    <script src="<?= base_url('js/alerts.js') ?>" defer></script>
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
                <h1 class="h3 mb-1">Tester Dashboard</h1>
                <p class="text-muted mb-0">Submit a new bug report or view your previous reports.</p>
            </div>
            <a href="<?= base_url('tester/reports') ?>" class="btn btn-outline-primary">
                My Bug Reports <span class="badge bg-primary ms-1"><?= esc($defectCount) ?></span>
            </a>
        </div>

        <?php if ($success || $error || $errors): ?>
            <div class="timed-flash-alerts" aria-live="polite">
                <?php if ($success): ?>
                    <div class="alert alert-success auto-hide timed-flash-alert" role="status"><?= esc($success) ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger auto-hide timed-flash-alert" role="alert"><?= esc($error) ?></div>
                <?php endif; ?>
                <?php if ($errors): ?>
                    <div class="alert alert-danger auto-hide timed-flash-alert" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $validationError): ?>
                                <li><?= esc($validationError) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">Report a New Bug</h2>
            </div>
            <div class="card-body">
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
                            <label for="defect_description" class="form-label">Description</label>
                            <textarea class="form-control" id="defect_description" name="defect_description" rows="4" minlength="10" required></textarea>
                        </div>
                        <div class="col-12">
                            <label for="steps_to_reproduce" class="form-label">Steps to Reproduce <span class="text-muted">(optional)</span></label>
                            <textarea class="form-control" id="steps_to_reproduce" name="steps_to_reproduce" rows="3" placeholder="1. Open...&#10;2. Select...&#10;3. Observe..."></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Submit Bug Report</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
