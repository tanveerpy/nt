DEPLOYMENT INSTRUCTIONS
=======================

1. Upload all files in this directory to your web server's "public_html" or "www" folder.
   - Files to upload: index.php, config.php, router.php, .htaccess, sitemap.php, about.php, contact.php, privacy.php, terms.php
   - Folder to upload: data/ (containing materials.json)

2. Ensure your server is running PHP 8.0 or higher.
3. Ensure the Apache mod_rewrite module is enabled (required for .htaccess to work).

That's it! Your site should be live.

Verification:
- Visit yourdomain.com -> Should show the homepage with list of materials.
- Click a material -> Should go to yourdomain.com/calculator/material-slug
- Visit yourdomain.com/sitemap.xml -> Should show the XML sitemap.
