<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/summernote.css')}}">
  <title>Victory Warriors Fees Management| ADMIN </title>

  <!-- Bootstrap -->
  <link href="{{asset('vendors/bootstrap/dist/css/bootstrap.min.css')}}" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="{{asset('vendors/font-awesome/css/font-awesome.min.css')}}" rel="stylesheet">
  <!-- NProgress -->
  <link href="{{asset('vendors/nprogress/nprogress.css')}}" rel="stylesheet">
  <!-- Animate.css -->
  <link href="{{asset('vendors/animate.css/animate.min.css')}}" rel="stylesheet">
  <link href="{{asset('css/select2.min.css')}}" rel="stylesheet" />

  <!-- Custom Theme Style -->
  <link href="{{asset('vendors/bootstrap-datetimepicker/build/css/bootstrap-datetimepicker.css')}}" rel="stylesheet">
  <link rel="stylesheet" href="{{asset('css/jquery.dataTables.min.css')}}">
  <link rel="stylesheet" href="{{asset('css/buttons.dataTables.min.css')}}">
  <link href="{{asset('build/css/custom.css')}}" rel="stylesheet">
  <script src="{{asset('vendors/jquery/dist/jquery.min.js')}}"></script>
  <!-- Bootstrap -->
  <script src="{{asset('vendors/bootstrap/dist/js/bootstrap.min.js')}}"></script>


  <!-- Datatables -->
  <script src="{{asset('js/jquery.dataTables.min.js')}}"></script>
  <script src="{{asset('js/dataTables.buttons.min.js')}}"></script>
  <script src="{{asset('js/jszip.min.js')}}"></script>
  <script src="{{asset('js/buttons.html5.min.js')}}"></script>
  <script src="{{ asset('js/pdfmake.min.js') }}"></script>
  <script src="{{ asset('js/vfs_fonts.js') }}"></script>
  <script src="{{ asset('js/buttons.print.min.js') }}"></script>
  <!-- NProgress -->
  <script src="{{asset('vendors/nprogress/nprogress.js')}}"></script>

  <script src="{{asset('js/jquery.validate.min.js')}}"></script>

  <!-- pNotify -->

  <link href="{{asset('vendors/pnotify/dist/pnotify.css')}}" rel="stylesheet">
  <link href="{{asset('vendors/pnotify/dist/pnotify.buttons.css')}}" rel="stylesheet">
  <link href="{{asset('vendors/pnotify/dist/pnotify.nonblock.css')}}" rel="stylesheet">

  <style>
    .error {
      color: red;
      font-size: 10px;
    }

    .buttonplay {
      white-space: nowrap;
      display: inline-block;
      border-radius: 4px;
      background-color: #19adc3;
      border-color: #5a738e;
      color: #FFFFFF;
      text-align: center;
      font-size: 12px;
      padding: 7px;
      /* width: 100px; */
      transition: all ease-in 0.1s;
      cursor: pointer;
      margin: 5px;

    }

    .buttonplay span {
      cursor: pointer;
      display: inline-block;
      position: relative;
      transition: 0.5s;
    }

    .buttonplay span:after {
      content: '';
      position: absolute;
      opacity: 0;
      top: 0;
      right: -20px;
      transition: 0.5s;
    }

    .buttonplay:hover span {
      padding-right: 15px;
    }

    .buttonplay:hover span:after {
      opacity: 1;
      right: 0;
    }


    #data-container {
      display: block;
      background: #2a3f54;
      float: right;
      max-height: 250px;
      overflow-y: auto;
      z-index: 9999999;
      position: absolute;
      width: 100%;

    }

    #data-container li {
      list-style: none;
      padding: 5px;
      border-bottom: 1px solid #fff;
      color: #fff;
    }

    #data-container li:hover {
      background: #26b99a;
      cursor: pointer;
    }

    /* ==========================
   GLOBAL RESPONSIVE FIXES
========================== */

    html,
    body {
      overflow-x: hidden;
    }

    img {
      max-width: 100%;
      height: auto;
    }

    .x_panel {
      overflow: hidden;
    }

    .right_col {
      min-height: auto !important;
    }

    .container-fluid,
    .container,
    .row {
      max-width: 100%;
    }

    /* ==========================
   DASHBOARD BANNER
========================== */

    .warrior-banner {
      background: linear-gradient(135deg, #071A35, #0B2242);
      border-radius: 15px;
      padding: 20px;
      display: flex;
      align-items: center;
      gap: 20px;
      flex-wrap: wrap;
      margin-bottom: 20px;
    }

    .warrior-banner img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
    }

    .warrior-banner h2 {
      margin: 0;
      color: #E0B45C;
      font-weight: 700;
    }

    .warrior-banner h4 {
      color: #fff;
    }

    /* ==========================
   QUICK ACTION BUTTONS
========================== */

    .quick-btn {
      width: 100%;
      margin-bottom: 15px;
      white-space: normal;
      min-height: 50px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .quick-btn i {
      margin-right: 8px;
    }

    /* ==========================
   DASHBOARD CARDS
========================== */

    .dashboard-card {
      position: relative;
      border-radius: 12px;
      padding: 20px;
      color: #fff;
      margin-bottom: 20px;
      overflow: hidden;
      min-height: 130px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, .15);
      transition: all .3s ease;
    }

    .dashboard-card:hover {
      transform: translateY(-3px);
    }

    .card-value {
      font-size: 32px;
      font-weight: bold;
      line-height: 1.2;
    }

    .card-title {
      font-size: 15px;
    }

    .card-icon {
      position: absolute;
      right: 15px;
      bottom: 10px;
      font-size: 60px;
      opacity: .12;
    }

    /* ==========================
   CHARTS
========================== */

    .chart-container {
      position: relative;
      width: 100%;
      height: 350px;
    }

    canvas {
      max-width: 100% !important;
    }

    /* ==========================
   TABLE RESPONSIVE
========================== */

    .table-responsive {
      overflow-x: auto;
      width: 100%;
    }

    table {
      width: 100% !important;
    }

    .dataTables_wrapper {
      overflow-x: auto;
    }

    /* ==========================
   FORM RESPONSIVE
========================== */

    .form-control {
      width: 100%;
    }

    select.form-control {
      width: 100%;
    }

    .btn {
      margin-bottom: 5px;
    }

    /* ==========================
   MOBILE FIXES
========================== */

    @media (max-width: 991px) {

      .left_col {
        position: fixed !important;
        z-index: 9999;
      }

      .right_col {
        padding: 10px !important;
      }

      .dashboard-card {
        min-height: auto;
      }

      .card-value {
        font-size: 26px;
      }

      .card-icon {
        font-size: 45px;
      }
    }

    @media (max-width: 768px) {

      .warrior-banner {
        justify-content: center;
        text-align: center;
        padding: 15px;
      }

      .warrior-banner img {
        width: 65px;
        height: 65px;
      }

      .warrior-banner h2 {
        font-size: 22px;
      }

      .warrior-banner h4 {
        font-size: 15px;
      }

      .card-value {
        font-size: 22px;
      }

      .card-title {
        font-size: 13px;
      }

      .card-icon {
        font-size: 40px;
      }

      .chart-container {
        height: 250px;
      }

      .x_title h2,
      .x_title h3 {
        font-size: 18px;
      }

      .alert-info {
        font-size: 13px;
        line-height: 1.8;
      }

      .btn {
        width: 100%;
      }

      .col-md-3,
      .col-md-4,
      .col-md-6,
      .col-sm-6,
      .col-xs-12 {
        margin-bottom: 15px;
      }
    }

    @media (max-width: 480px) {

      .right_col {
        padding: 5px !important;
      }

      .dashboard-card {
        padding: 15px;
      }

      .card-value {
        font-size: 20px;
      }

      .card-icon {
        font-size: 35px;
      }

      .warrior-banner h2 {
        font-size: 18px;
      }

      .warrior-banner h4 {
        font-size: 13px;
      }

      .chart-container {
        height: 220px;
      }
    }

    /* ==========================
   FIX GENTELELLA SIDEBAR
========================== */

    @media (max-width: 991px) {

      .nav-md .container.body .right_col {
        width: 100%;
        margin-left: 0;
      }

      .nav-md .container.body .left_col {
        width: 230px;
      }

      .menu_fixed {
        height: 100%;
        overflow-y: auto;
      }
    }
  </style>
</head>

<body class="nav-md">
  <div class="container body">
    <div class="main_container">
      @include('admin.include.sidebar')
      <!-- sidebar-end -->


      <!-- page-content-start -->
      @yield('content')
      <!-- page-content-end -->


      <!-- footer -->
      @include('admin.include.footer')
      <!-- /.content-wrapper -->