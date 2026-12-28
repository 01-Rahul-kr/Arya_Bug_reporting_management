<?php
$errors = session()->getFlashdata('errors');
$error = session()->getFlashdata('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bug Report | BugTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
    <script src="<?= base_url('js/alerts.js') ?>" defer></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">BugTrack <span class="badge bg-secondary ms-1">Tester</span></a>
            <div class="d-flex align-items-center gap-3 ms-auto">
                <span class="text-light small d-none d-sm-inline">Welcome, <strong><?= esc(session()->get('user_name') ?? 'Tester') ?></strong></span>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container page-container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h3 mb-1">Edit Bug Report</h1>
                <p class="text-muted mb-0">Only new or reopened, unassigned reports can be edited.</p>
            </div>
            <a href="<?= base_url('tester/reports') ?>" class="btn btn-outline-secondary">Back to Reports</a>
        </div>

        <?php if ($error || $errors): ?>
            <div class="timed-flash-alerts" aria-live="polite">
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
            <div class="card-body">
                <form action="<?= base_url('tester/reports/' . $defect['defect_id'] . '/update') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="defect_title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="defect_title" name="defect_title" maxlength="100" value="<?= esc(old('defect_title', $defect['defect_title'])) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="severity" class="form-label">Severity</label>
                            <select class="form-select" id="severity" name="severity" required>
                                <?php foreach (['blocker' => 'Blocker', 'critical' => 'Critical', 'major' => 'Major', 'minor' => 'Minor'] as $value => $label): ?>
                                    <option value="<?= esc($value) ?>" <?= old('severity', $defect['severity']) === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="priority" class="form-label">Priority</label>
                            <select class="form-select" id="priority" name="priority" required>
                                <?php foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $value => $label): ?>
                                    <option value="<?= esc($value) ?>" <?= old('priority', $defect['priority']) === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label for="screenshot" class="form-label">Replace Screenshot <span class="text-muted">(optional, JPG/PNG/GIF/WebP, up to 5 MB)</span></label>
                            <?php if (!empty($defect['screenshot_path'])): ?>
                                <p class="small mb-2">Current: <a href="<?= base_url($defect['screenshot_path']) ?>" target="_blank" rel="noopener">View image</a></p>
                            <?php endif; ?>
                            <input type="file" class="form-control" id="screenshot" name="screenshot" accept="image/jpeg,image/png,image/gif,image/webp">
                        </div>
                        <div class="col-12">
                            <label for="defect_description" class="form-label">Description</label>
                            <textarea class="form-control" id="defect_description" name="defect_description" rows="4" minlength="10" required><?= esc(old('defect_description', $defect['defect_description'])) ?></textarea>
                        </div>
                        <div class="col-12">
                            <label for="steps_to_reproduce" class="form-label">Steps to Reproduce <span class="text-muted">(optional)</span></label>
                            <textarea class="form-control" id="steps_to_reproduce" name="steps_to_reproduce" rows="3"><?= esc(old('steps_to_reproduce', $defect['steps_to_reproduce'] ?? '')) ?></textarea>
                        </div>
                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                            <a href="<?= base_url('tester/reports') ?>" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
