
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BugTrack - Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">

    <div class="card shadow p-4" style="width: 100%; max-width: 420px;">

        <h2 class="text-center mb-2">Bug-Reporting-System</h2>
        <p class="text-center text-muted mb-4">Login to your account</p>

        <?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <?php foreach (session()->getFlashdata('errors') as $err): ?>
            <p><?= esc($err) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
        <script>
        setTimeout(function() {
            let message = document.getElementById('flash');

            if (message) {
                message.remove();
            }
        }, 1500);
        </script>

        <form action="<?= base_url('login') ?>" method="post">

            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="user_email" class="form-control"
                       placeholder="Enter your email" required>
            </div>
         
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="user_password" class="form-control"
                       placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Login
            </button>
              <div class="mt-3 text-center">
                <p class="text-muted">Don't have an account? <a href="<?= base_url('register') ?>">Register here</a></p>
              </div>
        </form>

    </div>

</div>

</body>
</html>
