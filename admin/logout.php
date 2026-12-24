<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

admin_logout();
redirect('admin/login.php');
