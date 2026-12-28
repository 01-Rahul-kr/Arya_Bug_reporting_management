<?php
$error = session()->getFlashdata('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link Facebook | BugTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container">
    <div class="card auth-card p-4" style="max-width: 500px;">
        <h1 class="h4 text-center">Link Facebook Account</h1>
        <p class="text-muted">Enter your BugTrack password to link <?= esc($facebookEmail) ?>.</p>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= esc($error) ?></div>
        <?php endif; ?>
        <form action="<?= site_url('auth/facebook/link') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="user_password" class="form-label">BugTrack Password</label>
                <input id="user_password" type="password" name="user_password" class="form-control"
                       autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Link and Sign In</button>
        </form>
    </div>
</main>
</body>
</html>
