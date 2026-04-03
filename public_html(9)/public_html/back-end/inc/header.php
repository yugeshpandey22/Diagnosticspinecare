<?php
// ✅ 1. Start output buffering immediately
if (!ob_get_level()) {
    ob_start();
}

// ✅ 2. Safe session start with consistent path
if (session_status() === PHP_SESSION_NONE) {
    // Force session cookie path to root to ensure scope across subfolders
    session_set_cookie_params(['path' => '/']);
    session_start();
}

// ✅ 3. Load config using absolute path
// header.php is in /back-end/inc/, config.php is in /back-end/
require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . "config.php";

// ✅ 4. Ensure DB connection exists
if (!isset($conn) || !$conn) {
    die("Database connection failed. Check /back-end/config.php");
}

// ✅ 5. Session Revival from Cookie (Remember Me)
if (!isset($_SESSION['admin_id']) && isset($_COOKIE['admin_id'])) {
    $_SESSION['admin_id'] = $_COOKIE['admin_id'];
    $_SESSION['admin_username'] = $_COOKIE['admin_username'] ?? 'Admin';
    $_SESSION['admin_email'] = $_COOKIE['admin_email'] ?? '';
}

// ✅ 6. Production Authentication Check
if (!isset($_SESSION['admin_id'])) {
    // Avoid redirect loop if already on login page (though login doesn't include header)
    $currentPage = basename($_SERVER['PHP_SELF']);
    if ($currentPage !== 'login.php') {
        if (!headers_sent()) {
            header("Location: login.php");
            exit;
        } else {
            echo "<script>window.location.href='login.php';</script>";
            exit;
        }
    }
}

// ✅ Site logo/favicon (optional)
$logos = [
    "favicon" => "default-favicon.png"
];

$logoResult = $conn->query("SELECT logo_type, image FROM site_logo WHERE status = 1");
if ($logoResult && $logoResult->num_rows > 0) {
    while ($row = $logoResult->fetch_assoc()) {
        if (!empty($row['logo_type']) && !empty($row['image'])) {
            $logos[$row['logo_type']] = $row['image'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="./uploads/logo/<?= htmlspecialchars($logos['favicon'] ?? 'default-favicon.png'); ?>" type="image/x-icon">
    <link rel="shortcut icon" href="./uploads/logo/<?= htmlspecialchars($logos['favicon'] ?? 'default-favicon.png'); ?>" type="image/x-icon">

    <title>diagnosticspinecare - Dashboard</title>

    <link rel="stylesheet" href="assets/css/linearicon.css">
    <link rel="stylesheet" type="text/css" href="assets/css/vendors/font-awesome.css">
    <link rel="stylesheet" type="text/css" href="assets/css/vendors/themify.css">
    <link rel="stylesheet" type="text/css" href="assets/css/ratio.css">
    <link rel="stylesheet" type="text/css" href="assets/css/remixicon.css">
    <link rel="stylesheet" type="text/css" href="assets/css/vendors/feather-icon.css">
    <link rel="stylesheet" type="text/css" href="assets/css/vendors/scrollbar.css">
    <link rel="stylesheet" type="text/css" href="assets/css/vendors/animate.css">
    <link rel="stylesheet" type="text/css" href="assets/css/vendors/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="assets/css/vector-map.css">
    <link rel="stylesheet" href="assets/css/vendors/slick.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
</head>

<body>
    <!-- tap on top start -->
    <div class="tap-top">
        <span class="lnr lnr-chevron-up"></span>
    </div>

    <!-- page-wrapper Start-->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">

        <!-- Page Header Start-->
        <div class="page-header">
            <div class="header-wrapper m-0">

                <div class="header-logo-wrapper p-0">
                    <div class="logo-wrapper">
                        <a href="index.php">
                            <img class="img-fluid main-logo" src="assets/images/logo/1.png" alt="logo">
                            <img class="img-fluid white-logo" src="assets/images/logo/1-white.png" alt="logo">
                        </a>
                    </div>

                    <div class="toggle-sidebar">
                        <i class="status_toggle middle sidebar-toggle" data-feather="align-center"></i>
                        <a href="index.php">
                            <img src="assets/images/logo/1.png" class="img-fluid" alt="">
                        </a>
                    </div>
                </div>

                <form class="form-inline search-full" action="javascript:void(0)" method="get">
                    <div class="form-group w-100">
                        <div class="Typeahead Typeahead--twitterUsers">
                            <div class="u-posRelative">
                                <input class="demo-input Typeahead-input form-control-plaintext w-100"
                                    type="text" placeholder="Search .." name="q" autofocus>
                                <i class="close-search" data-feather="x"></i>
                                <div class="spinner-border Typeahead-spinner" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </div>
                            <div class="Typeahead-menu"></div>
                        </div>
                    </div>
                </form>

                <div class="nav-right col-6 pull-right right-header p-0">
                    <ul class="nav-menus">
                        <li>
                            <span class="header-search">
                                <i class="ri-search-line"></i>
                            </span>
                        </li>

                        <li>
                            <div class="mode">
                                <i class="ri-moon-line"></i>
                            </div>
                        </li>

                        <li class="profile-nav onhover-dropdown pe-0 me-0">
                            <div class="media profile-media">
                                <img class="user-profile rounded-circle" src="assets/images/users/4.jpg" alt="">
                                <div class="user-name-hide media-body">
                                    <span>Saxena Namkeen</span>
                                    <p class="mb-0 font-roboto">Admin <i class="middle ri-arrow-down-s-line"></i></p>
                                </div>
                            </div>

                            <ul class="profile-dropdown onhover-show-div">
                                <li><a href="all-users.php"><i data-feather="users"></i><span>Users</span></a></li>
                                <li><a href="order-list.php"><i data-feather="archive"></i><span>Orders</span></a></li>
                                <li><a href="address.php"><i data-feather="settings"></i><span>Settings</span></a></li>
                                <li><a href="logout.php"><i data-feather="log-out"></i><span>Log out</span></a></li>
                            </ul>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
        <!-- Page Header Ends -->