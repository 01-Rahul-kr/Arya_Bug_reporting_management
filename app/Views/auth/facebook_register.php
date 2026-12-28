<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facebook Registration | BugTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container">
    <div class="card auth-card p-4" style="max-width: 500px;">
        <h1 class="h4 text-center">Complete Registration</h1>
        <?php $errors = session()->getFlashdata('errors') ?? []; ?>
        <?php if ($errors): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form action="<?= site_url('auth/facebook/register') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="user_name" class="form-label">Name</label>
                <input id="user_name" type="text" name="user_name" class="form-control"
                       value="<?= esc(old('user_name', $facebookName)) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" value="<?= esc($facebookEmail) ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="user_role" class="form-label">Select Role</label>
                <select id="user_role" name="user_role" class="form-select" required>
                    <option value="">Select Role</option>
                    <option value="tester">Tester</option>
                    <option value="developer">Developer</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Create Account</button>
        </form>
    </div>
</main>
</body>
</html>
