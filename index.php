<?php require_once __DIR__ . '/includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rate My Teacher</title>

    <!-- Bootstrap -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Our own custom styles (must come AFTER bootstrap) -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Navbar -->
    <?php include('includes/navbar.php'); ?>

    <?php
    // Include the database connection
    require 'config/dbconn.php';

    $conn = mysqli_connect($servername, $username, $password, $db);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get total approved reviews
    $totalReviewsResult = $conn->query("SELECT COUNT(*) as count FROM ratings WHERE status = 'Approved'");
    $totalReviews = $totalReviewsResult->fetch_assoc()['count'];

    // Get reviews per course
    $bcaResult = $conn->query("SELECT COUNT(*) as count FROM ratings r JOIN subjects s ON r.subject_id = s.subject_id WHERE s.course = 'BCA' AND r.status = 'Approved'");
    $bcaReviews = $bcaResult->fetch_assoc()['count'];

    $bbaResult = $conn->query("SELECT COUNT(*) as count FROM ratings r JOIN subjects s ON r.subject_id = s.subject_id WHERE s.course = 'BBA' AND r.status = 'Approved'");
    $bbaReviews = $bbaResult->fetch_assoc()['count'];

    $bbmResult = $conn->query("SELECT COUNT(*) as count FROM ratings r JOIN subjects s ON r.subject_id = s.subject_id WHERE s.course = 'BBM' AND r.status = 'Approved'");
    $bbmReviews = $bbmResult->fetch_assoc()['count'];

    $babsResult = $conn->query("SELECT COUNT(*) as count FROM ratings r JOIN subjects s ON r.subject_id = s.subject_id WHERE s.course = 'BA' AND r.status = 'Approved'");
    $babsReviews = $babsResult->fetch_assoc()['count'];

    $conn->close();
    ?>

    <!-- Hero -->
    <section class="hero">
        <div class="container text-center py-5 mt-3" style="max-width: 700px;">
            <h1 class="display-5 hero-title mb-4">Bring transparency to higher education.</h1>
            <p class="hero-subtitle mb-4">Find your teacher, read honest reviews, and share your own experiences.
                Simple, verified, and community-driven.</p>
            <form class="input-group rounded-pill hero-search mx-auto mb-4" style="max-width: 600px;" method="get" action="pages/search.php">
                <input class="form-control" type="search" name="q" placeholder="Search for a teacher or department" aria-label="Search teachers">
                <button class="btn btn-brand rounded-pill px-4 m-1" type="submit">Search</button>
            </form>

            <div class="trust-row d-flex justify-content-center flex-wrap">
                <span><i class="fa-solid fa-certificate"></i><?= isset($totalReviews) ? number_format($totalReviews) : '0' ?> Reviews</span>
                <span><i class="fa-solid fa-lock"></i>Anonymous</span>
                <span><i class="fa-solid fa-graduation-cap"></i>Verified Schools</span>
            </div>
        </div>
    </section>

    <!-- Popular Courses -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Popular Courses</h2>
                <a href="pages/search.php" class="view-all">View all</a>
            </div>
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <a href="pages/search.php?course=BCA" class="course-card text-decoration-none d-block">
                        <div class="course-icon"><i class="fa-solid fa-laptop"></i></div>
                        <h5>BCA</h5>
                        <p><?= isset($bcaReviews) ? number_format($bcaReviews) : '0' ?> Reviews</p>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="pages/search.php?course=BBA" class="course-card text-decoration-none d-block">
                        <div class="course-icon"><i class="fa-solid fa-chart-line"></i></div>
                        <h5>BBA</h5>
                        <p><?= isset($bbaReviews) ? number_format($bbaReviews) : '0' ?> Reviews</p>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="pages/search.php?course=BBM" class="course-card text-decoration-none d-block">
                        <div class="course-icon"><i class="fa-solid fa-briefcase"></i></div>
                        <h5>BBM</h5>
                        <p><?= isset($bbmReviews) ? number_format($bbmReviews) : '0' ?> Reviews</p>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="pages/search.php?course=BA" class="course-card text-decoration-none d-block">
                        <div class="course-icon"><i class="fa-solid fa-flask"></i></div>
                        <h5>BA</h5>
                        <p><?= isset($babsReviews) ? number_format($babsReviews) : '0' ?> Reviews</p>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Built for students -->
    <section class="built-for" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="mb-3">Built for students.</h2>
                    <p class="intro mb-4">We believe every student deserves to know what to expect before stepping into
                        a classroom. Our platform is built on three simple pillars.</p>

                    <div class="feature-item">
                        <i class="fa-solid fa-circle-check"></i>
                        <div>
                            <h6>Verified Identities</h6>
                            <p>We use university email verification to ensure only real students leave reviews.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fa-solid fa-circle-check"></i>
                        <div>
                            <h6>Simple Grading</h6>
                            <p>Easy-to-understand metrics for clarity, helpfulness, and course difficulty.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <i class="fa-solid fa-circle-check"></i>
                        <div>
                            <h6>Community Moderation</h6>
                            <p>Our community helps flag unhelpful or abusive content to maintain quality.</p>
                        </div>
                    </div>
                <a href="pages/search.php" class="btn btn-brand px-4 py-2 mt-2">Start Browsing Teachers</a>

                </div>
                <div class="col-lg-6 d-none d-lg-block"></div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include('includes/footer.php'); ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>

</html>