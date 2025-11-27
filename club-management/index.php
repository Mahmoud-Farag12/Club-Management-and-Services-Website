<?php
include_once 'shared/head.php';   //This file will contain every head like CDN
include_once 'shared/header.php'; //This file will contain Header
include_once 'vendor/env.php';

?>
<div class="main-slider-section">
  <div class="main-slider">
    <div id="main-slider" class="carousel slide" data-ride="carousel" data-interval="4000">
      <div class="carousel-inner" role="listbox">

        <!-- Slide 1 -->
        <div class="item active">
          <div class="main-slider-caption">
            <div class="container">
              <div class="row" style="display: flex; align-items: flex-start; justify-content: flex-start; min-height: 400px;">
                <div class="col-md-6" style="padding-top: 80px;">
                  <h2 style="
                      font-size: 42px;
                      font-weight: 700;
                      color: #fff;
                      margin-bottom: 20px;
                      text-transform: uppercase;
                      letter-spacing: 2px;
                      line-height: 1.2;
                      text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
                  ">
                    Club Management Made Simple
                  </h2>
                  <p style="
                      font-size: 20px;
                      color: #f1f1f1;
                      margin-bottom: 30px;
                      line-height: 1.6;
                      max-width: 480px;
                      text-shadow: 1px 1px 6px rgba(0,0,0,0.5);
                  ">
                    Smart digital solutions to streamline operations, boost accessibility, and elevate every member's experience.
                  </p>
                  <a href="<?= base_url('about.php')?>" class="button" style="margin-right: 12px;">About Us</a>
                  <?php if (!is_logged_in()): ?>
                    <a href="<?= base_url('login.php')?>" class="button" style="margin-right: 12px;">Login</a>
                    
                  <?php endif; ?>
                </div>
                <div class="col-md-6" style="text-align: center;">
                  <img src="<?= base_url('images/soccer/soccer4.png') ?>"
                       alt="Club"
                       style="max-width: 100%; height: auto; animation: float 3s ease-in-out infinite;">
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="item">
          <div class="main-slider-caption">
            <div class="container">
              <div class="row" style="display: flex; align-items: flex-start; justify-content: flex-start; min-height: 400px;">
                <div class="col-md-6" style="padding-top: 80px;">
                  <h2 style="
                      font-size: 42px;
                      font-weight: 700;
                      color: #fff;
                      margin-bottom: 20px;
                      text-transform: uppercase;
                      letter-spacing: 2px;
                      line-height: 1.2;
                      text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
                  ">
                    Elevate Member Engagement
                  </h2>
                  <p style="
                      font-size: 20px;
                      color: #f1f1f1;
                      margin-bottom: 30px;
                      line-height: 1.6;
                      max-width: 480px;
                      text-shadow: 1px 1px 6px rgba(0,0,0,0.5);
                  ">
                    Intelligent tools to connect members, personalize experiences, and grow your community.
                  </p>
                  <a href="<?= base_url('store.php') ?>" class="button" style="margin-right: 12px;">Our Store</a>
                  <?php if (!is_logged_in()): ?>
                    
                    <a href="<?= base_url('register.php') ?>" class="button">Sign up</a>
                  <?php endif; ?>
                </div>
                <div class="col-md-6" style="text-align: center;">
                  <img src="<?= base_url('images/soccer/store1.png') ?>"
                       alt="Engage"
                       style="max-width: 100%; height: auto; animation: float 3s ease-in-out infinite;">
                </div>
              </div>
            </div>
          </div>
        </div>
            <!-- Slide 3 -->
            <div class="item">
          <div class="main-slider-caption">
            <div class="container">
              <div class="row" style="display: flex; align-items: flex-start; justify-content: flex-start; min-height: 400px;">
                <div class="col-md-6" style="padding-top: 80px;">
                  <h2 style="
                      font-size: 42px;
                      font-weight: 700;
                      color: #fff;
                      margin-bottom: 20px;
                      text-transform: uppercase;
                      letter-spacing: 2px;
                      line-height: 1.2;
                      text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
                  ">
                    Insights & Analytics
                  </h2>
                  <p style="
                      font-size: 20px;
                      color: #f1f1f1;
                      margin-bottom: 30px;
                      line-height: 1.6;
                      max-width: 480px;
                      text-shadow: 1px 1px 6px rgba(0,0,0,0.5);
                  ">
                    Data-driven dashboards to monitor performance, plan resources, and make smarter decisions.
                  </p>
                  <a href="<?= base_url('about.php') ?>" class="button" style="margin-right: 12px;">About Us</a>
                  <a href="<?= base_url('contact.php') ?>" class="button">Contact Us</a>
                </div>
                <div class="col-md-6" style="text-align: center;">
                  <img src="<?= base_url('images/soccer/soccer5.png') ?>"
                       alt="Analytics"
                       style="max-width: 100%; height: auto; animation: float 3s ease-in-out infinite;">
                </div>
              </div>
            </div>
          </div>
        </div>


      </div>

      <!-- Controls -->
      <a class="nav-arrow left-arrow" href="#main-slider" role="button" data-slide="prev">
        <i class="fa fa-angle-left" aria-hidden="true"></i>
        <span class="sr-only">Previous</span>
      </a>
      <a class="nav-arrow right-arrow" href="#main-slider" role="button" data-slide="next">
        <i class="fa fa-angle-right" aria-hidden="true"></i>
        <span class="sr-only">Next</span>
      </a>
    </div>
  </div>
