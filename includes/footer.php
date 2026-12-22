<?php $basePath = $basePath ?? ''; ?>
<footer>
    <div class="container">
        <div class="row">
            <div class="col-lg-5 mb-4 mb-lg-0">
                <div class="brand-name mb-2">
                    <img src="../images/logo.jpeg" alt="RateMyTeacher" class="footer-logo">
                </div>
                <p class="copyright">© 2026 Academic. All rights reserved.</p>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Platform</h6>
                    <a href="<?= $basePath ?>pages/search.php">Browse</a>
                    <a href="<?= $basePath ?>pages/search.php?sort=highest">Top Lists</a>
                    <a href="<?= $basePath ?>pages/search.php">Schools</a>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Legal</h6>
                    <a href="<?= $basePath ?>index.php#about">Privacy</a>
                    <a href="<?= $basePath ?>index.php#about">Terms</a>
                    <a href="<?= $basePath ?>index.php#about">Guidelines</a>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Support</h6>
                    <a href="<?= $basePath ?>index.php#about">Help Center</a>
                    <a href="mailto:support@ratemyteacher.local">Contact</a>
            </div>
        </div>
    </div>
</footer>

