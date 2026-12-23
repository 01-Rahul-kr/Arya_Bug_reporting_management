<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BugTrack | Software Quality Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/bugtrack.css') ?>" rel="stylesheet">
</head>
<body class="app-body">
    <nav class="navbar navbar-expand-lg site-navbar">
        <div class="container">
            <a class="navbar-brand brand-lockup" href="<?= base_url('/') ?>">
                <span class="brand-mark">B</span>
                <span>BugTrack</span>
            </a>
            <div class="d-flex gap-2 ms-auto">
                <a href="<?= base_url('login') ?>" class="btn btn-quiet-light">Sign in</a>
                <a href="<?= base_url('register') ?>" class="btn btn-light btn-rounded">Create account</a>
            </div>
        </div>
    </nav>

    <main>
        <section class="home-hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-7">
                        <span class="eyebrow eyebrow-light">A clearer way to track software issues</span>
                        <h1 class="hero-title mt-4">Find the bug.<br><span>Fix it together.</span></h1>
                        <p class="hero-copy mt-4">Bring reports, assignments, and progress updates into one simple workflow—so every issue reaches the right person and gets resolved.</p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="<?= base_url('register') ?>" class="btn btn-accent btn-lg">Get started <span aria-hidden="true">&rarr;</span></a>
                            <a href="<?= base_url('login') ?>" class="btn btn-outline-light btn-lg">Sign in to BugTrack</a>
                        </div>
                        <div class="hero-note mt-4">Report clearly <span>&bull;</span> Assign confidently <span>&bull;</span> Resolve visibly</div>
                    </div>
                    <div class="col-lg-5">
                        <div class="preview-window">
                            <div class="preview-topbar">
                                <div class="window-dots"><span></span><span></span><span></span></div>
                                <span>Issue overview</span>
                                <span class="preview-live"><i></i> Workflow</span>
                            </div>
                            <div class="preview-content">
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <div>
                                        <div class="preview-label">CURRENT SPRINT</div>
                                        <h2 class="h4 fw-bold mt-2 mb-1">Issue progress</h2>
                                        <p class="text-muted small mb-0">From report to resolution</p>
                                    </div>
                                    <span class="preview-icon">&#8599;</span>
                                </div>
                                <div class="preview-metrics row g-2 mt-3">
                                    <div class="col-4"><div class="metric-card"><strong>01</strong><span>Reported</span></div></div>
                                    <div class="col-4"><div class="metric-card"><strong>02</strong><span>Assigned</span></div></div>
                                    <div class="col-4"><div class="metric-card"><strong>03</strong><span>Resolved</span></div></div>
                                </div>
                                <div class="preview-ticket mt-3">
                                    <div class="d-flex justify-content-between gap-3">
                                        <div><span class="ticket-id">BUG-104</span><h3 class="h6 fw-semibold mt-2 mb-1">Dashboard layout issue</h3><p class="small text-muted mb-0">Assigned to engineering</p></div>
                                        <span class="status-pill">In progress</span>
                                    </div>
                                    <div class="progress mt-3" role="presentation"><div class="progress-bar" style="width: 68%"></div></div>
                                </div>
                                <div class="preview-footer mt-3"><span class="avatar-stack"><i>T</i><i>L</i><i>D</i></span><span>Tester &rarr; Lead &rarr; Developer</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="container section-space" id="workflow">
            <div class="section-heading text-center mx-auto">
                <span class="eyebrow">One shared workflow</span>
                <h2 class="section-title mt-3">Every role knows what to do next.</h2>
                <p class="text-muted mt-3">Keep reports focused, ownership clear, and progress visible at every step.</p>
            </div>
            <div class="row g-4 mt-3">
                <div class="col-md-4">
                    <article class="feature-card h-100">
                        <span class="feature-number">01</span>
                        <h3 class="h5 fw-bold mt-4">Report with context</h3>
                        <p class="text-muted mb-0">Testers describe the issue, add reproduction steps, and attach a screenshot when useful.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="feature-card h-100">
                        <span class="feature-number feature-number-violet">02</span>
                        <h3 class="h5 fw-bold mt-4">Assign with confidence</h3>
                        <p class="text-muted mb-0">Team leads review each report and give a clear owner to move work forward.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="feature-card h-100">
                        <span class="feature-number feature-number-green">03</span>
                        <h3 class="h5 fw-bold mt-4">Resolve with visibility</h3>
                        <p class="text-muted mb-0">Developers update ticket status and share a short note with the team.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="container pb-5">
            <div class="bottom-cta d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
                <div>
                    <span class="eyebrow eyebrow-light">Ready when you are</span>
                    <h2 class="h3 fw-bold text-white mt-3 mb-2">Make the next bug easier to fix.</h2>
                    <p class="text-white-50 mb-0">Sign in to continue or create an account to get started.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-light">Sign in</a>
                    <a href="<?= base_url('register') ?>" class="btn btn-accent">Create account</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container d-flex flex-column flex-sm-row justify-content-between gap-2">
            <span>&copy; <?= date('Y') ?> BugTrack</span>
            <span>Clear reports. Better fixes.</span>
        </div>
    </footer>
</body>
</html>
