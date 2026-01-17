<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Service -
        <?php echo SITE_NAME; ?>
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card p-5">
            <h1>Terms of Service</h1>
            <p>Last updated:
                <?php echo date('F d, Y'); ?>
            </p>

            <h3>1. Terms</h3>
            <p>By accessing this website, you are agreeing to be bound by these website Terms and Conditions of Use.</p>

            <h3>2. Disclaimer</h3>
            <p>The materials on
                <?php echo SITE_NAME; ?>'s website are provided "as is". We make no warranties regarding the accuracy of
                the calculations provided. Always verify important structural calculations with a professional engineer.
            </p>

            <h3>3. Usage</h3>
            <p>Permission is granted to use the calculating tools on this website for personal or commercial use.
                However, you may not attempting to decompile or reverse engineer any software contained on this website.
            </p>

            <a href="index.php" class="btn btn-secondary mt-3">Back to Home</a>
        </div>
    </div>
</body>

</html>