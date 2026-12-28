<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DefectForm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
    <script src="<?= base_url('js/alerts.js') ?>" defer></script>

</head>
<body class="bg-dark">
    <main class="container page-container py-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h3 class="h5 mb-0 fw-semibold">Report Defect</h3>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('report_defect') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="title" class="form-label fw-medium">Title</label>
                            <input type="text" class="form-control" name="defect_title" id="title" placeholder="Brief summary of the issue" required>
                        </div>
                        <div class="col-md-6">
                            <label for="reported_by" class="form-label fw-medium">Reported By</label>
                            <select class="form-select" name="reported_by" id="reported_by" required>
                                <option value="" selected disabled>Select user...</option>
                                <?php foreach ($users as $user): ?>
                                    <option value="<?= esc($user['user_id']) ?>"><?= esc($user['user_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="severity" class="form-label fw-medium">Severity</label>
                            <select class="form-select" name="severity" id="severity" required>
                                <option value="blocker">Blocker</option>
                                <option value="critical">Critical</option>
                                <option value="major">Major</option>
                                <option value="minor" selected>Minor</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="priority" class="form-label fw-medium">Priority</label>
                            <select class="form-select" name="priority" id="priority" required>
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label fw-medium">Status</label>
                            <select class="form-select" name="defect_status" id="status" required>
                                <option value="New" selected>New</option>
                                <option value="Closed">Closed</option>
                                <option value="Reopened">Reopened</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="description" class="form-label fw-medium">Description</label>
                            <textarea class="form-control" name="defect_description" id="description" rows="4" placeholder="Describe what happened..." required></textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="steps_to_reproduce" class="form-label fw-medium">Steps to Reproduce</label>
                            <textarea class="form-control" name="steps_to_reproduce" id="steps_to_reproduce" rows="4" placeholder="1. Go to...&#10;2. Click on..."></textarea>
                        </div>

                        <div class="col-12 pt-2">
                            <button type="submit" class="btn btn-primary px-4">Submit Defect</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>