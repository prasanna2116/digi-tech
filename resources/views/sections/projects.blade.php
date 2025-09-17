{{-- Start Projects ============================================= --}}
<div class="project-style-one-area default-padding blurry-shape-left overflow-hidden" style="background:#000;">
    <div class="container">
        <div class="row align-center">
            
            <!-- Left Content -->
            <div class="col-lg-4 pr-50 pr-md-15 pr-xs-15">
                <div class="portfolio-style-one-left-info slide-left">
                    <h4 class="sub-title" style="color:#fff; font-size:34px; font-weight:800; letter-spacing:1px;">
                        Recent Work
                    </h4>
                    <p class="split-text" style="color:#fff; font-size:22px; line-height:1.8; margin-top:28px;">
                        Explore our recent projects where creativity meets technology. From building dynamic websites to executing result-driven digital marketing campaigns, we have helped brands grow their online presence and achieve measurable success
                    </p>
                    <div class="portfolio-info-card" style="margin-top:32px;">
                        <h5 style="color:#fff; font-size:26px; font-weight:700;">
                            Experience the perfect blend of creativity and functionality
                        </h5>
                    </div>
                </div>
            </div>

            <!-- Right Slider -->
            <div class="col-lg-8">
                <div class="portfolio-style-one-content">
                    
                    <!-- Swiper -->
                    <div class="portfolio-style-two-carousel swiper">
                        <div class="swiper-wrapper">

                            <!-- Single Slide -->
                            <div class="swiper-slide">
                                <div class="portfolio-style-one-item slide-bottom">
                                    <img src="{{ asset('template/img/portfolio/mallika.png') }}" alt="Image Not Found" class="portfolio-img hover-zoom slide-bottom">
                                    <div class="info">
                                        <h2 style="color:#fff;">
                                            <a href="{{ url('project-details') }}" style="color:#fff;">Web <strong>Development</strong></a>
                                        </h2>
                                    </div>
                                    <div class="btn-wrapper">
                                        <a class="see-details-btn mt-20" href="{{ url('project-details') }}">
                                            <span>See Details</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="swiper-slide">
                                <div class="portfolio-style-one-item slide-bottom">
                                    <img src="{{ asset('template/img/portfolio/akshayam.png') }}" alt="Image Not Found" class="portfolio-img hover-zoom slide-bottom">
                                    <div class="info">
                                        <h2 style="color:#fff;">
                                            <a href="{{ url('project-details') }}" style="color:#fff;">Business <strong>Branding</strong></a>
                                        </h2>
                                    </div>
                                    <div class="btn-wrapper">
                                        <a class="see-details-btn mt-20" href="{{ url('project-details') }}">
                                            <span>See Details</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Single Slide -->
                            <div class="swiper-slide">
                                <div class="portfolio-style-one-item slide-bottom">
                                    <img src="{{ asset('template/img/portfolio/2.jpg') }}" alt="Image Not Found" class="portfolio-img hover-zoom slide-bottom">
                                    <div class="info">
                                        <h2 style="color:#fff;">
                                            <a href="{{ url('project-details') }}" style="color:#fff;">Digital <strong>Marketing</strong></a>
                                        </h2>
                                    </div>
                                    <div class="btn-wrapper">
                                        <a class="see-details-btn mt-20" href="{{ url('project-details') }}">
                                            <span>See Details</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- End Slide -->

                        </div>

                        <!-- Pagination inside swiper -->
                        <div class="project-pagination"></div>
                    </div>

                    <!-- Navigation Arrows -->
                    <div class="project-swiper-nav">
                        <div class="project-button-prev"></div>
                        <div class="project-button-next"></div>
                    </div>
                </div>
            </div>
            <!-- End Slider -->

        </div>
    </div>
</div>
{{-- End Projects --}}

{{-- Styles --}}
<style>
    .portfolio-style-one-item {
        position: relative;
        text-align: center;
        background: #111;
        padding: 15px;
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    /* Reduce image size */
    .portfolio-style-one-item img.portfolio-img {
        width: 85%;
        margin: 0 auto;
        border-radius: 12px;
        display: block;
        transition: transform 0.5s ease;
    }

    /* Hover effect on image */
    .hover-zoom:hover {
        transform: scale(1.05);
        box-shadow: 0px 8px 25px rgba(255, 106, 0, 0.4);
    }

    .portfolio-style-one-item .info {
        margin-top: 15px;
    }

    .portfolio-style-one-item .info h2 a {
        text-decoration: none;
        font-size: 20px;
        font-weight: 600;
    }

    .portfolio-style-one-item .btn-wrapper {
        margin-top: 20px;
    }

    /* See Details Button */
    .see-details-btn {
        display: inline-block;
        padding: 10px 25px;
        border: 2px solid #ff6a00;
        border-radius: 30px;
        color: #fff;
        font-size: 15px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease-in-out;
        background: transparent;
    }
    .see-details-btn:hover {
        background: #ff6a00;
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0px 5px 15px rgba(255, 106, 0, 0.5);
    }

    /* Pagination centered below */
    .project-pagination {
        margin-top: 20px;
        text-align: center;
    }

    .swiper-pagination-bullet {
        background: #fff !important;
        opacity: 0.5;
        width: 10px;
        height: 10px;
    }

    .swiper-pagination-bullet-active {
        opacity: 1;
        background: #ff6a00 !important;
    }

    .project-button-prev,
    .project-button-next {
        color: #fff;
        margin-top: 15px;
    }

    /* Animations */
    .slide-left {
        opacity: 0;
        transform: translateX(-120px) scale(0.95);
        transition: opacity 0.8s ease-out, transform 0.8s ease-out;
    }
    .slide-left.visible {
        opacity: 1;
        transform: translateX(0) scale(1);
    }

    .slide-bottom {
        opacity: 0;
        transform: translateY(80px);
        transition: opacity 0.9s ease-out, transform 0.9s ease-out;
    }
    .slide-bottom.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>

{{-- Swiper & Animation Script --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Swiper init
        new Swiper(".portfolio-style-two-carousel", {
            loop: true,
            slidesPerView: 1,
            spaceBetween: 30,

            pagination: {
                el: ".project-pagination",
                clickable: true,
            },

            navigation: {
                nextEl: ".project-button-next",
                prevEl: ".project-button-prev",
            },

            breakpoints: {
                768: { slidesPerView: 1 },
                992: { slidesPerView: 2 },
            }
        });

        // Scroll Animation for slide-left & slide-bottom
        function handleScroll() {
            const windowHeight = window.innerHeight;

            document.querySelectorAll(".slide-left, .slide-bottom").forEach(el => {
                const rect = el.getBoundingClientRect();

                if (rect.top < windowHeight - 100 && rect.bottom > 0) {
                    el.classList.add("visible");
                } else {
                    el.classList.remove("visible");
                }
            });
        }

        window.addEventListener("scroll", handleScroll);
        handleScroll(); // run on page load
    });
</script>