</div>

<style>
/* Floating image */
@keyframes float {
  0%   { transform: translateY(0); }
  50%  { transform: translateY(-10px); }
  100% { transform: translateY(0); }
}

/* Button shape & animations with #fc0 */
.button {
  cursor: pointer;
  position: relative;
  display: inline-block;
  padding: 10px 24px;
  font-size: 18px;
  color: #fc0;
  border: 2px solid #fc0;
  border-radius: 34px;
  background-color: transparent;
  font-weight: 600;
  overflow: hidden;
  transition: all 0.3s cubic-bezier(0.23, 1, 0.320, 1);
}

.button::before {
  content: '';
  position: absolute;
  inset: 0;
  margin: auto;
  width: 50px;
  height: 50px;
  border-radius: inherit;
  transform: scale(0);
  z-index: -1;
  background-color: #fc0;
  transition: all 0.6s cubic-bezier(0.23, 1, 0.320, 1);
}

.button:hover::before {
  transform: scale(3);
}

.button:hover {
  color: #212121;
  transform: scale(1.1);
  box-shadow: 0 0 20px rgba(255, 204, 0, 0.4);
}

.button:active {
  transform: scale(1);
}

/* Sponsor styles */
.main-sponsor-slider .sponsor-icons {
  width: 180px;
  height: 100px;
  object-fit: contain;
  transition: transform 0.3s ease;
  padding: 10px;
  background-color: transparent;
  border-radius: 8px;
  border: none !important;
  box-shadow: none !important;
  animation: sponsorFloat 4s ease-in-out infinite;
  margin: 0 auto;
}

/* Carousel transition effects */
.carousel-inner .item {
  opacity: 0;
  transition: opacity 1.5s ease-in-out;
}

.carousel-inner .active {
  opacity: 1;
}

/* Hide carousel controls on mobile */
@media (max-width: 767px) {
  .main-sponsor-slider .nav-arrow {
    display: none;
  }
}

/* Create different floating animations for variety */
.main-sponsor-slider .sponsor-icons:nth-child(odd) {
  animation-duration: 4s;
}

.main-sponsor-slider .sponsor-icons:nth-child(even) {
  animation-duration: 5s;
  animation-delay: 0.5s;
}

.main-sponsor-slider .gold-sponsor {
  width: 200px;
  height: 110px;
  animation-duration: 4.5s;
}

.main-sponsor-slider .silver-sponsor,
.main-sponsor-slider .bronze-sponsor {
  animation-duration: 5s;
  animation-delay: 0.3s;
}

/* Define floating animation for sponsors */
@keyframes sponsorFloat {
  0% { 
    transform: translateY(0) rotate(0deg); 
  }
  25% {
    transform: translateY(-5px) rotate(-1deg);
  }
  50% { 
    transform: translateY(-10px) rotate(1deg); 
  }
  75% {
    transform: translateY(-5px) rotate(-1deg);
  }
  100% { 
    transform: translateY(0) rotate(0deg); 
  }
}

.sponsor-name {
  margin-top: 8px;
  font-size: 14px;
  font-weight: 600;
  color: #333;
  transition: color 0.3s ease;
}

.main-sponsor-slider a:hover .sponsor-icons {
  animation-play-state: paused;
}

.main-sponsor-slider a:hover .sponsor-name {
  color: #fc0;
}

.main-sponsor-slider-background {
  background-color: transparent;
  padding: 30px 0;
  border: none;
}

.sponsor-item {
  padding: 15px;
  transition: all 0.3s ease;
  height: 160px; /* Fixed height for all sponsor items */
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.sponsor-image-container {
  width: 200px;
  height: 110px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 10px;
}

.sponsor-item a {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  height: 100%;
  width: 100%;
}

/* Color Scheme Refinements */
:root {
    --primary-color: #374f8b;     /* Darker blue */
    --primary-light: #5c6bc0;     /* Lighter blue */
    --secondary-color: #fbc02d;   /* Gold yellow */
    --secondary-light: #fff176;   /* Light yellow */
    --accent-color: #f44336;      /* Red accent */
    --text-dark: #263238;         /* Dark text */
    --text-medium: #546e7a;       /* Medium text */
    --text-light: #78909c;        /* Light text */
    --bg-light: #f5f7fa;          /* Light background */
    --bg-white: #ffffff;          /* White background */
    --shadow-light: rgba(0,0,0,0.1);  /* Light shadow */
    --shadow-medium: rgba(0,0,0,0.15); /* Medium shadow */
}

/* Product Cards Styles */
.product-card {
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    z-index: 1;
}

.product-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(55, 79, 139, 0.1) 0%, rgba(92, 107, 192, 0.15) 100%);
    opacity: 0;
    transition: all 0.4s ease;
    z-index: -1;
    border-radius: 8px;
}

.product-card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 15px 25px rgba(55, 79, 139, 0.15);
}

.product-card:hover::before {
    opacity: 1;
}

.product-image {
    position: relative;
    overflow: hidden;
    height: 250px;
}

.product-image::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.2) 100%);
    opacity: 0;
    transition: all 0.4s ease;
}

.product-card:hover .product-image::after {
    opacity: 1;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.1) rotate(1deg);
}

.product-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    padding: 5px 10px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    border-radius: 4px;
    z-index: 2;
}

