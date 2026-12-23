<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BugTrack | Bug Reporting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">BugTrack</a>
            <div class="d-flex gap-2 ms-auto">
                <a href="<?= base_url('login') ?>" class="btn btn-outline-light btn-sm">Login</a>
                <a href="<?= base_url('register') ?>" class="btn btn-primary btn-sm">Register</a>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="p-5 mb-4 bg-white border rounded text-center">
            <h1 class="display-6 fw-bold">Bug Reporting &amp; Management System</h1>
            <p class="lead text-muted mx-auto mb-4" style="max-width: 650px;">
                A simple web application for testers, team leads, and developers to report, assign, and track software bugs.
            </p>
            <div class="d-flex justify-content-center gap-2">
                <a href="<?= base_url('login') ?>" class="btn btn-primary px-4">Login</a>
                <a href="<?= base_url('register') ?>" class="btn btn-outline-secondary px-4">Create Account</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h5 card-title">1. Tester</h2>
                        <p class="card-text text-muted mb-0">Submit new bug reports with severity, priority, steps to reproduce, and screenshots.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h5 card-title">2. Team Lead</h2>
                        <p class="card-text text-muted mb-0">Review reported bugs, assign them to developers, and reopen or close tickets.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h5 card-title">3. Developer</h2>
                        <p class="card-text text-muted mb-0">View assigned bugs, update status to In Progress or Resolved, and leave status notes.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-top bg-white py-3 mt-5">
        <div class="container text-center text-muted small">
            &copy; <?= date('Y') ?> BugTrack - Bug Reporting Management
        </div>
    </footer>
</body>
</html>
