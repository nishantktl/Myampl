<!doctype html>
<html class="no-js" lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">

  <!-- Site Title -->
  <title>MY AMPL</title>

  <!-- Place favicon.ico in the root directory -->
  <link rel="shortcut icon" type="image/x-icon" href="assets_old/logo/amp_logo.png">

  <!-- CSS here -->
  <link rel="stylesheet" href="<?php echo base_url('assets_old/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets_old/css/font-awesome-pro.min.css') ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets_old/css/animate.min.css') ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets_old/css/bexon-icons.css') ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets_old/css/nice-select.css') ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets_old/css/swiper.min.css') ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets_old/css/venobox.min.css') ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets_old/css/odometer-theme-default.css') ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets_old/css/meanmenu.css') ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets_old/css/main.css') ?>">
  <style>
      body{
          scroll-behavior: smooth;
      }
  </style>
</head>

<body>
  <div class="body-overlay"></div>

  <!-- Preloader Start -->
  <div class="tj-preloader is-loading">
    <div class="tj-preloader-inner">
      <div class="tj-preloader-ball-wrap">
        <div class="tj-preloader-ball-inner-wrap">
          <div class="tj-preloader-ball-inner">
            <div class="tj-preloader-ball"></div>
          </div>
          <div class="tj-preloader-ball-shadow"></div>
        </div>
        <div id="tj-weave-anim" class="tj-preloader-text">Loading...</div>
      </div>
    </div>
    <div class="tj-preloader-overlay"></div>
  </div>
  <!-- Preloader end -->

  <!-- back to top start -->
  <div id="tj-back-to-top"><span id="tj-back-to-top-percentage"></span></div>
  <!-- back to top end -->

  <!-- start: Search Popup -->
  <div class="search-popup-overlay"></div>
  <!-- end: Search Popup -->

  
  <!-- start: Hamburger Menu -->
  <div class="hamburger-area d-lg-none">
    <div class="hamburger_bg"></div>
    <div class="hamburger_wrapper">
      <div class="hamburger_inner">
        <div class="hamburger_top d-flex align-items-center justify-content-between">
          <div class="hamburger_logo">
            <a href="/" class="mobile_logo">
              <img src="assets_old/logo/amp_logo.png" alt="Logo">
            </a>
          </div>
          <div class="hamburger_close">
            <button class="hamburger_close_btn"><i class="fa-thin fa-times"></i></button>
          </div>
        </div>
        <div class="hamburger_menu">
          <div class="mobile_menu"></div>
        </div>
      </div>
      <div class="hamburger-socials">
        <h5 class="hamburger-title">Follow Us</h5>
        <div class="social-links style-3">
          <ul>
            <li><a href="https://www.facebook.com/" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
            </li>
            <li><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
            </li>
            <li><a href="https://x.com/" target="_blank"><i class="fa-brands fa-x-twitter"></i></a></li>
            <li><a href="https://www.linkedin.com/" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <!-- end: Hamburger Menu -->

  <!-- start: Header Area -->
  <header class="header-area header-1 h11-header header-absolute section-gap-x">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="header-wrapper">
            <!-- site logo -->
            <div class="site_logo">
              <a class="logo" href="/"><img src="assets_old/logo/amp_logo.png" alt=""></a>
            </div>

            <!-- navigation -->
            <div class="menu-area d-none d-lg-inline-flex align-items-center">
              <nav id="mobile-menu" class="mainmenu">
                <ul>
                  <li><a href="/">Home</a></li>
                  
                  <li><a href="#">About Us</a></li>
                  <li><a href="<?= base_url('/plan') ?>">Plan</a></li>
                  
                  <li><a href="#">Blog</a></li>
                  
                  <li><a href="#">Contact</a></li>
                </ul>
              </nav>
            </div>

            <!-- header right info -->
            <div class="header-right-item d-none d-lg-inline-flex">
             
              <div class="header-button">
                <a class="tj-primary-btn" href="<?= base_url('/auth_signin') ?>">
                  <span class="btn-text"><span>Sign In</span></span>
                  <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                </a>
              </div>
              <div class="header-button">
                <a class="tj-primary-btn" href="<?= base_url('/auth_signup') ?>">
                  <span class="btn-text"><span>Sign Up</span></span>
                  <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                </a>
              </div>
              
            </div>

            <!-- menu bar -->
            <div class="menu_bar mobile_menu_bar d-lg-none">
              <span></span>
              <span></span>
              <span></span>
            </div>
          </div>
        </div>
      </div>
    </div>

  </header>
  <!-- end: Header Area -->

  <!-- start: Header Area -->
  <header class="header-area header-1 h11-header header-duplicate header-sticky section-gap-x">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="header-wrapper">
            <!-- site logo -->
            <div class="site_logo">
              <a class="logo" href="/"><img src="assets_old/logo/amp_logo.png" alt=""></a>
            </div>

            <!-- navigation -->
            <div class="menu-area d-none d-lg-inline-flex align-items-center">
              <nav class="mainmenu">
                <ul>
                  <li><a href="/">Home</a></li>
                  <li><a href="<?= base_url('#') ?>">About Us</a></li>
                  <li><a href="<?= base_url('/plan') ?>">Plan</a></li>
                  
                  <li><a href="#">Blog</a></li>
                  <li><a href="#">Contact</a></li>
                  <li><a href="#">Sign In</a></li>
                  <li><a href="#">Sign Up</a></li>
                </ul>
              </nav>
            </div>

           
            <!-- menu bar -->
            <div class="menu_bar mobile_menu_bar d-lg-none">
              <span></span>
              <span></span>
              <span></span>
            </div>
          </div>
        </div>
      </div>
    </div>

  </header>
  <!-- end: Header Area -->
