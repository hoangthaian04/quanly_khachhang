<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

unset($_SESSION['admin_id']);
redirect_to('login.php');
