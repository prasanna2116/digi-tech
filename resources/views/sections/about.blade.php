<!-- Start About ============================================= -->
<div class="about-style-six-area default-padding" id="about-section">
    <div class="container">
        <div class="row">
            <!-- Image Column -->
            <div class="col-xl-5 col-lg-5">
                <div class="thumb-style-four">
                    <img src="{{ asset('template/img/icon/digi.jpg') }}"
                         alt="Image Not Found"
                         class="image-animate"
                         id="about-image">
                </div>
            </div>

            <!-- Text Column -->
            <div class="col-xl-6 offset-xl-1 col-lg-7">
                <div class="about-style-six-info text-scroll-animation">
                    <div class="info">
                        <div class="d-flex">
                            <div style="display:flex; align-items:center; gap:18px; min-height:56px;">
                                <img src="{{ asset('template/img/icon/arrow.png') }}"
                                     alt="Arrow"
                                     style="width:120px; height:120px; display:inline-block; object-fit:contain; filter:none;">
                                <!-- slide-in class -->
                                <h2 class="title text slide-in-right" id="about-title" style="color:#fff; margin:0; min-width:280px; min-height:56px;">
                                    Best creative &amp; digital agency
                                </h2>
                            </div>
                        </div>

                        <p class="text slide-in-right" id="about-desc" style="color:#fff; margin-top:18px;">
                            At our agency, creativity meets innovation to deliver impactful digital solutions. We specialize in branding, design, and marketing strategies that help businesses grow and connect with their audience. From building stunning websites to driving result-oriented campaigns, we combine creativity, technology, and strategy to position your brand ahead in the digital world.
                        </p>
                    </div>

                    <!-- Service List -->
                    <ul class="service-list">
                        <li class="list-animate">
                            <a href="#">
                                <div class="icon"><i class="fas fa-long-arrow-right"></i></div>
                                <span>01</span> Full Branding
                            </a>
                        </li>
                        <li class="list-animate">
                            <a href="#">
                                <div class="icon"><i class="fas fa-long-arrow-right"></i></div>
                                <span>02</span> Web Development
                            </a>
                        </li>
                        <li class="list-animate">
                            <a href="#">
                                <div class="icon"><i class="fas fa-long-arrow-right"></i></div>
                                <span>03</span> App Development
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End About -->

<style>
/* ---------------- TEXT ANIMATION ---------------- */
.about-style-six-area .slide-in-right {
    opacity: 0;
    transform: translateX(120px);
    transition: transform 700ms cubic-bezier(.2,.9,.3,1), opacity 600ms ease;
    will-change: transform, opacity;
}
.about-style-six-area .slide-in-right.visible {
    opacity: 1;
    transform: translateX(0);
}
@media (max-width: 768px) {
    .about-style-six-area .slide-in-right {
        transform: translateX(60px);
    }
}

/* ---------------- IMAGE ANIMATION ---------------- */
.image-animate {
    opacity: 0;
    transform: scale(0.9) translateY(50px);
    transition: opacity 1s ease-out, transform 1s ease-out;
    border-radius: 12px;
    max-width: 100%;
    will-change: transform, opacity;
}
.image-animate.visible {
    opacity: 1;
    transform: scale(1) translateY(0);
}
/* Hover effect */
.thumb-style-four img {
    transition: transform 0.4s ease, box-shadow 0.4s ease;
    border-radius: 12px;
}
.thumb-style-four img:hover {
    transform: scale(1.05) rotate(1deg);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
}

/* ---------------- LIST ANIMATION ---------------- */
.service-list {
    list-style: none;
    padding: 0;
    margin: 40px 0 0;
    display: flex;
    gap: 20px;
}
.service-list li {
    flex: 1;
    background: #111;
    border-radius: 12px;
    padding: 30px 20px;
    text-align: center;
    font-weight: 600;
    color: #000;
    transition: all 0.4s ease;
    opacity: 0;
    transform: translateY(50px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}
.service-list li a {
    text-decoration: none;
    color: inherit;
    display: block;
}
.service-list li .icon {
    font-size: 22px;
    margin-bottom: 15px;
    color: inherit;
}
.service-list li.active {
    opacity: 1;
    transform: translateY(0);
}
/* Hover Effect */
.service-list li:hover {
    background: #000;
    color: #111;
    transform: translateY(-5px);
}
.service-list li:hover .icon i {
    color: #111;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var aboutSection = document.getElementById('about-section');
    if (!aboutSection) return;

    var animElems = aboutSection.querySelectorAll('.slide-in-right, .image-animate, .list-animate');

    // Show with staggered delay
    function showStaggered(elems, baseDelay = 100, step = 200) {
        elems.forEach(function (el, i) {
            setTimeout(function () {
                el.classList.add('visible', 'active'); // handle text, image, list
            }, baseDelay + i * step);
        });
    }

    // Hide all when section leaves
    function hideAll(elems) {
        elems.forEach(function (el) {
            el.classList.remove('visible', 'active');
        });
    }

    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    showStaggered(animElems, 100, 200);
                } else {
                    hideAll(animElems);
                }
            });
        }, { threshold: 0.2 });

        io.observe(aboutSection);
    } else {
        // Fallback
        function onScrollFallback() {
            var rect = aboutSection.getBoundingClientRect();
            var winH = window.innerHeight || document.documentElement.clientHeight;
            if (rect.top < winH - 80 && rect.bottom > 0) {
                showStaggered(animElems, 100, 200);
            } else {
                hideAll(animElems);
            }
        }
        window.addEventListener('scroll', onScrollFallback);
        onScrollFallback();
    }
});
</script>
