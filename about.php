<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us -
        <?php echo SITE_NAME; ?>
    </title>
    <meta name="description" content="Learn more about our construction material calculation tools.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>/index.php">
                <?php echo SITE_NAME; ?>
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white p-5 rounded shadow-sm">
                    <h1 class="mb-4">About
                        <?php echo SITE_NAME; ?>
                    </h1>

                    <p class="lead">We simplify construction math.</p>

                    <p>At
                        <?php echo SITE_NAME; ?>, we understand that accurate material estimation is critical for the
                        success of any construction project, big or small. Whether you are a professional contractor, a
                        civil engineer, or a DIY enthusiast making home improvements, knowing exactly how much material
                        you need can save you time, money, and hassle.
                    </p>

                    <h3>Our Mission</h3>
                    <p>Our mission is to provide free, fast, and accurate calculator tools for the construction
                        industry. We aim to remove the guesswork from material purchasing by providing precise weight
                        and volume calculations based on industry-standard densities.</p>

                    <h3>Why Trust Us?</h3>
                    <p>Our data is sourced from engineering standards and material science databases to ensure the
                        densities used in our calculations are as accurate as possible. We cover a wide range of
                        materials from standard concrete to precious metals.</p>

                    <hr class="my-5">

                    <p class="text-center">
                        <a href="contact.php" class="btn btn-primary">Contact Us</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy;
                <?php echo date('Y'); ?>
                <?php echo SITE_NAME; ?>. All rights reserved.
            </p>
            <small>
                <a href="privacy.php" class="text-white-50 text-decoration-none mx-2">Privacy</a>
                <a href="terms.php" class="text-white-50 text-decoration-none mx-2">Terms</a>
            </small>
        </div>
    </footer>
</body>

</html>