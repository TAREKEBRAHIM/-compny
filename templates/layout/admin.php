<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= h($this->fetch('title') ?: 'Admin Dashboard') ?>
    </title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.2/dist/css/adminlte.min.css">
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">

      
<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">

        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
        </ul>

        <span class="navbar-text">
            Admin Panel
        </span>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <?= $this->Html->link(
                    '<i class="bi bi-box-arrow-right me-1"></i> Logout',
                    '/admin/logout',
                    [
                        'class' => 'nav-link text-danger',
                        'escape' => false
                    ]
                ) ?>
            </li>
        </ul>

    </div>
</nav>


        <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

            <div class="sidebar-brand">
                <a href="/admin" class="brand-link">
                    <span class="brand-text fw-light">Company Admin</span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" role="menu">

                        <li class="nav-item">
                            <a href="/admin" class="nav-link">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/admin/pages" class="nav-link">
                                <i class="nav-icon bi bi-file-text"></i>
                                <p>Pages</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/admin/services" class="nav-link">
                                <i class="nav-icon bi bi-briefcase"></i>
                                <p>Services</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/admin/projects" class="nav-link">
                                <i class="nav-icon bi bi-folder"></i>
                                <p>Projects</p>
                            </a>
                        </li>

                    </ul>
                </nav>
            </div>
        </aside>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <h3 class="mb-0">
                        <?= h($this->fetch('title') ?: 'Dashboard') ?>
                    </h3>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <?= $this->Flash->render() ?>
                    <?= $this->fetch('content') ?>
                </div>
            </div>
        </main>

        <footer class="app-footer">
            <strong>Company Website</strong>
        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.10.2/dist/js/adminlte.min.js"></script>
    <?= $this->fetch('script') ?>

</body>
</html>
