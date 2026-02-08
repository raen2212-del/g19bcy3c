<?php
require_once __DIR__ . '/init/init.php';

$user = loggedInUser();

include './includes/header.inc.php';
include './includes/navbar.inc.php';

$available_pages = ['login', 'register', 'logout', 'dashboard', 'profile'];
$logged_in_pages = ['dashboard', 'profile'];
$non_logged_in_pages = ['login', 'register'];

/* default page */
$page = $_GET['page'] ?? 'login';

/* if not logged in but trying to access dashboard */
if (in_array($page, $logged_in_pages) && empty($user)) {
    header('Location: /g19bcsy3c/?page=login');
    exit;
}

/* if already logged in but opening login/register */
if (in_array($page, $non_logged_in_pages) && !empty($user)) {
    header('Location: /g19bcsy3c/?page=dashboard');
    exit;
}

/* load page */
if (in_array($page, $available_pages)) {
    include './pages/' . $page . '.php';
} else {
    header('Location: /g19bcsy3c/?page=login');
    exit;
}

include './includes/footer.inc.php';
