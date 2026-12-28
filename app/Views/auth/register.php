<?php
$errors = session()->getFlashdata('errors');
$formValues = session()->getFlashdata('form_values') ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | BugTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">BugTrack</a>
            <div class="ms-auto">
                <a href="<?= base_url('login') ?>" class="btn btn-outline-light btn-sm">Login</a>
            </div>
        </div>
    </nav>

    <main class="container">
        <div class="card auth-card shadow-sm" style="max-width: 540px;">
            <div class="card-header bg-white">
                <h1 class="h4 mb-0">Create Account</h1>
            </div>
            <div class="card-body">
                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('register') ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="user_name" class="form-label">Full Name</label>
                        <input type="text" id="user_name" name="user_name" class="form-control" placeholder="Enter your name" autocomplete="name" value="<?= esc($formValues['user_name'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="user_email" class="form-label">Email Address</label>
                        <input type="email" id="user_email" name="user_email" class="form-control" placeholder="you@example.com" autocomplete="email" value="<?= esc($formValues['user_email'] ?? '') ?>" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="user_password" class="form-label">Password</label>
                            <input type="password" id="user_password" name="user_password" class="form-control" placeholder="Enter a password" autocomplete="new-password" aria-describedby="password-requirements" required>
                            <div id="password-requirements" class="form-text">At least 6 characters, with one uppercase letter and one special character (@, #, $, %, ., &amp; or ?).</div>
                        </div>
                        <div class="col-md-6">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Re-enter password" autocomplete="new-password" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="user_role" class="form-label">Role</label>
                        <select id="user_role" name="user_role" class="form-select" required>
                            <option value="">Select role</option>
                            <option value="tester" <?= ($formValues['user_role'] ?? '') === 'tester' ? 'selected' : '' ?>>Tester</option>
                            <option value="developer" <?= ($formValues['user_role'] ?? '') === 'developer' ? 'selected' : '' ?>>Developer</option>
                            <option value="lead" <?= ($formValues['user_role'] ?? '') === 'lead' ? 'selected' : '' ?>>Team Lead</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>

                <p class="text-center text-muted small mt-3 mb-0">
                    Already have an account? <a href="<?= base_url('login') ?>">Login here</a>
                </p>
            </div>
        </div>
    </main>
            <script>
            setTimeout(function() {
                const alerts = document.querySelectorAll('.auto-hide');

                alerts.forEach(function(alert) {
                    alert.style.display = 'none';
                });
            }, 2000);
        </script>

</body>
</html>
