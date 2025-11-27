<?php
include_once 'C:\xampp\htdocs\club-management\admin\vendor/functions.php';
include_once 'C:\xampp\htdocs\club-management\admin\shared/head.php';
?>

<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link " href="<?php admin_url() ?>">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>
    </li><!-- End Dashboard Nav -->

    <!-- <li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-menu-button-wide"></i><span>Users</span>
      </a>

    </li>End Components Nav -->
    <li class="nav-item">
      <a class="nav-link collapsed" href="<?= admin_url('profile.php') ?>">
        <i class="bi bi-person-fill-gear"></i>

        <span>Profile</span>
      </a>
    </li><!-- End Profile Page Nav -->


    <li class="nav-heading">Pages</li>



    <li class="nav-item">
      <a class="nav-link collapsed" href="<?= admin_url('register.php') ?>">
        <i class="bi bi-person-plus"></i>
        <span>Add Admin</span>
      </a>
    </li><!-- End Add Admin Nav -->

    <li class="nav-item">
      <a class="nav-link collapsed" href="<?= admin_url('app/users/index.php') ?>">
        <i class="bi bi-people"></i>
        <span>Users</span>
      </a>
    </li><!-- End users Page Nav -->

    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#membersMenu" aria-expanded="false" aria-controls="membersMenu">
        <i class="bi bi-person"></i>
        <span>Member</span>
        <i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="membersMenu" class="nav-content collapse" data-bs-parent="#sidebar-nav">
        <li>
          <a href="<?= admin_url('app/members/index.php') ?>">
            <i class="bi bi-circle"></i><span>Data</span>
          </a>
        </li>
        <li>
          <a href="<?= admin_url('app/users/create.php') ?>">
            <i class="bi bi-circle"></i><span>Create</span>
          </a>
        </li>
        <li>
          <a href="<?= admin_url('app/members/request.php') ?>">
            <i class="bi bi-circle"></i><span>Request</span>
          </a>
        </li>

      </ul>
    </li>

    <!-- End members Page Nav -->

    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#storeMenu" aria-expanded="false" aria-controls="storeMenu">
        <i class="bi bi-bag"></i>
        <span>Store</span>
        <i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="storeMenu" class="nav-content collapse" data-bs-parent="#sidebar-nav">
        <li>
          <a href="<?= admin_url('app/store/categories/index.php') ?>">
            <i class="bi bi-circle"></i><span>Categories</span>
          </a>
        </li>
        <li>
          <a href="<?= admin_url('app/store/merchandise/index.php') ?>">
            <i class="bi bi-circle"></i><span>Merchandise</span>
          </a>
        </li>
        <li>
          <a href="<?= admin_url('app/store/orders/index.php') ?>">
            <i class="bi bi-circle"></i><span>Orders</span>
          </a>
        </li>
        <li>
          <a href="<?= admin_url('app/store/payments/index.php') ?>">
            <i class="bi bi-circle"></i><span>Payments</span>
          </a>
        </li>
        <li>
          <a href="<?= admin_url('app/store/reviews/index.php') ?>">
            <i class="bi bi-circle"></i><span>Reviews</span>
          </a>
        </li>
      </ul>
    </li>

    <!-- End store Page Nav -->
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#restaurantMenu" aria-expanded="false" aria-controls="restaurantMenu">
        <i class="bi bi-shop"></i>
        <span>Restaurant</span>
        <i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="restaurantMenu" class="nav-content collapse" data-bs-parent="#sidebar-nav">
        <li>
          <a href="<?= admin_url('app/restaurant/restaurants/index.php') ?>">
            <i class="bi bi-circle"></i><span>Create Restaurant</span>
          </a>
        </li>
        <li>
          <a href="<?= admin_url('app/restaurant/menu/index.php') ?>">
            <i class="bi bi-circle"></i><span>Menu</span>
          </a>
        </li>
        <li>
          <a href="<?= admin_url('app/restaurant/food_order/index.php') ?>">
            <i class="bi bi-circle"></i><span>Orders</span>
          </a>
        </li>

      </ul>
    </li>
    <!-- End restaurant Page Nav -->

    <li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#sports-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-trophy"></i><span>Sports</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="sports-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
        <li>
          <a href="<?= admin_url('app/booking/activities/index.php') ?>">
            <i class="bi bi-circle"></i><span>Activities</span>
          </a>
        </li>
        <li>
          <a href="<?= admin_url('app/booking/playgrounds/index.php') ?>">
            <i class="bi bi-circle"></i><span>Playgrounds</span>
          </a>
        </li>
        <li>
          <a href="<?= admin_url('app/booking/activity_time_slots/index.php') ?>">
            <i class="bi bi-circle"></i><span>Schedule</span>
          </a>
        </li>
        <li>
          <a href="<?= admin_url('app/booking/bookings/index.php') ?>">
            <i class="bi bi-circle"></i><span>Bookings</span>
          </a>
        </li>
      </ul>
    </li><!-- End Sports Nav -->

    <li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#news-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-newspaper"></i><span>News</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="news-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
        <li>
          <a href="<?= admin_url('app/news/index.php') ?>">
            <i class="bi bi-circle"></i><span>All News</span>
          </a>
        </li>
        <li>
          <a href="<?= admin_url('app/news/create.php') ?>">
            <i class="bi bi-circle"></i><span>Add News</span>
          </a>
        </li>
      </ul>
    </li><!-- End News Nav -->
    <li class="nav-item">
      <a class="nav-link collapsed" href="<?= admin_url('app/about/index.php') ?>">
        <i class="bi bi-info-circle"></i>
        <span>About</span>
      </a>
    </li><!-- End About Page Nav -->

    <li class="nav-item">
      <a class="nav-link collapsed" href="<?= admin_url('contact.php') ?>">
        <i class="bi bi-envelope"></i>
        <span>Contact</span>
      </a>
    </li><!-- End Contact Page Nav -->
    <li class="nav-item">
      <a class="nav-link collapsed" href="<?= admin_url('app/sponsorship/index.php') ?>">
        <i class="bi bi-patch-check"></i><span>Sponsorship</span>
      </a>
    </li><!-- End Sponsorship Nav -->


  </ul>

</aside><!-- End Sidebar-->