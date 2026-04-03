<div class="sidebar-wrapper">
    <div id="sidebarEffect"></div>
    <div>
        <div class="logo-wrapper logo-wrapper-center">
            <a href="index.php" data-bs-original-title="" title="">
                <?php
                $headerLogo = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT image FROM site_logo 
    WHERE logo_type='admin_logo' AND status=1 
    ORDER BY id DESC LIMIT 1
"));

                $headerLogoImg = (!empty($headerLogo['image']))
                    ? "./uploads/logo/" . $headerLogo['image']
                    : "assets/images/logo/full-white.png"; // fallback
                ?>

                <img class="img-fluid for-white" src="<?= $headerLogoImg ?>" alt="logo"
                    style="margin-top: -20px !important;">
            </a>
            <div class="back-btn">
                <i class="fa fa-angle-left"></i>
            </div>
            <div class="toggle-sidebar">
                <i class="ri-apps-line status_toggle middle sidebar-toggle"></i>
            </div>
        </div>
        <div class="logo-icon-wrapper">
            <a href="index.php">
                <img class="img-fluid main-logo main-white" src="assets/images/logo/logo.png" alt="logo">
                <img class="img-fluid main-logo main-dark" src="assets/images/logo/logo-white.png" alt="logo">
            </a>
        </div>
        <nav class="sidebar-main">
            <div class="left-arrow" id="left-arrow">
                <i data-feather="arrow-left"></i>
            </div>

            <div id="sidebar-menu">
                <ul class="sidebar-links" id="simple-bar">
                    <li class="back-btn"></li>

                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav" href="index.php">
                            <i class="ri-home-line"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="sidebar-list">
                        <a class="linear-icon-link sidebar-link sidebar-title" href="javascript:void(0)">
                            <i class="ri-store-3-line"></i>
                            <span>Service</span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li>
                                <a href="services.php">Service List</a>
                            </li>

                            <li>
                                <a href="add-new-service.php">Add New Service</a>
                            </li>
                        </ul>
                    </li>

                    <li class="sidebar-list">
                        <a class="linear-icon-link sidebar-link sidebar-title" href="javascript:void(0)">
                            <i class="ri-list-check-2"></i>
                            <span>Category</span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li>
                                <a href="category.php">Category List</a>
                            </li>
                            <li>
                                <a href="add-category.php">Add New Category</a>
                            </li>
                        </ul>
                    </li>



                    <li class="sidebar-list">
                        <a class="linear-icon-link sidebar-link sidebar-title" href="javascript:void(0)">
                            <i class="ri-list-settings-line"></i>
                            <span>Manage Home</span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li>
                                <a href="slider.php">Slider</a>
                            </li>

                            <li>
                                <a href="showads.php">Add </a>
                            </li>
                        </ul>
                    </li>

                    <li class="sidebar-list">
                        <a class="linear-icon-link sidebar-link sidebar-title" href="javascript:void(0)">
                            <i class="ri-store-3-line"></i>
                            <span>Blog</span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li>
                                <a href="blogs.php">Blog List</a>
                            </li>

                            <li>
                                <a href="add-new-blog.php">Add New Blogs</a>
                            </li>
                        </ul>
                    </li>

                    <li class="sidebar-list">
                        <a class="linear-icon-link sidebar-link sidebar-title" href="javascript:void(0)">
                            <i class="ri-settings-line"></i>
                            <span>Settings</span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li>
                                <a href="logo.php">logo</a>
                            </li>
                            <li>
                                <a href="address.php">Address</a>
                            </li>
                            <li>
                                <a href="testimonials.php">Testimonial</a>
                            </li>
                        </ul>
                    </li>
                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav" href="media.php">
                            <i class="ri-price-tag-3-line"></i>
                            <span>Media</span>
                        </a>
                    </li>



                </ul>
            </div>

            <div class="right-arrow" id="right-arrow">
                <i data-feather="arrow-right"></i>
            </div>
        </nav>
    </div>
</div>