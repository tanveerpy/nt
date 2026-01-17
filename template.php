
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="<?php echo $meta_desc; ?>">
    <link rel="canonical" href="<?php echo $canonical_url; ?>">

    <!-- Open Graph / Social Media -->
    <meta property="og:title" content="<?php echo $page_title; ?>">
    <meta property="og:description" content="<?php echo $meta_desc; ?>">
    <meta property="og:url" content="<?php echo $canonical_url; ?>">
    <meta property="og:type" content="<?php echo ($page === 'blog_post') ? 'article' : 'website'; ?>">
    <?php if ($og_image): ?>
        <meta property="og:image" content="<?php echo $og_image; ?>">
    <?php endif; ?>

    <!-- Favicon (SVG) -->
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'><path fill='%230d6efd' d='M2 2h12v12H2V2zm2 2v2h2V4H4zm4 0v2h2V4H8zm4 0v2h2V4h-2zm-8 4v2h2V8H4zm4 0v2h2V8H8zm4 0v2h2V8h-2zm-8 4v2h2v-2H4zm4 0v2h2v-2H8zm4 0v2h2v-2h-2z'/></svg>">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f8f9fa;
        }

        /* Ad Styles */
        .ad-container {
            text-align: center;
            margin: 20px 0;
        }

        .ad-label {
            font-size: 0.75rem;
            color: #adb5bd;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
            display: block;
        }

        .ad-slot {
            background: #eee;
            border: 1px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #aaa;
            margin: 0 auto;
        }

        .sidebar-ad {
            min-height: 600px;
            width: 100%;
        }

        .content-ad {
            min-height: 280px;
            width: 100%;
            max-width: 100%;
        }

        .calculator-card {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-top: 5px solid #0d6efd;
            margin-bottom: 30px;
        }

        .material-list-item {
            transition: transform 0.2s;
        }

        .material-list-item:hover {
            transform: translateY(-3px);
        }

        /* Infographic Styles */
        .infographic-box {
            background: #f8f9fa;
            border: 2px solid #0d6efd;
            border-radius: 10px;
            padding: 20px;
            margin: 30px 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .infographic-title {
            color: #0d6efd;
            text-align: center;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            text-align: center;
        }

        .stat-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }

        .stat-value {
            display: block;
            font-size: 2rem;
            font-weight: bold;
            color: #198754;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #6c757d;
            text-transform: uppercase;
        }

        .step-list {
            list-style: none;
            padding: 0;
        }

        .step-list li {
            position: relative;
            padding-left: 50px;
            margin-bottom: 20px;
        }

        .step-list li::before {
            content: "\f00c";
            /* Check icon */
            font-family: "bootstrap-icons";
            position: absolute;
            left: 0;
            top: 0;
            width: 35px;
            height: 35px;
            background: #0d6efd;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Infographic Styles */
        .infographic-box {
            background: #f8f9fa;
            border: 2px solid #0d6efd;
            border-radius: 10px;
            padding: 20px;
            margin: 30px 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .infographic-title {
            color: #0d6efd;
            text-align: center;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            text-align: center;
        }

        .stat-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }

        .stat-value {
            display: block;
            font-size: 2rem;
            font-weight: bold;
            color: #198754;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #6c757d;
            text-transform: uppercase;
        }

        .step-list {
            list-style: none;
            padding: 0;
        }

        .step-list li {
            position: relative;
            padding-left: 50px;
            margin-bottom: 20px;
        }

        .step-list li::before {
            content: "\f00c";
            /* Check icon */
            font-family: "bootstrap-icons";
            position: absolute;
            left: 0;
            top: 0;
            width: 35px;
            height: 35px;
            background: #0d6efd;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Print Styles */
        @media print {

            .ad-container,
            .related-materials,
            footer,
            nav,
            #cookie-consent,
            .btn-primary {
                display: none !important;
            }

            .calculator-card {
                border: 1px solid #ccc;
                box-shadow: none;
            }

            body {
                background: #fff;
            }

            a {
                text-decoration: none;
                color: #000;
            }
        }
    </style>

    <!-- JSON-LD Schema Markup -->
    <?php if ($page === 'calculator' && $current_material): ?>
        <script type="application/ld+json">
                                        {
                                          "@context": "https://schema.org",
                                          "@type": "SoftwareApplication",
                                          "name": "<?php echo $current_material['name']; ?> Weight Calculator",
                                          "applicationCategory": "BusinessApplication",
                                          "operatingSystem": "Web",
                                          "description": "Calculate the weight and volume of <?php echo $current_material['name']; ?>.",
                                          "offers": { "@type": "Offer", "price": "0", "priceCurrency": "USD" }
                                        }
                                        </script>
        <script type="application/ld+json">
                                        {
                                          "@context": "https://schema.org",
                                          "@type": "BreadcrumbList",
                                          "itemListElement": [{
                                            "@type": "ListItem", "position": 1, "name": "Home", "item": "<?php echo BASE_URL; ?>/index.php"
                                          },{
                                            "@type": "ListItem", "position": 2, "name": "<?php echo $current_material['name']; ?>", "item": "<?php echo BASE_URL; ?>/calculator/<?php echo $current_material['slug']; ?>"
                                          }]
                                        }
                                        </script>
    <?php elseif ($page === 'blog_post' && $current_post): ?>
        <script type="application/ld+json">
                                        {
                                          "@context": "https://schema.org",
                                          "@type": "Article",
                                          "headline": "<?php echo $current_post['title']; ?>",
                                          "datePublished": "<?php echo $current_post['date']; ?>",
                                          "author": {
                                            "@type": "Person",
                                            "name": "<?php echo $current_post['author']; ?>"
                                          }
                                        }
                                        </script>
    <?php endif; ?>

</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>"><?php echo SITE_NAME; ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/blog">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row">

            <!-- Main Content Area -->
            <div class="col-lg-8">

                <?php if ($page === 'home'): ?>
                    <h1 class="mb-4">Construction Material Calculators</h1>
                    <p class="lead">Select a material below to calculate its weight and volume.</p>

                    <div class="row">
                        <?php foreach ($materials as $m): ?>
                            <div class="col-md-6 mb-3">
                                <div class="card material-list-item h-100">
                                    <div class="card-body">
                                        <h5 class="card-title"><a href="<?php echo BASE_URL; ?>/calculator/<?php echo $m['slug']; ?>"
                                                class="text-decoration-none stretched-link"><?php echo $m['name']; ?></a></h5>
                                        <p class="card-text small text-muted"><?php echo substr($m['description'], 0, 80); ?>...
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php elseif ($page === 'blog'): ?>

                    <h1 class="mb-4">Construction Guides & Articles</h1>
                    <p class="lead">Expert advice on materials, estimation, and construction techniques.</p>

                    <div class="card bg-light p-3 mb-4 border-0">
                        <div class="ad-container m-0">
                            <span class="ad-label">Advertisement</span>
                            <div class="ad-slot content-ad" style="min-height: 100px;">Ad Space</div>
                        </div>
                    </div>

                    <div class="row">
                        <?php foreach ($blog_posts as $post): ?>
                            <div class="col-md-6 mb-4">
                                <div class="card h-100 shadow-sm border-0">
                                    <div class="card-body">
                                        <h5 class="card-title h5">
                                            <a href="<?php echo BASE_URL; ?>/blog/<?php echo $post['slug']; ?>"
                                                class="text-decoration-none stretched-link text-dark">
                                                <?php echo $post['title']; ?>
                                            </a>
                                        </h5>
                                        <h6 class="card-subtitle mb-3 text-muted small">
                                            <?php echo date('M d, Y', strtotime($post['date'])); ?>
                                        </h6>
                                        <p class="card-text small text-secondary"><?php echo $post['excerpt']; ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php elseif ($page === 'blog_post' && $current_post): ?>

                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/blog">Blog</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo $current_post['title']; ?>
                            </li>
                        </ol>
                    </nav>

                    <article class="bg-white p-4 rounded shadow-sm border-top border-5 border-primary">
                        <h1 class="mb-3 display-6 mt-2"><?php echo $current_post['title']; ?></h1>
                        <div class="d-flex justify-content-between align-items-center text-muted mb-4 pb-3 border-bottom">
                            <small><i class="bi bi-person"></i> <?php echo $current_post['author']; ?></small>
                            <small><i class="bi bi-calendar"></i>
                                <?php echo date('F d, Y', strtotime($current_post['date'])); ?></small>
                        </div>

                        <div class="ad-container">
                            <span class="ad-label">Advertisement</span>
                            <div class="ad-slot content-ad">Ad Space</div>
                        </div>

                        <div class="content-article mt-4">
                            <?php echo $current_post['content']; ?>
                        </div>
                    </article>

                <?php elseif ($page === 'calculator' && $current_material): ?>

                    <!-- Breadcrumbs -->
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo $current_material['name']; ?>
                            </li>
                        </ol>
                    </nav>

                    <h1>Calculate <?php echo $current_material['name']; ?> Weight & Volume</h1>
                    <p class="lead"><?php echo $current_material['description']; ?></p>

                    <?php
                    $img_path = "images/" . $current_material['slug'] . ".jpg";
                    if (file_exists($img_path)):
                        ?>
                        <img src="<?php echo $img_path; ?>" alt="<?php echo $current_material['name']; ?>"
                            class="img-fluid rounded mb-4 shadow-sm" style="max-height: 400px; width: 100%; object-fit: cover;">
                    <?php endif; ?>

                    <!-- Calculator Tool -->
                    <div class="calculator-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0"><i class="bi bi-calculator"></i> Calculator</h4>
                        </div>

                        <!-- Validation Alert Placeholder -->
                        <div id="validationAlert" class="alert alert-warning d-none" role="alert">
                            Please check your inputs. All dimensions must be valid numbers.
                        </div>

                        <form id="calcForm">
                            <input type="hidden" id="density" value="<?php echo $current_material['density_kg_m3']; ?>">

                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Length</label>
                                    <input type="number" step="0.01" class="form-control" id="length" required
                                        placeholder="0.00">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Width</label>
                                    <input type="number" step="0.01" class="form-control" id="width" required
                                        placeholder="0.00">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Depth/Height</label>
                                    <input type="number" step="0.01" class="form-control" id="depth" required
                                        placeholder="0.00">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Unit</label>
                                <select class="form-select" id="unit">
                                    <option value="meters">Meters (m)</option>
                                    <option value="feet">Feet (ft)</option>
                                    <option value="yards">Yards (yd)</option>
                                    <option value="inches">Inches (in)</option>
                                </select>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-primary btn-lg"
                                    onclick="calculate()">Calculate</button>
                            </div>

                            <div id="results" class="mt-4 p-3 bg-light rounded d-none border">
                                <h5>Results:</h5>
                                <p><strong>Volume:</strong> <span id="res-vol">0</span> m³</p>
                                <p><strong>Estimated Weight:</strong> <span id="res-weight">0</span> kg (<span
                                        id="res-lbs">0</span> lbs)</p>
                            </div>
                        </form>
                    </div>

                    <!-- Content Injection (SEO Optimized) -->
                    <div class="content-article">

                        <!-- Ad Slot 1 -->
                        <div class="ad-container">
                            <span class="ad-label">Advertisement</span>
                            <div class="ad-slot content-ad">Ad Space</div>
                        </div>

                        <h2 class="mt-4">How to Calculate <?php echo $current_material['name']; ?> Weight</h2>
                        <p>Calculating the weight of <strong><?php echo $current_material['name']; ?></strong> is
                            straightforward if you know the volume and the density. The density of
                            <?php echo $current_material['name']; ?> is approximately
                            <strong><?php echo $current_material['density_kg_m3']; ?> kg/m³</strong> (kilograms per cubic
                            meter).
                        </p>

                        <h3>Step-by-Step Formula</h3>
                        <p>To find the total mass, use the standard engineering formula:</p>
                        <div class="alert alert-secondary text-center">
                            <h4 class="mb-0">Weight = Volume &times; Density</h4>
                            <small>(m = V &times; &rho;)</small>
                        </div>

                        <ol>
                            <li><strong>Measure the Volume:</strong> First, determine the total volume of space you need to
                                fill. This is calculated by multiplying length × width × depth. Make sure all measurements
                                are in the same unit (e.g., meters).</li>
                            <li><strong>Identify the Density:</strong> For <?php echo $current_material['name']; ?>, the
                                standard density is <strong><?php echo $current_material['density_kg_m3']; ?>
                                    kg/m³</strong>.</li>
                            <li><strong>Multiply:</strong> Multiply your volume (in cubic meters) by the density to get the
                                total weight in kilograms.</li>
                        </ol>

                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Quick Reference: <?php echo $current_material['name']; ?> Weight
                                    Chart</h5>
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Volume</th>
                                            <th>Weight (kg)</th>
                                            <th>Weight (lbs)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1 cubic meter (m<sup>3</sup>)</td>
                                            <td><?php echo $current_material['density_kg_m3']; ?> kg</td>
                                            <td><?php echo number_format($current_material['density_kg_m3'] * 2.20462, 1); ?>
                                                lbs</td>
                                        </tr>
                                        <tr>
                                            <td>1 cubic yard (yd<sup>3</sup>)</td>
                                            <td><?php echo number_format($current_material['density_kg_m3'] * 0.764555, 1); ?>
                                                kg</td>
                                            <td><?php echo number_format($current_material['density_kg_m3'] * 0.764555 * 2.20462, 1); ?>
                                                lbs</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <small class="text-muted"><em>*Values are approximate based on average density.</em></small>
                            </div>
                        </div>

                        <h3>Why <?php echo $current_material['name']; ?> Density Matters</h3>
                        <p>Understanding the density of <strong><?php echo $current_material['name']; ?></strong> is crucial
                            for cost estimation, structural integrity, and logistics.
                            With a density of <?php echo $current_material['density_kg_m3']; ?> kg/m³, you must ensure that
                            your transport vehicles (trucks, trailers, or wheelbarrows) and support structures can safely
                            handle the load.
                            Overloading can lead to safety hazards, mechanical failures of equipment, or structural
                            collapse.</p>

                        <h3><?php echo $current_material['name']; ?> Usage Tips</h3>
                        <p><?php echo $current_material['usage_guide']; ?></p>

                        <h3>Frequently Asked Questions about <?php echo $current_material['name']; ?></h3>
                        <div class="accordion mb-5" id="faqAccordion">
                            <?php foreach ($current_material['faqs'] as $index => $faq): ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading<?php echo $index; ?>">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapse<?php echo $index; ?>">
                                            <?php echo $faq['q']; ?>
                                        </button>
                                    </h2>
                                    <div id="collapse<?php echo $index; ?>" class="accordion-collapse collapse"
                                        data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            <?php echo $faq['a']; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Related Materials -->
                        <div class="related-materials mt-5 pt-4 border-top">
                            <h4>Other Materials You Might Need</h4>
                            <div class="row">
                                <?php
                                $others = array_filter($materials, function ($m) use ($current_material) {
                                    return $m['id'] !== $current_material['id'];
                                });
                                shuffle($others);
                                $related = array_slice($others, 0, 3);
                                foreach ($related as $r):
                                    ?>
                                    <div class="col-md-4 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body p-3">
                                                <h6 class="card-title mb-1"><a href="<?php echo BASE_URL; ?>/calculator/<?php echo $r['slug']; ?>"
                                                        class="text-decoration-none stretched-link"><?php echo $r['name']; ?></a>
                                                </h6>
                                                <small class="text-muted"><?php echo $r['density_kg_m3']; ?> kg/m³</small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                <?php elseif ($page === '404'): ?>
                    <div class="text-center py-5">
                        <h1 class="display-1">404</h1>
                        <p class="lead">Material Not Found</p>
                        <a href="<?php echo BASE_URL; ?>" class="btn btn-primary">Go Home</a>
                    </div>

                <?php elseif ($page === 'about'): ?>
                        <h1 class="mb-4">About <?php echo SITE_NAME; ?></h1>
                        <div class="bg-white p-4 rounded shadow-sm">
                            <p class="lead">Welcome to <?php echo SITE_NAME; ?>, your premier resource for construction material calculations and engineering data.</p>
                            <p>Our mission is to simplify the complex world of construction estimation. Whether you are a professional contractor, a civil engineer, or a DIY enthusiast, accurate material planning is the foundation of a successful project.</p>
                            <h3>What We Do</h3>
                            <p>We provide precise density data and instant volume-to-weight conversion calculators for over 50 different construction materials. From asphalt to zinc, our database helps you:</p>
                            <ul>
                                <li>Estimate project costs accurately.</li>
                                <li>Plan logistics and transportation requirements.</li>
                                <li>Ensure structural safety by understanding dead loads.</li>
                                <li>Avoid waste by ordering the exact amount of material needed.</li>
                            </ul>
                            <h3>Our Team</h3>
                            <p>We are a team of construction technology enthusiasts dedicated to building the most user-friendly tools on the web. Our data is sourced from standard engineering handbooks and industry-specific technical sheets to ensure reliability.</p>
                        </div>

                <?php elseif ($page === 'contact'): ?>
                        <h1 class="mb-4">Contact Us</h1>
                        <div class="bg-white p-4 rounded shadow-sm">
                            <p class="lead">Have a question? Found a bug? Want to advertise with us?</p>
                            <p>We would love to hear from you. Please reach out to us via email, and we will get back to you as soon as possible.</p>
                        
                            <div class="alert alert-primary mt-4">
                                <h5><i class="bi bi-envelope"></i> Email Support</h5>
                                <p class="mb-0">You can email us directly at: <strong>contact@example.com</strong></p>
                            </div>
                        
                            <h3 class="mt-5">Business Hours</h3>
                            <p>Our support team monitors emails Monday through Friday, 9:00 AM to 5:00 PM EST.</p>
                        
                            <h3 class="mt-5">Advertising Inquiries</h3>
                            <p>For banner placement and sponsored content opportunities, please use the subject line "Advertising Inquiry" to ensure your message reaches our marketing team promptly.</p>
                        </div>

                <?php elseif ($page === 'privacy'): ?>
                        <h1 class="mb-4">Privacy Policy</h1>
                        <div class="bg-white p-4 rounded shadow-sm small text-secondary">
                            <p><strong>Effective Date:</strong> January 1, 2024</p>
                            <p>Your privacy is important to us. It is <?php echo SITE_NAME; ?>'s policy to respect your privacy regarding any information we may collect from you across our website.</p>
                        
                            <h5>1. Information We Collect</h5>
                            <p>We only ask for personal information when we truly need it to provide a service to you. We collect it by fair and lawful means, with your knowledge and consent.</p>
                        
                            <h5>2. Log Data</h5>
                            <p>When you visit our website, our servers may automatically log the standard data provided by your web browser. This data is considered "non-identifying information", as it does not personally identify you on its own.</p>
                        
                            <h5>3. Cookies</h5>
                            <p>We use "cookies" to collect information about you and your activity across our site. A cookie is a small piece of data that our website stores on your computer, and accesses each time you visit, so we can understand how you use our site.</p>
                        
                            <h5>4. Third-Party Services</h5>
                            <p>We may employ third-party companies and individuals on our websites—for example, analytics providers and content partners. These third parties have access to your personal information only to perform specific tasks on our behalf and are obligated not to disclose or use it for any other purpose.</p>
                        </div>

                <?php elseif ($page === 'terms'): ?>
                        <h1 class="mb-4">Terms of Service</h1>
                        <div class="bg-white p-4 rounded shadow-sm small text-secondary">
                            <h5>1. Terms</h5>
                            <p>By accessing the website at <?php echo BASE_URL; ?>, you are agreeing to be bound by these terms of service, all applicable laws and regulations, and agree that you are responsible for compliance with any applicable local laws.</p>
                        
                            <h5>2. Use License</h5>
                            <p>Permission is granted to temporarily download one copy of the materials (information or software) on <?php echo SITE_NAME; ?>'s website for personal, non-commercial transitory viewing only.</p>
                        
                            <h5>3. Disclaimer</h5>
                            <p>The materials on <?php echo SITE_NAME; ?>'s website are provided on an 'as is' basis. <?php echo SITE_NAME; ?> makes no warranties, expressed or implied, and hereby disclaims and negates all other warranties including, without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights.</p>
                        
                            <h5>4. Limitations</h5>
                            <p>In no event shall <?php echo SITE_NAME; ?> or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use the materials on <?php echo SITE_NAME; ?>'s website.</p>
                        </div>

                <?php elseif ($page === 'sitemap'): ?>
                        <h1 class="mb-4">HTML Sitemap</h1>
                        <div class="bg-white p-4 rounded shadow-sm">
                            <p class="lead">Use this sitemap to easily navigate our construction calculators and resources.</p>
                        
                            <div class="row">
                                <div class="col-md-6">
                                    <h3 class="border-bottom pb-2 mb-3">Pages</h3>
                                    <ul class="list-unstyled">
                                        <li><a href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
                                        <li><a href="<?php echo BASE_URL; ?>/blog">Blog</a></li>
                                        <li><a href="<?php echo BASE_URL; ?>/about">About Us</a></li>
                                        <li><a href="<?php echo BASE_URL; ?>/contact">Contact Us</a></li>
                                        <li><a href="<?php echo BASE_URL; ?>/privacy">Privacy Policy</a></li>
                                        <li><a href="<?php echo BASE_URL; ?>/terms">Terms of Service</a></li>
                                    </ul>
                                
                                    <h3 class="border-bottom pb-2 mb-3 mt-4">Articles</h3>
                                    <ul class="list-unstyled">
                                        <?php foreach ($blog_posts as $post): ?>
                                                <li><a href="<?php echo BASE_URL; ?>/blog/<?php echo $post['slug']; ?>"><?php echo $post['title']; ?></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            
                                <div class="col-md-6">
                                    <h3 class="border-bottom pb-2 mb-3">Calculators</h3>
                                    <ul class="list-unstyled" style="max-height: 800px; overflow-y: auto;">
                                        <?php sort($materials);
                                        foreach ($materials as $m): ?>
                                                <li><a href="<?php echo BASE_URL; ?>/calculator/<?php echo $m['slug']; ?>">Calculate <?php echo $m['name']; ?></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>

                <?php endif; ?>

            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="p-4 bg-light rounded">
                    <h4>About Us</h4>
                    <p class="small text-muted mb-0"><?php echo SITE_DESCRIPTION; ?></p>
                </div>

                <!-- Ad Slot 2 -->
                <div class="ad-container">
                    <span class="ad-label">Advertisement</span>
                    <div class="ad-slot sidebar-ad mt-4">Sidebar Ad</div>
                </div>
            </div>

        </div>
    </div>

    <!-- Cookie Consent Banner -->
    <div id="cookie-consent" class="fixed-bottom p-4 bg-dark text-white text-center" style="display: none;">
        <div class="container">
            <p class="mb-2">We use cookies to personalize content and ads, to provide social media features and to
                analyze our traffic. By clicking "Accept", you agree to our use of cookies.</p>
            <button class="btn btn-primary btn-sm me-2" onclick="acceptCookies()">Accept</button>
            <a href="<?php echo BASE_URL; ?>/privacy" class="btn btn-outline-light btn-sm">Privacy Policy</a>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-2">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
            <p class="small text-white-50 mb-3" style="font-size: 0.8em;">
                <strong>Disclaimer:</strong> The calculations provided by this tool are for estimation purposes only.
                Material densities can vary significantly based on moisture content, source, and compaction.
                Always verify measurements with a professional surveyor or supplier before ordering materials.
                We accept no liability for errors or financial loss resulting from the use of this tool.
            </p>
            <small>
                <a href="<?php echo BASE_URL; ?>/privacy" class="text-white-50 text-decoration-none mx-2">Privacy</a>
                <a href="<?php echo BASE_URL; ?>/terms" class="text-white-50 text-decoration-none mx-2">Terms</a>
                <a href="<?php echo BASE_URL; ?>/sitemap" class="text-white-50 text-decoration-none mx-2">Sitemap</a>
            </small>
        </div>
    </footer>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Cookie Consent Logic
        function checkCookies() {
            if (!localStorage.getItem('cookieConsent')) {
                document.getElementById('cookie-consent').style.display = 'block';
            }
        }

        function acceptCookies() {
            localStorage.setItem('cookieConsent', 'true');
            document.getElementById('cookie-consent').style.display = 'none';
        }

        document.addEventListener("DOMContentLoaded", checkCookies);

        function calculate() {
            // Reset Validation
            const alertBox = document.getElementById('validationAlert');
            alertBox.classList.add('d-none');

            const inputs = ['length', 'width', 'depth'];
            let isValid = true;

            // Check for empty or invalid inputs
            inputs.forEach(id => {
                const el = document.getElementById(id);
                if (!el.value || parseFloat(el.value) <= 0) {
                    isValid = false;
                    el.classList.add('is-invalid');
                } else {
                    el.classList.remove('is-invalid');
                }
            });

            if (!isValid) {
                alertBox.classList.remove('d-none');
                return;
            }

            const length = parseFloat(document.getElementById('length').value);
            const width = parseFloat(document.getElementById('width').value);
            const depth = parseFloat(document.getElementById('depth').value);
            const density = parseFloat(document.getElementById('density').value);
            const unit = document.getElementById('unit').value;

            let volumeM3 = 0;
            let l_m = length;
            let w_m = width;
            let d_m = depth;

            if (unit === 'feet') { l_m *= 0.3048; w_m *= 0.3048; d_m *= 0.3048; }
            else if (unit === 'yards') { l_m *= 0.9144; w_m *= 0.9144; d_m *= 0.9144; }
            else if (unit === 'inches') { l_m *= 0.0254; w_m *= 0.0254; d_m *= 0.0254; }

            volumeM3 = l_m * w_m * d_m;
            const weightKg = volumeM3 * density;
            const weightLbs = weightKg * 2.20462;

            document.getElementById('res-vol').innerText = volumeM3.toFixed(3);
            document.getElementById('res-weight').innerText = weightKg.toFixed(1);
            document.getElementById('res-lbs').innerText = weightLbs.toFixed(1);

            document.getElementById('results').classList.remove('d-none');
        }
    </script>
</body>

</html>