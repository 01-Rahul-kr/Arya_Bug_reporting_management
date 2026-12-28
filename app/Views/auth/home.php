<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BugTrack - Bug Tracking System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">


    <style>
        body {
            background-color: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #212529;
        }

        .hero-section {
            background-color: #e9ecef;
            padding: 80px 20px;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 38px;
            font-weight: bold;
        }

        .hero-section p {
            font-size: 18px;
            color: #555;
            max-width: 650px;
            margin: 20px auto;
        }

        .feature-section {
            padding: 60px 0;
        }

        .feature-card {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 25px;
            height: 100%;
            text-align: center;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .feature-card h4 {
            margin-bottom: 15px;
        }

        .step-number {
            display: inline-block;
            background-color: #0d6efd;
            color: white;
            width: 40px;
            height: 40px;
            line-height: 40px;
            border-radius: 50%;
            margin-bottom: 15px;
            font-weight: bold;
        }

        footer {
            background-color: #212529;
            color: white;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark">
        <div class="container">

            <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">
                BugTrack
            </a>

            <div>
                <a href="<?= base_url('login') ?>"
                   class="btn btn-outline-light btn-sm me-2">
                    Login
                </a>

                <a href="<?= base_url('register') ?>"
                   class="btn btn-primary btn-sm">
                    Register
                </a>
            </div>

        </div>
    </nav>


    <!-- Hero Section -->
    <section class="hero-section">

        <div class="container">

            <h1>Welcome to BugTrack</h1>

            <p>
                A simple Bug Tracking System that helps testers,
                team leads and developers report, assign and
                resolve software bugs efficiently.
            </p>

            <div class="mt-4">

                <a href="<?= base_url('register') ?>"
                   class="btn btn-primary btn-lg me-2">
                    Get Started
                </a>

                <a href="<?= base_url('login') ?>"
                   class="btn btn-outline-dark btn-lg">
                    Login
                </a>

            </div>

        </div>

    </section>


    <!-- Features Section -->
    <section class="feature-section">

        <div class="container">

            <h2 class="text-center mb-2">
                How BugTrack Works
            </h2>

            <p class="text-center text-muted mb-5">
                Three roles working together to manage software bugs.
            </p>

            <div class="row g-4">

                <!-- Tester -->
                <div class="col-md-4">

                    <div class="feature-card">

                        <span class="step-number">1</span>

                        <h4>Tester</h4>

                        <p class="text-muted">
                            Testers report bugs by providing
                            a title, description, severity,
                            priority and screenshots.
                        </p>

                        <p class="small text-primary">
                            Report Bugs
                        </p>

                    </div>

                </div>


                <!-- Team Lead -->
                <div class="col-md-4">

                    <div class="feature-card">

                        <span class="step-number bg-success">2</span>

                        <h4>Team Lead</h4>

                        <p class="text-muted">
                            Team leads review reported bugs
                            and assign them to developers
                            based on the issue.
                        </p>

                        <p class="small text-success">
                            Review & Assign
                        </p>

                    </div>

                </div>


                <!-- Developer -->
                <div class="col-md-4">

                    <div class="feature-card">

                        <span class="step-number bg-warning text-dark">3</span>

                        <h4>Developer</h4>

                        <p class="text-muted">
                            Developers work on assigned bugs,
                            fix the issues and update
                            their status.
                        </p>

                        <p class="small text-warning">
                            Fix & Update
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- Footer -->
    <footer>

        <div class="container">

            <p class="mb-0">
                &copy; <?= date('Y') ?> BugTrack |
                Bug Tracking and Management System
            </p>

        </div>

    </footer>

</body>
</html>