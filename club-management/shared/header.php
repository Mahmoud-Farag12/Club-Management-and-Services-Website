<?php
include_once 'vendor/functions.php'; // adjust the path if needed
is_guest();
// Get current page name
$current_page = basename($_SERVER['PHP_SELF']);

// Function to check if current page matches
function isCurrentPage($page) {
    global $current_page;
    return $current_page === $page ? 'active' : '';
}

if (isset($_GET['action']) && $_GET['action'] == 'signout') {
    session_unset();
    session_destroy();
    redirect('login.php');
}
?>

<body>
    <div class="preloader-wrapper" id="preloader">
        <div class="motion-line dark-big"></div>
        <div class="motion-line yellow-big"></div>
        <div class="motion-line dark-small"></div>
        <div class="motion-line yellow-normal"></div>
        <div class="motion-line yellow-small1"></div>
        <div class="motion-line yellow-small2"></div>
    </div>

    <div class="top-bar">
        <div class="container">
            <div class="row">
                <div class="col-md-7 hidden-sm hidden-xs">
                    <div class="top-contacts">
                        <ul class="socials">
                            <li><a href="#"><i class="fa fa-facebook-square" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-google" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-pinterest" aria-hidden="true"></i></a></li>
                            <li><a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                        </ul>
                        <ul class="contacts">
                            <li class="phone"><i class="fa fa-phone-square" aria-hidden="true"></i>+61 3 8376 6284</li>
                            <li class="skype"><a href="callto:team.skype"><i class="fa fa-skype"
                                        aria-hidden="true"></i>team.skype</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="top-language">
                        <ul class="list">
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown"><img
                                        src="<?= base_url("images/common/en-flag.png") ?>" alt="selected language">EN</a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a href="#"><img src="<?= base_url("images/common/fr-flag.png") ?>" alt="language">FR</a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="<?= base_url("images/common/en-flag.png") ?>" alt="language">EN</a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="<?= base_url("images/common/ru-flag.png") ?>" alt="language">RU</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <div class="top-search">
                        <form>
                            <input type="text" name="text">
                            <button><i class="fa fa-search" aria-hidden="true"></i></button>
                        </form>
                    </div>

                    <div class="clear"></div>
                </div>
            </div>
        </div>
    </div>

    <!--MAIN MENU WRAP BEGIN-->
    <div class="main-menu-wrap sticky-menu">
        <div class="container">
            <a href="<?= base_url("index.php") ?>" class="custom-logo-link">
                <img src="<?= base_url("images/soccer/lg8.png") ?>" alt="logo" class="custom-logo">
            </a>
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#team-menu"
                aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <nav class="navbar">
                <div class="collapse navbar-collapse" id="team-menu">
                    <ul class="main-menu nav">
                        <li class="<?= isCurrentPage('index.php') ?>">
                            <a href="<?= base_url("index.php") ?>"><span>Home</span></a>
                        </li>
                        <li class="<?= isCurrentPage('news.php') ?>">
                            <a href="<?= base_url("news.php") ?>"><span>News</span></a>
                        </li>
                        <li class="<?= isCurrentPage('store.php') ?>">
                            <a href="<?= base_url("store.php") ?>"><span>Store</span></a>
                        </li>
                        <?php if (is_logged_in()): ?>
                        <li class="<?= isCurrentPage('activities.php') ?>">
                            <a href="<?= base_url("activities.php") ?>"><span>Activities</span></a>
                        </li>
                        <?php endif; ?>
                        <?php if (is_member()): ?>
                            <li class="<?= isCurrentPage('food-court.php') ?>">
                                <a href="<?= base_url("food-court.php") ?>"><span>Food-court</span></a>
                            </li>
                        <?php endif; ?>
                        
                        <?php if (!is_logged_in()): ?>
                            <li class="<?= isCurrentPage('login.php') ?>">
                                <a href="<?= base_url("login.php") ?>"><span>Login</span></a>
                            </li>
                            <li class="<?= isCurrentPage('register.php') ?>">
                                <a href="<?= base_url("register.php") ?>"><span>Register</span></a>
                            </li>
                        <?php endif; ?>

                        <li class="<?= in_array($current_page, ['profile.php', 'apply.php', 'book.php', 'food_order_track.php', 'sponsor.php', 'contact.php', 'about.php', 'checkout.php']) ? 'active' : '' ?>">
                            <a href="#other"><span>Other</span></a>
                            <ul>
                                <?php if (is_logged_in()): ?>
                                <li class="<?= isCurrentPage('profile.php') ?>">
                                    <a href="<?= base_url("profile.php") ?>"><span>Profile</span></a>
                                </li>
                                <?php endif; ?>
                                <?php if (is_guest()): ?>
                                    <li><a href="<?= base_url("apply.php") ?>"><span>apply for membership</span></a></li>
                                <?php endif; ?>
                                <?php if (is_logged_in()): ?>
                                <li class="<?= isCurrentPage('book.php') ?>">
                                    <a href="<?= base_url("manage-bookings.php") ?>"><span>Track activity</span></a>
                                </li>
                                <?php endif; ?>
                                <?php if (is_member()): ?>
                                <li class="<?= isCurrentPage('food_order_track.php') ?>">
                                    <a href="<?= base_url("food_order_track.php") ?>"><span>Food order Track</span></a>
                                </li>
                                <?php endif; ?>
                                <li class="<?= isCurrentPage('sponsor.php') ?>">
                                    <a href="<?= base_url("sponsor.php") ?>"><span>Sponsor</span></a>
                                </li>
                                <li class="<?= isCurrentPage('contact.php') ?>">
                                    <a href="<?= base_url("contact.php") ?>"><span>Contact</span></a>
                                </li>
                                <li class="<?= isCurrentPage('about.php') ?>">
                                    <a href="<?= base_url("about.php") ?>"><span>About us</span></a>
                                </li>
                                <li class="<?= isCurrentPage('checkout.php') ?>">
                                    <a href="<?= base_url("checkout.php") ?>"><span>Checkout</span></a>
                                </li>
                                <li><a href="?action=signout"><span>Sign Out</span></a></li>
                            </ul>
                        </li>

                        <!-- <li class="cart full">
                            <a href="<?= base_url("cart.php") ?>">
                                <span><i class="fa fa-shopping-cart" aria-hidden="true"></i></span>
                            </a>
                        </li> -->
                        <?php if (is_logged_in()): ?>
                        <li class="user-initials" style="margin-left: 50px;">
                            <span style="color: #888; display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 50%; border: 1.5px solid #888; transition: all 0.3s ease; font-size: 12px; font-weight: 500; cursor: pointer;" onmouseover="this.style.color='#fff'; this.style.borderColor='#fff'" onmouseout="this.style.color='#888'; this.style.borderColor='#888'" onclick="window.location.href = 'profile.php';">
                                <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) . substr($_SESSION['user_name'], 1, 1) ?>
                            </span>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </nav>
        </div>
    </div>
    <!--MAIN MENU WRAP END-->