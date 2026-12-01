<!DOCTYPE html>
<html lang="en">

<head>
  <title><?php echo isset($title) ? $title : 'Rumah Belajar Kursus'; ?></title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


  <link href="https://fonts.googleapis.com/css?family=Muli:300,400,700,900" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo base_url(); ?>fonts/icomoon/style.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>css/jquery-ui.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>css/owl.carousel.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>css/owl.theme.default.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>css/owl.theme.default.min.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>css/jquery.fancybox.min.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>css/bootstrap-datepicker.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>fonts/flaticon/font/flaticon.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>css/aos.css">
  <link href="<?php echo base_url(); ?>css/jquery.mb.YTPlayer.min.css" media="all" rel="stylesheet" type="text/css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>css/style.css">

  <style>
    .site-navbar .site-navigation .site-menu {
      padding-left: 15px;
      white-space: nowrap;
    }
    .site-navbar .site-navigation .site-menu > li > a,
    .site-navbar .site-navigation .site-menu .active > a {
      padding: 15px 12px;
      font-size: 15px;
      white-space: nowrap;
    }
    .site-navbar .site-navigation .site-menu .has-children > a {
      padding-right: 20px;
    }
    .site-navbar .site-logo {
      flex-shrink: 0;
    }
    .site-navbar .social-wrap {
      white-space: nowrap;
      flex-shrink: 0;
    }
  </style>

</head>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

  <div class="site-wrap">

    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close mt-3">
          <span class="icon-close2 js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>


    <div class="py-2 bg-light">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-7 d-none d-lg-block">
            <a href="#" class="small mr-3"><span class="icon-question-circle-o mr-2"></span> Have a questions?</a> 
            <a href="#" class="small mr-3"><span class="icon-phone2 mr-2"></span> 10 20 123 456</a> 
            <a href="#" class="small mr-3"><span class="icon-envelope-o mr-2"></span> info@mydomain.com</a> 
          </div>
          <div class="col-lg-5 text-right text-nowrap">
            <?php
              if(($this->session->userdata('email')) != null) {   ?>
                <b>Selamat Datang, <?php echo $this->session->userdata('nama') ? $this->session->userdata('nama') : $this->session->userdata('email'); ?></b>
                <a href="<?php echo base_url('Login/logout'); ?>" class="btn btn-info btn-sm ml-2">Logout</a>
              <?php }else{ ?>
                <a href="<?php echo base_url('login'); ?>" class="small mr-3"><span class="icon-unlock-alt mr-1"></span>Login</a>
                <a href="<?php echo base_url('login/registrasi'); ?>" class="small btn btn-primary px-4 py-2 rounded-0"><span class="icon-users mr-1"></span>Register</a>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>

    <header class="site-navbar py-4 js-sticky-header site-navbar-target" role="banner">
      <div class="container">
        <div class="d-flex align-items-center flex-nowrap">
          <div class="site-logo">
            <a href="<?php echo base_url(); ?>" class="d-block">
              <img src="<?php echo base_url(); ?>images/logo.jpg" alt="Image" class="img-fluid">
            </a>
          </div>
          <div class="mr-auto">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mr-auto d-none d-lg-block">
                <li class="active">
                  <a href="<?php echo base_url(); ?>" class="nav-link text-left">Home</a>
                </li>
                <li class="has-children">
                  <a href="#" class="nav-link text-left">About Us</a>
                  <ul class="dropdown">
                    <li><a href="#">Our Teachers</a></li>
                    <li><a href="#">Our School</a></li>
                  </ul>
                </li>
                <li>
                  <a href="<?php echo base_url('pendaftaran'); ?>" class="nav-link text-left">Pendaftaran Kursus</a>
                </li>
                <li>
                  <a href="<?php echo base_url('program_kursus'); ?>" class="nav-link text-left">Data Program Kursus</a>
                </li>
                <li>
                  <a href="<?php echo base_url('history_pembayaran'); ?>" class="nav-link text-left">History Pembayaran</a>
                </li>
              </ul>
            </nav>
          </div>
          <div class="ml-auto">
            <div class="social-wrap">
              <a href="#"><span class="icon-facebook"></span></a>
              <a href="#"><span class="icon-twitter"></span></a>
              <a href="#"><span class="icon-linkedin"></span></a>

              <a href="#" class="d-inline-block d-lg-none site-menu-toggle js-menu-toggle text-black"><span
                class="icon-menu h3"></span></a>
            </div>
          </div>
        </div>
      </div>
    </header>
