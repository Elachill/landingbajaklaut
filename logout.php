<?php
declare(strict_types=1);

require __DIR__ . '/src/auth.php';
auth_logout();
auth_redirect('/project%20baru/index.html');

