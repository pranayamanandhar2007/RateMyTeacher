<?php
$basePath = $basePath ?? '';
if (!isset($conn)) {
    require_once __DIR__ . '/../config/dbconn.php';
}
require_once __DIR__ . '/auth.php';
$studentEmail = currentStudentEmail($conn);
?>
<nav class="navbar navbar-expand-lg bg-white py-1">
        <div class="container">
            <a class="navbar-brand brand-name me-5" href="<?= $basePath ?>index.php">
                <img src="../images/logo.jpeg" alt="RateMyTeacher" class="navbar-logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3">
                    <li class="nav-item dropdown">
                        <a class="nav-link nav-link-custom dropdown-toggle px-2 py-1" href="#" id="navBrowseDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-search me-1 text-primary"></i> Browse Teachers
                        </a>
                        <ul class="dropdown-menu shadow-sm border-0 mt-2 rounded-3 py-2" aria-labelledby="navBrowseDropdown">
                            <li><a class="dropdown-item py-2 px-3" href="<?= $basePath ?>pages/search.php"><i class="fa-solid fa-table me-2 text-muted"></i> All Teachers</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><a class="dropdown-item py-2 px-3" href="<?= $basePath ?>pages/search.php?sort=highest"><i class="fa-solid fa-trophy me-2 text-warning"></i> Top Rated</a></li>
                            <li><a class="dropdown-item py-2 px-3" href="<?= $basePath ?>pages/search.php?sort=reviews"><i class="fa-solid fa-book me-2 text-info"></i> Most Reviewed</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom px-2 py-1" href="<?= $basePath ?>index.php#about">
                            <i class="fa-solid fa-circle-info me-1 text-secondary"></i> About
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <?php if ($studentEmail): ?>
                        <span class="account-email text-truncate" title="<?= htmlspecialchars($studentEmail) ?>"><?= htmlspecialchars($studentEmail) ?></span>
                        <a class="btn btn-logout px-3 py-2" href="<?= $basePath ?>pages/logout.php">Log out</a>
                    <?php else: ?>
                        <a class="nav-link-custom text-decoration-none px-3 py-2" href="<?= $basePath ?>pages/login.php">Login</a>
                        <a class="btn btn-brand px-3 py-2" href="<?= $basePath ?>pages/register.php">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>