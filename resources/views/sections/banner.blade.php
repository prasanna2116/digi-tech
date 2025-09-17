<div style="background: url('{{ asset('template/img/shape/3.jpg') }}') no-repeat center center fixed; background-size: cover; min-height: 100vh; width: 100vw;">
    <!-- Start Banner 
        ============================================= -->
    <div class="banner-style-eight-area bg-cover dark-theme" style="background-color: #000000; color: #f5f5f5;">
        <div class="light-banner-active bg-dark bg-cover" style="background-image: url('{{ asset('template/img/shape/3.jpg') }}'); color: #f5f5f5;"></div>
        <div class="container">
            <div class="row">
                <div class="col-xl-8">
                    <div class="banner-style-eight-heading">
                        <div class="banner-title">
                            <h2 class="title-left split-text" style="color:#fff;">Digital</h2>
                            <h2 class="title-right split-text" style="color:#fff;">Growth</h2>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4" style="position:relative;">
                    <div class="thumb" style="position:absolute; left:50%; top:40px; transform:translateX(-50%); z-index:2; max-width:320px; width:100%; height:auto;">
                        <img src="{{ asset('template/img/illustration/1.png') }}" alt="Image Not Found" style="filter:brightness(0.85); width:100%; height:auto;">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-7">
                    <div class="d-grid" id="agency-content">
                        <h4 class="slide-in-left" style="color:#fff;">Team Digital</h4>
                        <div class="right">
                            <p class="slide-in-left" style="color:#ccc;">
                                Providing innovative solutions in branding, marketing, design, and advertising. These agencies often collaborate with clients to develop unique campaigns, visual identities, and digital strategies that resonate with target audiences. Services may include graphic design, content creation, social media management.
                            </p>
                            <a class="btn-animation mt-10 slide-in-left" href="#"><i class="fas fa-arrow-right"></i> <span style="color:#fff;">Know More</span></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 offset-xl-1">
                    <div class="card-style-one" style="background-color: #181818;">
                        <div class="bottom">
                            <div class="fun-fact">
                                <div class="counter">
                                    <div class="timer" id="project-counter" style="color:#fff;">0</div>
                                    <div class="operator" style="color:#fff;">K</div>
                                </div>
                                <span class="medium" style="color:#fff;">Completed Projects</span>
                            </div>
                            <a href="#"><i class="fas fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Banner -->

    <style>
    /* Slide in left base */
    .slide-in-left {
        opacity: 0;
        transform: translateX(-100px);
        transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        will-change: transform, opacity;
    }
    .slide-in-left.visible {
        opacity: 1;
        transform: translateX(0);
    }

    /* Staggered delay for children */
    #agency-content .slide-in-left:nth-child(1) {
        transition-delay: 0.2s;
    }
    #agency-content .slide-in-left:nth-child(2) {
        transition-delay: 0.4s;
    }
    #agency-content .slide-in-left:nth-child(3) {
        transition-delay: 0.6s;
    }
    </style>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Slide-in animation for agency-content children
    const elements = document.querySelectorAll("#agency-content .slide-in-left");

    if ("IntersectionObserver" in window) {
        let observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("visible");
                    observer.unobserve(entry.target); // animate once
                }
            });
        }, { threshold: 0.2 });

        elements.forEach(el => observer.observe(el));
    } else {
        // fallback
        function checkVisible(el) {
            const rect = el.getBoundingClientRect();
            return rect.top < window.innerHeight && rect.bottom > 0;
        }
        function onScroll() {
            elements.forEach(el => {
                if (checkVisible(el)) {
                    el.classList.add("visible");
                }
            });
        }
        window.addEventListener("scroll", onScroll);
        onScroll();
    }

    // Counter animation
    var counter = document.getElementById('project-counter');
    var target = 31;
    var min = 0;
    var current = min;
    var counting = false;
    var lastScroll = window.scrollY;
    var counted = false;
    counter.textContent = current;

    function animateCount(to) {
        if (counting) return;
        counting = true;
        var step = to > current ? 1 : -1;
        var interval = setInterval(function() {
            if (step > 0 && current < to) {
                current += step;
                counter.textContent = current;
            } else {
                current = to;
                counter.textContent = current;
                clearInterval(interval);
                counting = false;
            }
        }, 60);
    }

    function isCounterVisible() {
        var rect = counter.getBoundingClientRect();
        return rect.top < window.innerHeight && rect.bottom > 0;
    }

    window.addEventListener('scroll', function() {
        var nowScroll = window.scrollY;
        if (isCounterVisible() && nowScroll > lastScroll && !counted && current < target) {
            animateCount(target);
            counted = true;
        }
        lastScroll = nowScroll;
    });
});
</script>
