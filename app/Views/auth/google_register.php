<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Google Registration - BugTrack</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"rel="stylesheet">
        <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">

</head>

<body class="bg-light">

<main class="container">

    <div class="card auth-card p-4" style="max-width: 500px;">

        <h3 class="text-center">Complete Registration</h3>

        <p class="text-muted text-center">
            Complete your BugTrack account.
        </p>

        <?php $errors = session()->getFlashdata('errors') ?? []; ?>

        <?php if ($errors): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            </main>
        <?php endif; ?>

        <form action="<?= site_url('auth/google/register') ?>"
              method="post">

            <?= csrf_field() ?>

            <div class="mb-3">

                <label class="form-label">Name</label>

                <input
                    type="text"
                    name="user_name"
                    class="form-control"
                    value="<?= esc(old('user_name', $googleName)) ?>"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">Email</label>

                <input
                    type="email"
                    class="form-control"
                    value="<?= esc($googleEmail) ?>"
                    readonly
                >

            </div>

            <div class="mb-3">

                <label class="form-label">Select Role</label>

                <select name="user_role"
                        class="form-select"
                        required>

                    <option value="">Select Role</option>
                    <option value="tester">Tester</option>
                    <option value="developer">Developer</option>
                    <option value="lead">Team Lead</option>

                </select>

            </div>

            <button type="submit" class="btn btn-primary w-100">
                Create Account
            </button>

        </form>

    </div>

</div>

</body>
</html>