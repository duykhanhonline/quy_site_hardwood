<!DOCTYPE html>
<html>
  <head>
    <title>Kenny Stairs & Railings INC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="css/core.css">
    <link rel="stylesheet" type="text/css" href="css/base.css">
    <link rel="stylesheet" type="text/css" href="css/custom.css">
    <!--<link rel="icon" type="image/png" href="favicon.png?v=2"> !-->
    <script src="js/assets/jquery.js"></script>
    <style>
    .brand {
      display: inline-block;
      margin-top:5px;
      width: 70px;

    }
    .brand > img{

      width: 100%;
    }


    </style>
    @yield('css_add')
  </head>

  <body>
    <div class="body-overlay"></div>
    <!-- Menu-->
    @include('includes.main-nav',[
        'footer1'=>$footer1,
        'footer2'=>$footer2,
        'footer3'=>$footer3,
        'footer5'=>$footer5,
    ])
    
    <!-- Wrapper-->
    <div id="wrapper" class="container-fluid smooth-transition">
      <!-- Header-->
      <header>
        <div class="container">
          <!-- Branding-->
          <a href="/" class="brand">
            <img alt="" src="images/main-logo-1.png" class="dark-brand">
            <img alt="" src="images/main-logo-1.png" class="light-brand">
          </a>
          <!-- Menu-->
          <div class="menu"></div>
        </div>
      </header>
      <!-- Hero & Tera Slider-->
      <section class="slider" style="display: none">
        <ul class="slides">
          <!-- Slide-->
          <li class="slide">
            <!-- Background-->
            <div class="hero fs">
              <div style="background-image: url(images/office/03.jpg);" class="bg parallax"></div>
              <div class="container text-center offset-top">
                <!-- Content-->
                <div class="content">
                  <h1 class="lg">We're creatives</h1>
                </div>
              </div>
            </div>
          </li>
          <!-- Slide-->
          <li class="slide dark">
            <!-- Background-->
            <div class="hero fs vcenter">
              <div style="background-image: url(images/office/01.jpg);" class="bg faded parallax"></div>
              <div class="container text-center">
                <!-- Content-->
                <div class="content">
                  <h1 class="lg">Creative Digital Agency</h1>
                  <h3>We are here to help.</h3>
                </div>
              </div>
            </div>
          </li>
          <!-- Slide-->
          <li class="slide dark">
            <!-- Background-->
            <div class="hero fs vbottom">
              <div style="background-image: url(images/office/02.jpg);" class="bg faded-subtle parallax"></div>
              <div class="container">
                <!-- Content-->
                <div class="content">
                  <h4>Design is our passion, we love, share, make and breathe it.</h4>
                </div>
              </div>
            </div>
          </li>
        </ul>
      </section>
      @yield('content')
      @yield('service')
      
      
      @yield('works')
 
      <!-- Footer-->
      <footer>
        <div class="container content">
          <div class="row">
            <!-- Contact info-->
            <div class="col-md-3">
             
              {!! $footer1->full_text !!}
            </div>
            <div class="col-md-3">
              {!! $footer2->full_text !!}
              
            </div>
            <div class="col-md-6 text-right">
              <!-- Social links-->
              {!! $footer3->full_text !!}
              {!! $footer5->full_text !!}
              
              <!-- Copyright message-->
             
              </div>
            </div>
          </div>
        </div>
      </footer>
    </div>
    <script src="js/assets/bootstrap.js"></script>
    <script src="js/assets/imagesloaded.pkgd.min.js"></script>
    <script src="js/assets/validation.js"></script>
    <script src="js/assets/masonry.pkgd.min.js"></script>
    <script src="modules/tera-slider/tera-slider.js"></script>
    <script src="modules/tera-lightbox/tera-lightbox.js"></script>
    <script src="js/assets/animsition.js"></script>
    <script src="js/functions.js"></script>
  </body>
</html>