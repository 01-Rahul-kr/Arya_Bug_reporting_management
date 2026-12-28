<?php
$errors = session()->getFlashdata('errors');
$error = session()->getFlashdata('error');
$success = session()->getFlashdata('success');
$formValues = session()->getFlashdata('form_values') ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | BugTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
    
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">BugTrack</a>
            <div class="ms-auto">
                <a href="<?= base_url('register') ?>" class="btn btn-outline-light btn-sm">Register</a>
            </div>
        </div>
    </nav>

    <main class="container">
        <div class="card auth-card shadow-sm">
            <div class="card-header bg-white">
                <h1 class="h4 mb-0">Login</h1>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                        <div class="alert alert-success"><?= esc($success) ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= esc($error) ?></div>
                    <?php endif; ?>
                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <strong>Please correct the following:</strong>
                            <ul class="mb-0">
                                <?php foreach ($errors as $validationError): ?>
                                    <li><?= esc($validationError) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                <form action="<?= base_url('login') ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="user_email" class="form-label">Email Address</label>
                        <input type="email" id="user_email" name="user_email" class="form-control" placeholder="you@example.com" autocomplete="email" value="<?= esc($formValues['user_email'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="user_password" class="form-label">Password</label>
                        <input type="password" id="user_password" name="user_password" class="form-control" placeholder="Enter your password" autocomplete="current-password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">login</button>
                </form>
                <div class="text-center mt-3 mb-3">
                    <span>OR continue with</span>
                </div>


                <div>
                <a href="<?= base_url('auth/google') ?>"class="btn btn-outline-dark w-100">google
            </a>
                <a href="<?= base_url('auth/facebook') ?>"
                class="btn btn-primary w-100 mt-2"> Facebook</a>
                </div>
                <p class="text-center text-muted small mt-3 mb-0"> Don't have an account? <a href="<?= base_url('register') ?>">Register here</a> </p>
                
            </div>
        </div>
    </main>
</body>
</html>
