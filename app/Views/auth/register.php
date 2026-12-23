<?php
$errors = session()->getFlashdata('errors');
$formValues = session()->getFlashdata('form_values') ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account | BugTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
</head>
<body class="app-body">
    <main class="auth-shell">
        <div class="container auth-container">
            <div class="auth-card row g-0">
                <aside class="col-lg-5 auth-aside d-flex flex-column justify-content-between">
                    <div>
                        <a class="navbar-brand brand-lockup" href="<?= base_url('/') ?>">
                            <span class="brand-mark">B</span><span>BugTrack</span>
                        </a>
                        <span class="eyebrow eyebrow-light d-block mt-5">Get started</span>
                        <h1 class="h2 fw-bold mt-3">A better workflow for the whole team.</h1>
                        <p class="mt-3 mb-0">Create an account and join the report, triage, and resolution process.</p>
                    </div>
                    <ul class="auth-aside-list">
                        <li>Report clear, actionable issues</li>
                        <li>Know who owns each ticket</li>
                        <li>Keep progress visible to the team</li>
                    </ul>
                </aside>

                <section class="col-lg-7 auth-form-panel">
                    <a href="<?= base_url('/') ?>" class="small text-decoration-none">&larr; Back to home</a>
                    <h2 class="h3 fw-bold mt-4 mb-2">Create your account</h2>
                    <p class="text-muted mb-4">Fill in your details to get started with BugTrack.</p>

                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <strong>Please correct the following:</strong>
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
                            <label for="user_name" class="form-label">Full name</label>
                            <input type="text" id="user_name" name="user_name" class="form-control" placeholder="Enter your name" autocomplete="name" value="<?= esc($formValues['user_name'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="user_email" class="form-label">Email address</label>
                            <input type="email" id="user_email" name="user_email" class="form-control" placeholder="you@example.com" autocomplete="email" value="<?= esc($formValues['user_email'] ?? '') ?>" required>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="user_password" class="form-label">Password</label>
                                <input type="password" id="user_password" name="user_password" class="form-control" placeholder="At least 6 characters" autocomplete="new-password" required>
                            </div>
                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label">Confirm password</label>
                                <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Enter it again" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="mt-3 mb-4">
                            <label for="user_role" class="form-label">Portal role</label>
                            <select id="user_role" name="user_role" class="form-select" required>
                                <option value="">Choose your role</option>
                                <option value="tester" <?= ($formValues['user_role'] ?? '') === 'tester' ? 'selected' : '' ?>>Tester</option>
                                <option value="developer" <?= ($formValues['user_role'] ?? '') === 'developer' ? 'selected' : '' ?>>Developer</option>
                                <option value="lead" <?= ($formValues['user_role'] ?? '') === 'lead' ? 'selected' : '' ?>>Team lead</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">Create account</button>
                    </form>
                    <p class="text-center text-muted mt-4 mb-0">
                        Already have an account? <a href="<?= base_url('login') ?>" class="fw-semibold text-decoration-none">Sign in</a>
                    </p>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