.product-badge.new {
    background-color: #03a9f4;
    color: white;
}

.product-badge.hot {
    background-color: #f44336;
    color: white;
}

.product-badge.official {
    background-color: #4caf50;
    color: white;
    top: 45px;
}

.product-info {
    padding: 20px;
    position: relative;
    transition: all 0.3s ease;
}

.product-card:hover .product-info {
    transform: translateY(-5px);
}

.product-info::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 2px;
    background: linear-gradient(to right, var(--primary-light), var(--primary-color));
    transition: all 0.4s ease;
    transform: translateX(-50%);
}

.product-card:hover .product-info::after {
    width: 80%;
}

.product-name {
    font-size: 16px;
    color: #333;
    margin: 0 0 10px;
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    transition: all 0.3s ease;
}

.product-card:hover .product-name {
    color: var(--primary-color);
    transform: translateY(-2px);
}

.product-price {
    font-size: 18px;
    color: var(--primary-color);
    font-weight: 600;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.product-card:hover .product-price {
    transform: scale(1.1);
}

.product-actions {
    display: flex;
    gap: 10px;
    transition: all 0.3s ease;
    opacity: 0.9;
    transform: translateY(5px);
}

.product-card:hover .product-actions {
    opacity: 1;
    transform: translateY(0);
}

.product-actions .btn {
    flex: 1;
    padding: 10px;
    text-align: center;
    font-size: 12px;
    font-weight: 600;
    border-radius: 4px;
    transition: all 0.3s ease;
    display: block;
    text-decoration: none;
    position: relative;
    overflow: hidden;
    z-index: 1;
}

.product-actions .btn::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255,255,255,0.3);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: all 0.5s ease;
    z-index: -1;
}

.product-actions .btn:hover::after {
    width: 200%;
    height: 200%;
}

.add-to-cart-btn {
    background: var(--secondary-color);
    color: var(--text-dark);
    border: none;
    overflow: hidden;
}

.add-to-cart-btn:hover {
    background: #f5b100;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(251, 192, 45, 0.4);
}

.details-btn {
    background: #f5f5f5;
    color: #333;
    border: none;
    overflow: hidden;
}

.details-btn:hover {
    background: #eee;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

/* Quick View Overlay */
.quick-view {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.3s ease;
    z-index: 2;
}

.product-card:hover .quick-view {
    opacity: 1;
}

.quick-view-btn {
    padding: 10px 20px;
    background: white;
    color: #333;
    border: none;
    border-radius: 30px;
    font-weight: 600;
    transform: translateY(20px);
    opacity: 0;
    transition: all 0.3s ease 0.1s;
    cursor: pointer;
}

.product-card:hover .quick-view-btn {
    transform: translateY(0);
    opacity: 1;
}

.quick-view-btn:hover {
    background: var(--secondary-color);
    transform: scale(1.05);
}

/* Tab Filters */
.tab-filters {
    display: flex;
    list-style: none;
    padding: 0;
    margin-bottom: 30px;
    border-bottom: 2px solid #eee;
}

.tab-filters li {
    margin-right: 20px;
}

.tab-filters li a {
    display: block;
    padding: 10px 5px;
    color: #777;
    text-transform: uppercase;
    font-weight: 600;
    position: relative;
    transition: all 0.3s ease;
    text-decoration: none;
}

.tab-filters li.active a,
.tab-filters li a:hover {
    color: var(--secondary-color);
}

.tab-filters li.active a::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 100%;
    height: 2px;
    background-color: var(--secondary-color);
}

@media (max-width: 991px) {
    .product-image {
        height: 200px;
    }
    
    .product-actions {
        flex-direction: column;
    }
}

@media (max-width: 767px) {
    .product-card {
        margin-bottom: 20px;
    }
    
    .product-image {
        height: 180px;
    }
}

/* Floating Cart Button with Hover Animation */
.floating-cart-btn {
    position: fixed;
    bottom: 100px;
    right: 30px;
    background-color: var(--secondary-color);
    color: var(--text-dark);
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    z-index: 999;
    overflow: hidden;
    display: none; /* Hide the floating cart button */
}

.floating-cart-btn::before {
    content: "View Cart";
    position: absolute;
    opacity: 0;
    width: 0;
    font-size: 0;
    transition: all 0.3s ease;
    white-space: nowrap;
    font-weight: bold;
}

.floating-cart-btn i {
    font-size: 24px;
    transition: all 0.3s ease;
}

.floating-cart-btn:hover {
    background-color: #f5b100;
    width: 130px;
    border-radius: 30px;
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
}

.floating-cart-btn:hover i {
    transform: translateX(-30px);
}

.floating-cart-btn:hover::before {
    opacity: 1;
    width: auto;
    font-size: 14px;
    transform: translateX(20px);
}

.floating-cart-btn .cart-count {
    position: absolute;
    top: 0;
    right: 0;
    background-color: var(--primary-color);
    color: white;
    border-radius: 50%;
    padding: 2px 6px;
    font-size: 12px;
    min-width: 20px;
    height: 20px;
    line-height: 16px;
    text-align: center;
    font-weight: bold;
    transform: translate(25%, -25%);
    transition: all 0.3s ease;
    z-index: 1000;
}

.floating-cart-btn:hover .cart-count {
    transform: translate(40px, -25%);
}

