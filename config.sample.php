<?php
// BAZAR360 — configuration. install.php creates config.php from this file.
return [
    'db_host' => 'localhost',
    'db_name' => 'your_cpanel_db',
    'db_user' => 'your_cpanel_db_user',
    'db_pass' => 'your_db_password',
    // Site base path. '' if the site is at the domain root, '/bazar360' if in a sub-folder.
    'base'    => '',
    // true = pretty links (/markets) through .htaccess; false = index.php?r=markets
    'pretty_urls' => true,
    'debug'   => false,
    // Max upload size for photos (MB)
    'max_upload_mb' => 8,
];
