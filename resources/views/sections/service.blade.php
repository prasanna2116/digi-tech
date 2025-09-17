{{-- Start Services ============================================= --}}
<div class="services-style-one-area default-padding" style="background:#000;">
    <div class="service-style-one-heading">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 offset-xl-3 col-lg-8 offset-lg-2 text-center">
                    <div class="site-heading animate-on-scroll">
                        <h4 class="sub-title" style="color: #fff">Services we offer</h4>
                        <h2 class="title split-text" style="color: #fff">Turn Information Into Actionable Insights</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="services-style-one-items">
            <div class="row">
                {{-- Single Item --}}
                <div class="col-xl-3 col-lg-6 col-md-6 single-item">
                    <div class="services-style-one-item animate-on-scroll" style="background: #2d2c2c; color: #fff;">
                        <div class="icon">
                            <img class="regular-img" src="{{ asset('template/img/icon/1.png') }}" alt="Image Not Found">
                            <img class="light-img" src="{{ asset('template/img/icon/1.png') }}" alt="Image Not Found">
                        </div>
                        <h4><a href="{{ url('services-details') }}" style="color:#fff;">Marketting &amp; SEO Optimization</a></h4>
                        <p style="color: #fff">
                            Our Marketing and SEO solutions are designed to put your brand in front of the right audience.
                        </p>
                        <a class="btn-full" href="{{ url('services-details') }}" style="color: #fff">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                {{-- End Single Item --}}
                {{-- Single Item --}}
                <div class="col-xl-3 col-lg-6 col-md-6 single-item">
                    <div class="services-style-one-item animate-on-scroll" style="background: #2d2c2c; color: #fff;">
                        <div class="icon">
                            <img class="regular-img" src="{{ asset('template/img/icon/2.png') }}" alt="Image Not Found">
                            <img class="light-img" src="{{ asset('template/img/icon/2.png') }}" alt="Image Not Found">
                        </div>
                        <h4><a href="{{ url('services-details') }}" style="color: #fff">Web Development &amp; Application</a></h4>
                        <p style="color:#fff;">
                            Our web development services are designed to create fast, secure, and scalable websites.
                        </p>
                        <a class="btn-full" href="{{ url('services-details') }}" style="color:#fff;">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                {{-- End Single Item --}}
                {{-- Single Item --}}
                <div class="col-xl-3 col-lg-6 col-md-6 single-item">
                    <div class="services-style-one-item animate-on-scroll" style="background: #2d2c2c; color:#fff;">
                        <div class="icon">
                            <img class="regular-img" src="{{ asset('template/img/icon/3.png') }}" alt="Image Not Found">
                            <img class="light-img" src="{{ asset('template/img/icon/3.png') }}" alt="Image Not Found">
                        </div>
                        <h4><a href="{{ url('services-details') }}" style="color:#fff">Mobile App Development &amp; Design</a></h4>
                        <p style="color: #fff">
                            We create innovative and user-friendly mobile applications that connect businesses.
                        </p>
                        <a class="btn-full" href="{{ url('services-details') }}" style="color: #fff">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                {{-- End Single Item --}}
                {{-- Single Item --}}
                <div class="col-xl-3 col-lg-6 col-md-6 single-item">
                    <div class="services-style-one-item animate-on-scroll" style="background: #2d2c2c; color:#fff;">
                        <div class="icon">
                            <img class="regular-img" src="{{ asset('template/img/icon/4.png') }}" alt="Image Not Found">
                            <img class="light-img" src="{{ asset('template/img/icon/4.png') }}" alt="Image Not Found">
                        </div>
                        <h4><a href="{{ url('services-details') }}" style="color: #fff">Social Media Marketing</a></h4>
                        <p style="color: #fff">
                            Our social media marketing strategies help brands build meaningful connections with their audience.
                        </p>
                        <a class="btn-full" href="{{ url('services-details') }}" style="color: #fff">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                {{-- End Single Item --}}
            </div>
        </div>
    </div>
</div>
{{-- End Services --}}

{{-- Animation Styles --}}
<style>
    .animate-on-scroll {
        opacity: 0;
        transform: translateY(50px);
        transition: all 0.8s ease-out;
    }
    .animate-on-scroll.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>

{{-- Animation Script --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const elements = document.querySelectorAll(".animate-on-scroll");

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add("visible");
                    }, index * 200); // delay for staggered effect
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });

        elements.forEach(el => observer.observe(el));
    });
</script>
