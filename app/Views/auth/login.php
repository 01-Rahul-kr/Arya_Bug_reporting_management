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
    <title>Sign in | BugTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
    <style>
        form i {
            margin-left: -30px;
            cursor: pointer;
        }
    </style>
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
                        <span class="eyebrow eyebrow-light d-block mt-5">Welcome back</span>
                        <h1 class="h2 fw-bold mt-3">Your team's next fix starts here.</h1>
                        <p class="mt-3 mb-0">Sign in to review reports, follow assigned work, and keep every issue moving.</p>
                    </div>
                    <ul class="auth-aside-list">
                        <li>One place for every bug report</li>
                        <li>Clear owners and status updates</li>
                        <li>A smoother path to resolution</li>
                    </ul>
                </aside>

                <section class="col-lg-7 auth-form-panel">
                    <a href="<?= base_url('/') ?>" class="small text-decoration-none">&larr; Back to home</a>
                    <h2 class="h3 fw-bold mt-4 mb-2">Sign in to your account</h2>
                    <p class="text-muted mb-4">Enter your account details to continue.</p>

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
                            <label for="user_email" class="form-label">Email address</label>
                            <input type="email" id="user_email" name="user_email" class="form-control" placeholder="you@example.com" autocomplete="email" value="<?= esc($formValues['user_email'] ?? '') ?>" required>
                        </div>
                        <div class="mb-4">
                            <label for="user_password" class="form-label">Password</label>
                            <input type="password" id="user_password" name="user_password" class="form-control" placeholder="Enter your password" autocomplete="current-password" required>
                            <i class="bi bi-eye-slash" id="togglePassword"></i>
                        </div>
                        <script>
                                const togglePassword = document
                                    .querySelector('#togglePassword');
                                const password = document.querySelector('#password');
                                togglePassword.addEventListener('click', () => {
                                    
                                    const type = password
                                        .getAttribute('type') === 'password' ?
                                        'text' : 'password';
                                    password.setAttribute('type', type);
                                    
                                    this.classList.toggle('bi-eye');
                                });
                        </script>
                        <button type="submit" class="btn btn-primary btn-lg w-100">Sign in</button>
                    </form>
                    <p class="text-center text-muted mt-4 mb-0">
                        New to BugTrack? <a href="<?= base_url('register') ?>" class="fw-semibold text-decoration-none">Create an account</a>
                    </p>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