/* Cart Items Animation */
.cart-item {
    display: flex;
    align-items: center;
    padding: 15px;
    border-bottom: 1px solid #eee;
    background-color: #fff;
    transition: all 0.3s ease;
    transform-origin: center;
    animation: fadeIn 0.3s ease-out;
    border-radius: 6px;
    margin-bottom: 10px;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.cart-item:hover {
    background-color: #f9f9f9;
    transform: translateX(5px);
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.cart-item-image {
    width: 80px;
    height: 80px;
    object-fit: cover;
    margin-right: 15px;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.cart-item:hover .cart-item-image {
    transform: scale(1.05);
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
}

.cart-item-details {
    flex-grow: 1;
}

.cart-item-title {
    font-weight: 600;
    margin-bottom: 5px;
    color: #333;
    transition: color 0.2s ease;
}

.cart-item:hover .cart-item-title {
    color: var(--primary-color);
}

.cart-item-price {
    color: #666;
    font-size: 14px;
    transition: all 0.2s ease;
}

.cart-item:hover .cart-item-price {
    color: #333;
}

.cart-item-quantity {
    display: flex;
    align-items: center;
    margin-top: 10px;
}

.cart-item-quantity button {
    width: 30px;
    height: 30px;
    background: #f5f5f5;
    border: none;
    border-radius: 4px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}

.cart-item-quantity button::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(55, 79, 139, 0.1);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: all 0.3s ease;
}

.cart-item-quantity button:hover {
    background: #eee;
    color: var(--primary-color);
}

.cart-item-quantity button:hover::before {
    width: 120%;
    height: 120%;
}

.cart-item-quantity input {
    width: 40px;
    height: 30px;
    text-align: center;
    margin: 0 5px;
    border: 1px solid #ddd;
    border-radius: 4px;
    transition: all 0.2s ease;
}

.cart-item-quantity input:focus {
    border-color: var(--secondary-color);
    box-shadow: 0 0 0 2px rgba(251, 192, 45, 0.2);
    outline: none;
}

.cart-item-remove {
    color: var(--accent-color);
    background: none;
    border: none;
    cursor: pointer;
    padding: 5px 10px;
    font-size: 14px;
    transition: all 0.3s ease;
    margin-left: 10px;
    position: relative;
    overflow: hidden;
    border-radius: 4px;
}

.cart-item-remove::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(244, 67, 54, 0.1);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: all 0.3s ease;
    z-index: -1;
}

.cart-item-remove:hover {
    color: #d32f2f;
    transform: scale(1.1);
}

.cart-item-remove:hover::before {
    width: 200%;
    height: 200%;
}

.cart-modal-footer .btn {
    padding: 12px 24px;
    font-size: 14px;
    border-radius: 4px;
    transition: all 0.3s ease;
    font-weight: 600;
    position: relative;
    overflow: hidden;
}

.cart-modal-footer .btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: all 0.4s ease;
    z-index: 1;
}

.cart-modal-footer .btn:hover::before {
    width: 300%;
    height: 300%;
}

#continueShoppingBtn {
    background-color: #f5f5f5;
    color: #333;
    z-index: 0;
}

#continueShoppingBtn:hover {
    background-color: #eee;
}

#checkoutBtn {
    background-color: var(--secondary-color);
    color: var(--text-dark);
    text-decoration: none;
    position: relative;
    z-index: 0;
}

#checkoutBtn:hover {
    background-color: #f5b100;
}

.empty-cart-message {
    text-align: center;
    padding: 30px;
    color: #666;
    font-size: 16px;
    transition: all 0.3s ease;
    cursor: default;
}

.empty-cart-message:hover {
    color: #333;
    transform: scale(1.05);
}

@media (max-width: 768px) {
    .floating-cart-btn {
        bottom: 80px;
        right: 20px;
        width: 50px;
        height: 50px;
    }

    .cart-modal-content {
        width: 95%;
        height: 80vh;
        margin: 5% auto;
    }

    .cart-modal-footer {
        flex-direction: column;
        gap: 10px;
    }

    .cart-modal-footer .btn {
        width: 100%;
        text-align: center;
    }
}

.cart-modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    animation: fadeInBackground 0.3s ease-out;
}

@keyframes fadeInBackground {
    from {
        background-color: rgba(0,0,0,0);
    }
    to {
        background-color: rgba(0,0,0,0.5);
    }
}

.cart-modal-content {
    background-color: #ffffff;
    margin: 10% auto;
    padding: 20px;
    border: none;
    width: 600px;
    height: 700px;
    max-width: 90%;
    max-height: 90vh;
    border-radius: 8px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    animation: slideIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    transform-origin: center;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: scale(0.9) translateY(20px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.cart-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eee;
    padding-bottom: 15px;
    margin-bottom: 15px;
    flex-shrink: 0;
    position: relative;
    overflow: hidden;
}

.cart-modal-header::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(to right, var(--secondary-color), var(--primary-color));
    transition: width 0.5s ease;
}

.cart-modal-header:hover::after {
    width: 100%;
}

.cart-modal-header h5 {
    font-size: 20px;
    margin: 0;
    color: #333;
    font-weight: 600;
    transition: all 0.3s ease;
}

.cart-modal-header:hover h5 {
    transform: translateY(-2px);
    color: var(--primary-color);
}

.cart-close {
    color: #aaa;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cart-close:hover {
    color: #333;
    background-color: #f5f5f5;
    transform: rotate(90deg);
}

