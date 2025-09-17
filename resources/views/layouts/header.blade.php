<!-- Header 
    ============================================= -->
    <header style="color: #fff; font-weight: bold; background-color: #000 !important;">
        <!-- Start Navigation -->
    <nav class="navbar mobile-sidenav navbar-sticky navbar-default validnavs navbar-fixed no-background" style="color: #fff; font-weight: bold; background-color: #000 !important;">


            <div class="container d-flex justify-content-between align-items-center">            
                

                <!-- Start Header Navigation -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                        <i class="fa fa-bars" style="color:#fff; display:block !important; z-index:9999;"></i>
                    </button>
                    <a class="navbar-brand" href="{{ url('/') }}" style="color: #fff; font-weight: bold;">
                        <img src="{{ asset('template/img/logo-light.png') }}" class="logo logo-display" alt="Logo">
                        <img src="{{ asset('template/img/logo-light.png') }}" class="logo logo-scrolled" alt="Logo">
                        <img src="{{ asset('template/img/logo-light.png') }}" class="logo-dark" alt="Logo">
                    </a>
                </div>
                <!-- End Header Navigation -->

                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="navbar-menu">

                    <img class="regular-img" src="{{ asset('template/img/logo.png') }}" alt="Logo">
                    <img class="light-img" src="{{ asset('template/img/logo.png') }}" alt="Logo">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                        <i class="fa fa-times"></i>
                    </button>
                    
                    <ul class="nav navbar-nav navbar-center" data-in="fadeInDown" data-out="fadeOutUp" style="color: #fff; font-weight: bold;">
                        <li class="dropdown megamenu-fw megamenu-style-two column-three">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color:#fff; font-weight:bold;">Demos</a>
                            <ul class="dropdown-menu megamenu-content" role="menu">
                                <li>
                                    <div class="col-menu-wrap">
                                        <div class="menu-cal-items">
                                            <div class="col-menu">
                                                <h4>Homepage Dark</h4>
                                                <ul class="menu-col">
                                                    <li><a href="index.html">Home Main</a></li>
                                                    <li><a href="index-6.html">Modern Agency</a></li>
                                                    <li><a href="index-2.html">Creative Agency</a></li>
                                                    <li><a href="index-3.html">Startup Agency</a></li>
                                                    <li><a href="index-7.html">Digital Agency</a></li>
                                                    <li><a href="index-8.html">Modern Startup</a></li>
                                                    <li><a href="index-9.html">Design Studio</a></li>
                                                    <li><a href="index-4.html">Showcase Carousel</a></li>
                                                    <li><a href="index-5.html">Showcase Slider</a></li>
                                                </ul>
                                            </div>
                                            <div class="col-menu">
                                                <h4>Homepage Light</h4>
                                                <ul class="menu-col">
                                                    <li><a href="index-light.html">Home Main</a></li>
                                                    <li><a href="index-6-light.html">Modern Agency</a></li>
                                                    <li><a href="index-2-light.html">Creative Agency</a></li>
                                                    <li><a href="index-3-light.html">Startup Agency</a></li>
                                                    <li><a href="index-7-light.html">Digital Agency</a></li>
                                                    <li><a href="index-8-light.html">Modern Startup</a></li>
                                                    <li><a href="index-9-light.html">Design Studio</a></li>
                                                    <li><a href="index-4-light.html">Showcase Carousel</a></li>
                                                    <li><a href="index-5-light.html">Showcase Slider</a></li>
                                                </ul>
                                            </div>
                                            <div class="col-menu">
                                                <h4>Newly Added Home</h4>
                                                <ul class="menu-col">
                                                    <li><a href="index-10.html">Full Width Slider</a></li>
                                                    <li><a href="index-11.html">Portfolio Carousel</a></li>
                                                    <li><a href="index-12.html">Interactive Portfolio</a></li>
                                                    <li><a href="index-13.html">Portfolio Masonary</a></li>
                                                    <li><a href="index-10-light.html">Full Width Slider Light</a></li>
                                                    <li><a href="index-11-light.html">Portfolio Carousel Light</a></li>
                                                    <li><a href="index-12-light.html">Interactive Portfolio Light</a></li>
                                                    <li><a href="index-13-light.html">Portfolio Masonary Light</a></li>
                                                    <li><a class="badge" href="rtl-demo.html">RTL Test</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="megamenu-banner">
                                            <div class="thumb">
                                                <img src="{{ asset('template/img/banner/1.jpg') }}" alt="Image Not Found">
                                                <a href="https://www.youtube.com/watch?v=35mvh-2oII8" class="popup-youtube video-button"><i class="fas fa-play"></i></a>
                                            </div>
                                            <h4>Intro Video</h4>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color:#fff; font-weight:bold;">Pages</a>
                            <ul class="dropdown-menu">
                                <li><a href="about-us.html">About Us</a></li>
                                <li><a href="about-2.html">About Style Two</a></li>
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" > Team Members</a>
                                    <ul class="dropdown-menu">
                                        <li><a href="team.html">Team Style One</a></li>
                                        <li><a href="team-2.html">Team Style Two</a></li>
                                        <li><a href="team-details.html">Team Details</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" > Projects</a>
                                    <ul class="dropdown-menu">
                                        <li><a href="project.html">Project Showcase</a></li>
                                        <li><a href="project-2.html">Interactive Portfolio</a></li>
                                        <li><a href="project-3.html">Showcase Carousel</a></li>
                                        <li><a href="project-details.html">Project Details</a></li>
                                    </ul>
                                </li>
                                <li><a href="contact-us.html">Contact Us</a></li>
                                <li><a href="faq.html">Faq</a></li>
                                <li><a href="404.html">Error Page</a></li>
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" >Pages Light Version</a>
                                    <ul class="dropdown-menu">
                                        <li><a href="about-us-light.html">About Us</a></li>
                                        <li><a href="about-2-light.html">About Style Two</a></li>
                                        <li class="dropdown">
                                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" > Team Members</a>
                                            <ul class="dropdown-menu">
                                                <li><a href="team-light.html">Team Style One</a></li>
                                                <li><a href="team-2-light.html">Team Style Two</a></li>
                                                <li><a href="team-details-light.html">Team Details</a></li>
                                            </ul>
                                        </li>
                                        <li class="dropdown">
                                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" > Projects</a>
                                            <ul class="dropdown-menu">
                                                <li><a href="project-light.html">Project Showcase</a></li>
                                                <li><a href="project-2-light.html">Interactive Portfolio</a></li>
                                                <li><a href="project-3-light.html">Showcase Carousel</a></li>
                                                <li><a href="project-details-light.html">Project Details</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="contact-us-light.html">Contact Us</a></li>
                                        <li><a href="faq-light.html">Faq</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color:#fff; font-weight:bold;">Services</a>
                            <ul class="dropdown-menu">
                                <li><a href="services.html">Service Version One</a></li>
                                <li><a href="services-2.html">Service Version Two</a></li>
                                <li><a href="services-3.html">Service Version Three</a></li>
                                <li><a href="services-4.html">Service Version Four</a></li>
                                <li><a href="services-details.html">Marketing Strategy</a></li>
                                <li><a href="services-details.html">Enterprise Consulting</a></li>
                                <li><a href="services-details.html">Growth Tracking</a></li>
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" >Services Light Version</a>
                                    <ul class="dropdown-menu">
                                        <li><a href="services-light.html">Service Version One</a></li>
                                        <li><a href="services-2-light.html">Service Version Two</a></li>
                                        <li><a href="services-3-light.html">Service Version Three</a></li>
                                        <li><a href="services-4-light.html">Service Version Four</a></li>
                                        <li><a href="services-details-light.html">Marketing Strategy</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color:#fff; font-weight:bold;">Blog</a>
                            <ul class="dropdown-menu">
                                <li><a href="blog-standard.html">Blog Standard</a></li>
                                <li><a href="blog-with-sidebar.html">Blog With Sidebar</a></li>
                                <li><a href="blog-2-colum.html">Blog Grid Two Colum</a></li>
                                <li><a href="blog-3-colum.html">Blog Grid Three Colum</a></li>
                                <li><a href="blog-single.html">Blog Single</a></li>
                                <li><a href="blog-single-with-sidebar.html">Blog Single With Sidebar</a></li>
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" >Blog Light Version</a>
                                    <ul class="dropdown-menu">
                                        <li><a href="blog-standard-light.html">Blog Standard</a></li>
                                        <li><a href="blog-with-sidebar-light.html">Blog With Sidebar</a></li>
                                        <li><a href="blog-2-colum-light.html">Blog Grid Two Colum</a></li>
                                        <li><a href="blog-3-colum-light.html">Blog Grid Three Colum</a></li>
                                        <li><a href="blog-single-light.html">Blog Single</a></li>
                                        <li><a href="blog-single-with-sidebar-light.html">Blog Single With Sidebar</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li><a href="contact-us.html" style="color:#fff; font-weight:bold;">Contact</a></li>
                    </ul>
                </div><!-- /.navbar-collapse -->

                <div class="attr-right">
                    <!-- Start Atribute Navigation -->
                    <div class="attr-nav flex">
                        <ul>
                            <li class="side-menu" style="z-index:9999; position:relative; display:block !important;">
                                <a href="#">
                                    <span class="bar-1" style="background:#fff; display:block !important;"></span>
                                    <span class="bar-2" style="background:#fff; display:block !important;"></span>
                                    <span class="bar-3" style="background:#fff; display:block !important;"></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- End Atribute Navigation -->


                    <!-- Start Side Menu -->
                    <div class="side" style="background-color: #000;">
                        <a href="#" class="close-side"><i class="fas fa-times"></i></a>
                        <div class="top">
                            <div class="widget">
                                <div class="logo">
                                    <img src="{{ asset('template/img/logo-light-2.png') }}" alt="Logo">
                                </div>
                            </div>
                            <div class="widget address">
                                <div>
                                    <ul>
                                        <li>
                                            <div class="content" style="color: #fff">
                                                <p style="color: #f5f5f5;">Location</p> 
                                                <strong>Thanjavur, Tamil Nadu</strong>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="content" style="color: #fff">
                                                <p style="color: #f5f5f5;">Email</p> 
                                                <strong>support@validtheme.com</strong>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="content" style="color: #fff">
                                                <p style="color: #f5f5f5;">Contact</p> 
                                                <strong>+91 8344707128</strong>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="bottom">
                            <div class="widget newsletter">
                                <h4 class="title" style="color: #f5f5f5;">Get Subscribed!</h4>
                                <form action="#">
                                    <div class="input-group stylish-input-group">
                                        <input type="email" placeholder="Enter your e-mail" class="form-control" name="email">
                                        <span class="input-group-addon">
                                            <button type="submit">
                                                <i class="fas fa-arrow-right"></i>
                                            </button>  
                                        </span>
                                    </div>
                                </form>
                            </div>
                            <div class="widget social">
                                <ul class="link">
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><img src="{{ asset('template/img/icon/twitter.png') }}" alt="Image Not Found"></a></li>
                                    <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                    <li><a href="#"><i class="fab fa-behance"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- End Side Menu -->

                </div>
                <!-- Main Nav -->

            </div>  
            <!-- Overlay screen for menu -->
            <div class="overlay-screen"></div>
            <!-- End Overlay screen for menu --> 
        </nav>
        <!-- End Navigation -->
    </header>
    <!-- End Header -->