.cart-modal-body {
    flex: 1;
    overflow-y: auto;
    padding: 15px 0;
    max-height: calc(100% - 130px);
    scrollbar-width: thin;
    scrollbar-color: var(--primary-light) var(--bg-light);
}

.cart-modal-body::-webkit-scrollbar {
    width: 6px;
}

.cart-modal-body::-webkit-scrollbar-track {
    background: var(--bg-light);
    border-radius: 10px;
}

.cart-modal-body::-webkit-scrollbar-thumb {
    background-color: var(--primary-light);
    border-radius: 10px;
    transition: all 0.3s ease;
}

.cart-modal-body::-webkit-scrollbar-thumb:hover {
    background-color: var(--primary-color);
}

.cart-total {
    text-align: right;
    font-size: 18px;
    margin: 15px 0;
    padding-top: 15px;
    border-top: 1px solid #eee;
    color: #333;
    font-weight: 600;
    position: relative;
    transition: all 0.3s ease;
}

.cart-total::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(to left, var(--secondary-color), var(--primary-color));
    transition: width 0.5s ease;
}

.cart-total:hover::before {
    width: 100%;
}

.cart-total:hover {
    transform: translateY(-2px);
    color: var(--primary-color);
}

.cart-modal-footer {
    display: flex;
    justify-content: space-between;
    padding-top: 15px;
    border-top: 1px solid #eee;
    flex-shrink: 0;
}
</style>




<!-- Controls
<a class="nav-arrow left-arrow" href="#main-slider" role="button" data-slide="prev">
    <i class="fa fa-angle-left" aria-hidden="true"></i>
    <span class="sr-only"></span>
</a>
<a class="nav-arrow right-arrow" href="#main-slider" role="button" data-slide="next">
    <i class="fa fa-angle-right" aria-hidden="true"></i>
    <span class="sr-only"></span>
</a> -->



</div>
</div>
</div>
</div>
</div>
</div>




<!--SUCCESS STORY BEGIN-->
<section class="success-story sport">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h4>success story <br>began here</h4>
                <p>Pabst irony tattooed, synth sriracha selvage pok pok. Wayfarers kinfolk sartorial, helvetica you
                    probably haven't heard of them tumeric venmo deep mixtape semiotics brunch. </p>
                <div class="row">
                    <div class="col-md-6">
                        <div class="icon"><img src="images/common/success-icon.png" alt="succes-icon"></div>
                        <div class="title">Legendary</div>
                        <p>Next level paleo taxidermy, bespoke messenger bag leggings occupy food truck. </p>
                    </div>
                    <div class="col-md-6">
                        <div class="icon"><img src="images/common/success-icon1.png" alt="succes-icon"></div>
                        <div class="title">Legendary</div>
                        <p>Wayfarers kinfolk sartorial, helvetica you probably haven't heard of them tumeric venmo
                            deep v mixtape semiotics brunch. </p>
                    </div>
                    <div class="col-md-12"><a href="trophies.html" class="booking">trophies</a></div>
                </div>
            </div>
            <div class="col-md-5 position-relative">
                <blockquote class="coach-quote">
                    <p>Austin mustache man bun vice helvetica.</p>
                    <p class="name">Brandon Campbell / head coach</p>
                </blockquote>
                <img class="img-responsive" src="images/soccer/coach.png" alt="coach-image">
            </div>
        </div>
    </div>
</section>
<!--SUCCESS STORY END-->

<!--SUCCESS STORY BEGIN-->
<section class="success-story-cybersport">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h4>success story <br>began here</h4>
                <p>Pabst irony tattooed, synth sriracha selvage pok pok. Wayfarers kinfolk sartorial, helvetica you
                    probably haven't heard of them tumeric venmo deep mixtape semiotics brunch. </p>
                <div class="row">
                    <div class="col-md-6">
                        <div class="icon"><img src="images/common/success-icon.png" alt="succes-icon"></div>
                        <div class="title">Legendary</div>
                        <p>Next level paleo taxidermy, bespoke messenger bag leggings occupy food truck. </p>
                    </div>
                    <div class="col-md-6">
                        <div class="icon"><img src="images/common/success-icon1.png" alt="succes-icon"></div>
                        <div class="title">Legendary</div>
                        <p>Wayfarers kinfolk sartorial, helvetica you probably haven't heard of them tumeric venmo
                            deep v mixtape semiotics brunch. </p>
                    </div>
                    <div class="col-md-12"><a href="trophies.html" class="booking">trophies</a></div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="wrap position-relative">
                    <div class="cybersport-slogan">
                        <div class="title">Welcome to</div>
                        <div class="big-title">Pubstomps</div>
                        <p>Hella pop-up flexitarian, semiotics migas humblebrag schlitz literally tofu deep v
                            thundercats skateboard viral cornhole.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!--SUCCESS STORY END-->






<!--MAIN TEAM STORE BEGIN-->

<section class="main-team-store">

    <!--MAIN TEAM STORE CONTAINER BEGIN-->
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h4>Team Store</h4>
            </div>
            <div class="col-md-10 col-xs-9">
                <ul class="tab-filters">
                    <li class="active"><a data-toggle="tab" href="#new">New</a></li>
                    <li><a data-toggle="tab" href="#hotdeals">hot deals</a></li>
                    <li><a data-toggle="tab" href="#officialapparel">Official apparel</a></li>
                </ul>
            </div>
            <div class="col-md-2 col-xs-3 text-right">

                <a id="show-all-link" href="<?= base_url('store.php') ?>">Show all</a>

            </div>
        </div>
    </div>
    <!--MAIN TEAM STORE CONTAINER END-->

    <!--MAIN TEAM STORE LIST BEGIN-->
    <div class="main-store-list">
        <div class="container">
            <div class="tab-content">
                <div id="new" class="tab-pane fade in active">
                    <div class="row">
                        <?php
                        // Get the latest 4 products from the merchandise table
                        $new_products_query = "SELECT * FROM merchandise WHERE stock_status = 'in_stock' ORDER BY created_at DESC LIMIT 4";
                        $new_products_result = mysqli_query($connect, $new_products_query);
                        
                        if (mysqli_num_rows($new_products_result) > 0) {
                            while ($product = mysqli_fetch_assoc($new_products_result)) {
                                ?>
                                <div class="col-md-3 col-sm-6">
                                    <div class="product-card" 
                                         data-color="<?= htmlspecialchars($product['color'] ?? ''); ?>"
                                         data-size="<?= htmlspecialchars($product['size'] ?? ''); ?>"
                                         data-price="<?= $product['price']; ?>">
                                        <div class="product-image">
                                            <a href="product.php?id=<?= $product['id'] ?>">
                                                <?php if ($product['image']): ?>
                                                    <img src="admin/app/store/merchandise/uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                                <?php else: ?>
                                                    <img src="images/common/store-item-img.jpg" alt="product-image">
                                                <?php endif; ?>
                                                <?php if ($product['created_at'] >= date('Y-m-d H:i:s', strtotime('-7 days'))): ?>
                                                    <span class="product-badge new">NEW</span>
                                                <?php endif; ?>
                                            </a>
                                            <div class="quick-view">
                                                <button class="quick-view-btn" data-id="<?= $product['id'] ?>">
                                                    <i class="fa fa-eye"></i> Quick View
                                                </button>
                                            </div>
                                        </div>
                                        <div class="product-info">
                                            <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
                                            <div class="product-price">EGP <?= number_format($product['price'], 2) ?></div>
                                            <div class="product-actions">
                                                <a href="<?= base_url('store.php') ?>" class="btn add-to-cart-btn">
                                                    VIEW STORE
                                                </a>
                                                <a href="product.php?id=<?= $product['id'] ?>" class="btn details-btn">DETAILS</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            echo '<div class="col-md-12"><p>No new products available</p></div>';
                        }
                        ?>
                    </div>
                </div>
                <div id="hotdeals" class="tab-pane fade">
                    <div class="row">
                        <?php
                        // For hot deals, select products with prices below average
                        $hot_deals_query = "SELECT * FROM merchandise 
                                          WHERE stock_status = 'in_stock' 
                                          AND price < (SELECT AVG(price) FROM merchandise) 
                                          ORDER BY price ASC LIMIT 4";
                        $hot_deals_result = mysqli_query($connect, $hot_deals_query);
                        
                        if (mysqli_num_rows($hot_deals_result) > 0) {
                            while ($product = mysqli_fetch_assoc($hot_deals_result)) {
                                ?>
                                <div class="col-md-3 col-sm-6">
                                    <div class="product-card" 
                                         data-color="<?= htmlspecialchars($product['color'] ?? ''); ?>"
                                         data-size="<?= htmlspecialchars($product['size'] ?? ''); ?>"
                                         data-price="<?= $product['price']; ?>">
                                        <div class="product-image">
                                            <a href="product.php?id=<?= $product['id'] ?>">
                                                <?php if ($product['image']): ?>
                                                    <img src="admin/app/store/merchandise/uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                                <?php else: ?>
                                                    <img src="images/common/store-item-img.jpg" alt="product-image">
                                                <?php endif; ?>
                                                <span class="product-badge hot">HOT</span>
                                            </a>
                                            <div class="quick-view">
                                                <button class="quick-view-btn" data-id="<?= $product['id'] ?>">
                                                    <i class="fa fa-eye"></i> Quick View
                                                </button>
                                            </div>
                                        </div>
                                        <div class="product-info">
                                            <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
                                            <div class="product-price">EGP <?= number_format($product['price'], 2) ?></div>
                                            <div class="product-actions">
                                                <a href="<?= base_url('store.php') ?>" class="btn add-to-cart-btn">
                                                    VIEW STORE
                                                </a>
                                                <a href="product.php?id=<?= $product['id'] ?>" class="btn details-btn">DETAILS</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            echo '<div class="col-md-12"><p>No hot deals available</p></div>';
                        }
                        ?>
                    </div>
                </div>
                <div id="officialapparel" class="tab-pane fade">
                    <div class="row">
                        <?php
                        // For official apparel, let's get products from a specific category (assuming category_id 9 is apparel)
                        // If you need to change this, adjust the category_id to match your "apparel" category
                        $apparel_query = "SELECT m.* FROM merchandise m 
                                       LEFT JOIN category_merchandise c ON m.category_id = c.id
                                       WHERE m.stock_status = 'in_stock' 
                                       AND (c.name LIKE '%apparel%' OR c.name LIKE '%clothing%')
                                       ORDER BY m.created_at DESC LIMIT 4";
                        $apparel_result = mysqli_query($connect, $apparel_query);
                        
                        if (mysqli_num_rows($apparel_result) > 0) {
                            while ($product = mysqli_fetch_assoc($apparel_result)) {
                                ?>
                                <div class="col-md-3 col-sm-6">
                                    <div class="product-card" 
                                         data-color="<?= htmlspecialchars($product['color'] ?? ''); ?>"
                                         data-size="<?= htmlspecialchars($product['size'] ?? ''); ?>"
                                         data-price="<?= $product['price']; ?>">
                                        <div class="product-image">
                                            <a href="product.php?id=<?= $product['id'] ?>">
                                                <?php if ($product['image']): ?>
                                                    <img src="admin/app/store/merchandise/uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                                <?php else: ?>
                                                    <img src="images/common/store-item-img.jpg" alt="product-image">
                                                <?php endif; ?>
                                                <?php if ($product['created_at'] >= date('Y-m-d H:i:s', strtotime('-7 days'))): ?>
                                                    <span class="product-badge new">NEW</span>
                                                <?php endif; ?>
                                                <span class="product-badge official">OFFICIAL</span>
                                            </a>
                                            <div class="quick-view">
                                                <button class="quick-view-btn" data-id="<?= $product['id'] ?>">
                                                    <i class="fa fa-eye"></i> Quick View
                                                </button>
                                            </div>
                                        </div>
                                        <div class="product-info">
                                            <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
                                            <div class="product-price">EGP <?= number_format($product['price'], 2) ?></div>
                                            <div class="product-actions">
                                                <a href="<?= base_url('store.php') ?>" class="btn add-to-cart-btn">
                                                    VIEW STORE
                                                </a>
                                                <a href="product.php?id=<?= $product['id'] ?>" class="btn details-btn">DETAILS</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            // If no official apparel found, fall back to any 4 products
                            $fallback_query = "SELECT * FROM merchandise WHERE stock_status = 'in_stock' LIMIT 4";
                            $fallback_result = mysqli_query($connect, $fallback_query);
                            
                            if (mysqli_num_rows($fallback_result) > 0) {
                                while ($product = mysqli_fetch_assoc($fallback_result)) {
                                    ?>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="product-card" 
                                             data-color="<?= htmlspecialchars($product['color'] ?? ''); ?>"
                                             data-size="<?= htmlspecialchars($product['size'] ?? ''); ?>"
                                             data-price="<?= $product['price']; ?>">
                                            <div class="product-image">
                                                <a href="product.php?id=<?= $product['id'] ?>">
                                                    <?php if ($product['image']): ?>
                                                        <img src="admin/app/store/merchandise/uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                                    <?php else: ?>
                                                        <img src="images/common/store-item-img.jpg" alt="product-image">
                                                    <?php endif; ?>
                                                    <?php if ($product['created_at'] >= date('Y-m-d H:i:s', strtotime('-7 days'))): ?>
                                                        <span class="product-badge new">NEW</span>
                                                    <?php endif; ?>
                                                </a>
                                                <div class="quick-view">
                                                    <button class="quick-view-btn" data-id="<?= $product['id'] ?>">
                                                        <i class="fa fa-eye"></i> Quick View
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="product-info">
                                                <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
                                                <div class="product-price">EGP <?= number_format($product['price'], 2) ?></div>
                                                <div class="product-actions">
                                                    <a href="<?= base_url('store.php') ?>" class="btn add-to-cart-btn">
                                                        VIEW STORE
                                                    </a>
                                                    <a href="product.php?id=<?= $product['id'] ?>" class="btn details-btn">DETAILS</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                            } else {
                                echo '<div class="col-md-12"><p>No official apparel available</p></div>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--MAIN TEAM STORE LIST END-->

    <!--MAIN SPONSOR SLIDER BEGIN-->
    <div class="main-sponsor-slider-background">
        <!-- Add Sponsored by text -->
        <div class="sponsored-text" style="text-align: center; margin: 20px 0 30px; font-size: 24px; font-weight: bold; color: #333;">
            <h2>Sponsored by</h2>
        </div>
        <div id="main-sponsor-slider" class="carousel slide main-sponsor-slider" data-ride="carousel" data-interval="4000">
            <div class="carousel-inner" role="listbox" style="min-height: 220px;">
                <?php
                // Fetch all active sponsorships from the database
                $sponsorQuery = "SELECT * FROM sponsorships WHERE status = 'active' ORDER BY type";
                $sponsorResult = mysqli_query($connect, $sponsorQuery);
                
                if ($sponsorResult && mysqli_num_rows($sponsorResult) > 0) {
                    $sponsors = [];
                    while ($row = mysqli_fetch_assoc($sponsorResult)) {
                        $sponsors[] = $row;
                    }
                    
                    // Split sponsors into groups of 3 for carousel items
                    $sponsorGroups = array_chunk($sponsors, 3);
                    
                    foreach ($sponsorGroups as $index => $group) {
                        $activeClass = ($index === 0) ? 'active' : '';
                        echo '<div class="item ' . $activeClass . '">
                            <div class="container">
                                <div class="row">';
                        
                        foreach ($group as $sponsor) {
                            $sponsorTypeClass = '';
                            if ($sponsor['type'] === 'gold') {
                                $sponsorTypeClass = ' gold-sponsor';
                            } elseif ($sponsor['type'] === 'silver') {
                                $sponsorTypeClass = ' silver-sponsor';
                            } elseif ($sponsor['type'] === 'bronze') {
                                $sponsorTypeClass = ' bronze-sponsor';
                            }
                            
                            echo '<div class="col-xs-4 text-center sponsor-item">
                                <a href="' . base_url('sponsor.php') . '" title="' . htmlspecialchars($sponsor['name']) . '">
                                    <div class="sponsor-image-container">
                                        <img class="sponsor-icons' . $sponsorTypeClass . '" 
                                             src="admin/app/sponsorship/uploads/' . htmlspecialchars($sponsor['logo']) . '" 
                                             alt="' . htmlspecialchars($sponsor['name']) . '">
                                    </div>
                                    <div class="sponsor-name">' . htmlspecialchars($sponsor['name']) . '</div>
                                </a>
                            </div>';
                        }
                        
                        // Fill remaining slots if less than 3 sponsors in group
                        $remainingSlots = 3 - count($group);
                        for ($i = 0; $i < $remainingSlots; $i++) {
                            echo '<div class="col-xs-4 text-center"></div>';
                        }
                        
                        echo '</div>
                            </div>
                        </div>';
                    }
                } else {
                    // Default content if no sponsors found
                    echo '<div class="item active">
                        <div class="container">
                            <div class="row">
                                <div class="col-xs-12 text-center">
                                    <p>No sponsors available at the moment</p>
                                </div>
                            </div>
                        </div>
                    </div>';
                }
                ?>
                <!-- Controls -->
                <a class="nav-arrow left-arrow" href="#main-sponsor-slider" role="button" data-slide="prev">
                    <i class="fa fa-angle-left" aria-hidden="true"></i>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="nav-arrow right-arrow" href="#main-sponsor-slider" role="button" data-slide="next">
                    <i class="fa fa-angle-right" aria-hidden="true"></i>
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div>
    </div>
    <!--MAIN SPONSOR SLIDER END-->

</section>

<!--MAIN TEAM STORE END-->

<div class="main-breaking-news">
    <div class="container">
        <div class="row">
            <div class="col-md-2 col-sm-3 col-xs-12 ">
                <div class="break-title">
                    <span>1 october 2024</span>
                </div>
            </div>
            <div class="col-md-10 col-sm-9 col-xs-12">
                <div id="main-breaking-list" class="carousel slide main-breaking-list" data-ride="carousel">
                    <div class="carousel-inner" role="listbox">
                        <div class="item active">
                            <a href="news.html" class=" ">
                                <span class="date">
                                    Mission<span>/</span>
                                </span>
                                <span class="news">Smart digital solutions designed to streamline club operations and elevate the member experience.</span>
                            </a>
                        </div>
                        <div class="item">
                            <a href="news.html" class=" ">
                                <span class="date">
                                    Vision<span>/</span>
                                </span>
                                <span class="news">To be Egypt's premier digital club management solution, redefining convenience, connection, and member experience.</span>
                            </a>
                        </div>

                    </div>
                    <div class="arrow-wrap">
                        <!-- Controls -->
                        <a class="nav-arrow left-arrow" href="#main-breaking-list" role="button" data-slide="prev">
                            <i class="fa fa-caret-left" aria-hidden="true"></i>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="nav-arrow right-arrow" href="#main-breaking-list" role="button" data-slide="next">
                            <i class="fa fa-caret-right" aria-hidden="true"></i>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include_once 'shared/footer.php';
include_once 'shared/script.php';
?>

<!-- Floating Cart Button with Hover Animation -->
<div id="viewCartBtn" class="floating-cart-btn">
    <i class="fa fa-shopping-cart"></i>
    <span class="cart-count" id="cartCount">0</span>
</div>

<!-- Cart Modal -->
<div class="cart-modal" id="cartModal">
    <div class="cart-modal-content">
        <div class="cart-modal-header">
            <h5>Shopping Cart</h5>
            <span class="cart-close">&times;</span>
        </div>
        <div class="cart-modal-body">
            <div id="cartItems"></div>
            <div class="cart-total">
                <strong>Total: LE <span id="cartTotal">0.00</span></strong>
            </div>
        </div>
        <div class="cart-modal-footer">
            <button type="button" class="btn" id="continueShoppingBtn">Continue Shopping</button>
            <a href="checkout.php" class="btn" id="checkoutBtn">Proceed to Checkout</a>
        </div>
    </div>
</div>

<script>
// Ensure sponsor carousel autoplays correctly
$(document).ready(function() {
    // Initialize the carousel with autoplay
    $('#main-sponsor-slider').carousel({
        interval: 4000,
        pause: "hover",
        wrap: true
    });
    
    // Force start the carousel
    $('#main-sponsor-slider').carousel('cycle');
    
    // Initialize the quick view buttons
    $('.quick-view-btn').on('click', function(e) {
        e.preventDefault();
        const productId = $(this).data('id');
        
        // Show loading animation
        $(this).html('<i class="fa fa-spinner fa-spin"></i> Loading...');
        
        // Redirect to product page
        setTimeout(() => {
            window.location.href = 'product.php?id=' + productId;
        }, 500);
    });
    
    // Update cart count
    function updateCartCount() {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const count = cart.reduce((total, item) => total + item.quantity, 0);
        
        // If there's a cart count element on the page, update it
        if ($('#cartCount').length) {
            $('#cartCount').text(count);
        }
    }
    
    // Initialize
    updateCartCount();
});
</script>