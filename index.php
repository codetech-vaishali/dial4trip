<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dial4Trip</title>
    <meta name="description" content="your dedicated travel partner based in the scenic town of Shimla, where we specialize in crafting bespoke holidays that are as unique as you are .Whether you're seeking a serene getaway in the mountains, an adrenaline-fueled adventure, or a luxurious retreat, we tailor every aspect of your trip to suit your time, budget, and mood.">
    <meta name="keywords" content="Best tour & travel company in Himachal">
    <?php include("inc/metacss.php"); ?>

</head>
<body>

    <?php include("inc/header.php"); ?>
    
    <!-- Hero Section -->
    <section class="    ">
        <div class="banner-slider banner-sec owl-carousel">
        <div class="slider-img">
                <img src="assets/images/banner/banner0.jpg" alt="Dial4trip">
            </div>
            <div class="slider-img">
                <img src="assets/images/banner/banner1.jpg" alt="Dial4trip">
            </div>
            <div class="slider-img">
                <img src="assets/images/banner/banner2.jpg" alt="Dial4trip">
            </div>
            <div class="slider-img">
                <img src="assets/images/banner/banner3.jpg" alt="Dial4trip">
            </div>
        </div>
        <div class="container">
            <div class="hero-content">
                <div class="row align-items-center">
                    <div class="col-md-12 mx-auto wow fadeInUp" data-wow-delay="0.3s">
                        <div class="banner-form card mb-0">

                            <div class="card-body">
                                <div>
                                    <div class="tab-content">
                                        <div class="tab-pane fade active show" id="flight">
                                           <form action="booking.php" method="post">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <input type="text" class="form-control" placeholder="Name*" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <input type="email" class="form-control" placeholder="Email*" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <input type="tel" name="phone" id="phone" class="form-control" placeholder="Phone Number*" pattern="[0-9]{3}[0-9]{3}[0-9]{4}" title="Please put valid phone number"  required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <button type="submit" id="submit" class="btn btn-primary">Book Now</button>
                                                        </div>
                                                    </div>

                                                </div>

                                            </form>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <!-- /Hero Section -->



    <!-- Destination Section -->
    <section class="section destination-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-10 text-center wow fadeInUp" data-wow-delay="0.2s">
                    <div class="section-header text-center">
                        <h2 class="mb-2">Trending Destinations Around the Himachal
                        </h2>
                    </div>
                </div>
            </div>
            <div class="owl-carousel destination-slider nav-center">

                <!-- Destination Item-->
                <div class="destination-item mb-4 wow fadeInUp" data-wow-delay="0.2s">
                    <img src="assets/images/tour/1.jpg" alt="Dial4trip">
                    <div class="destination-info text-center">
                        <div class="destination-content">
                            <h5 class="mb-1 text-white">Shimla & Manali 5N/6D</h5>
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="rating d-flex align-items-center me-2">
                                    <i class="fa-solid fa-star filled me-1"></i>
                                    <i class="fa-solid fa-star filled me-1"></i>
                                    <i class="fa-solid fa-star filled me-1"></i>
                                    <i class="fa-solid fa-star filled me-1"></i>
                                    <i class="fa-solid fa-star filled"></i>
                                </div>

                            </div>
                        </div>
                    </div>
                    <a href="shimla-manali-5N-6D.php" class="overlay-circle-link"><i
                            class="isax isax-arrow-right-1"></i></a>
                </div>
                <!-- /Destination Item-->

                <!-- Destination Item-->
                <div class="destination-item mb-4 wow fadeInUp" data-wow-delay="0.2s">
                    <img src="assets/images/tour/2.jpg" alt="Dial4trip">
                    <div class="destination-info text-center">
                        <div class="destination-content">
                            <h5 class="mb-1 text-white">Shimla & Manali 10N/11D</h5>
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="rating d-flex align-items-center me-2">
                                    <i class="fa-solid fa-star filled me-1"></i>
                                    <i class="fa-solid fa-star filled me-1"></i>
                                    <i class="fa-solid fa-star filled me-1"></i>
                                    <i class="fa-solid fa-star filled me-1"></i>
                                    <i class="fa-solid fa-star filled"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="exotic-shimla-10N-11D.php" class="overlay-circle-link"><i
                            class="isax isax-arrow-right-1"></i></a>
                </div>
                <!-- /Destination Item-->

                <!-- Destination Item-->
                <div class="destination-item mb-4 wow fadeInUp" data-wow-delay="0.2s">
                    <img src="assets/images/tour/3.jpg" alt="Dial4trip">
                    <div class="destination-info text-center">
                        <div class="destination-content">
                            <h5 class="mb-1 text-white">Shimla & Manali 7N/8D</h5>
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="rating d-flex align-items-center me-2">
                                    <i class="fa-solid fa-star filled me-1"></i>
                                    <i class="fa-solid fa-star filled me-1"></i>
                                    <i class="fa-solid fa-star filled me-1"></i>
                                    <i class="fa-solid fa-star filled me-1"></i>
                                    <i class="fa-solid fa-star filled"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="exotic-shimla-manali-7N-8D.php" class="overlay-circle-link"><i
                            class="isax isax-arrow-right-1"></i></a>
                </div>
                <!-- /Destination Item-->

            </div>
           
        </div>
    </section>
    <!-- /Destination Section -->

    <!-- Benefit Section -->
    <section class="section benefit-section bg-light-300">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center wow fadeInUp" data-wow-delay="0.2s">
                    <div class="section-header text-center">
                        <h2 class="mb-2">Cab  Services</h2>
                        <p class="mb-2">Travel comfortably between cities with our reliable and affordable cab
                                    services. Whether for business or leisure, our city-to-city transfers ensure a
                                    smooth journey</p>
                    </div>
                </div>
            </div>
           
            <div class="row g-4">
                <div class="col-sm-6 col-lg-4 col-4 d-flex">
                    <div class="card benefit-card mb-0 flex-fill wow fadeInUp" data-wow-delay="0.2s">
                        <div class="card-body text-center">
                            <div class="benefit-icon mb-2 bg-secondary text-gray-9 mx-auto">
                                <i class="isax isax-car"></i>
                            </div>
                            <h5 class="mb-2">Chandigarh to Dalhousie</h5>
                            <span class="icon-view text-teal"><i class="isax isax-location-tick"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-4 d-flex">
                    <div class="card benefit-card mb-0 flex-fill wow fadeInUp" data-wow-delay="0.2s">
                        <div class="card-body text-center">
                            <div class="benefit-icon mb-2 bg-orange text-white mx-auto">
                                <i class="isax isax-car"></i>
                            </div>
                            <h5 class="mb-2">Chandigarh to Manali</h5>
                            <span class="icon-view text-teal"><i class="isax isax-location-tick"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-4 d-flex">
                    <div class="card benefit-card mb-0 flex-fill wow fadeInUp" data-wow-delay="0.2s">
                        <div class="card-body text-center">
                            <div class="benefit-icon mb-2 bg-purple text-white mx-auto">
                                <i class="isax isax-car"></i>
                            </div>
                            <h5 class="mb-2">Chandigarh to Mandi</h5>
                            <span class="icon-view text-teal"><i class="isax isax-location-tick"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-4 d-flex">
                    <div class="card benefit-card mb-0 flex-fill wow fadeInUp" data-wow-delay="0.2s">
                        <div class="card-body text-center">
                            <div class="benefit-icon mb-2 bg-teal text-white mx-auto">
                                <i class="isax isax-car"></i>
                            </div>
                            <h5 class="mb-2">Chandigarh to Pathankot</h5>
                            <span class="icon-view text-blue"><i class="isax isax-location-tick"></i></span>
                        </div>
                    </div>
                </div>
                 <div class="col-sm-6 col-lg-4 col-4 d-flex">
                    <div class="card benefit-card mb-0 flex-fill wow fadeInUp" data-wow-delay="0.2s">
                        <div class="card-body text-center">
                            <div class="benefit-icon mb-2 bg-black text-white mx-auto">
                                <i class="isax isax-car"></i>
                            </div>
                            <h5 class="mb-2">Chandigarh to Chamba</h5>
                            <span class="icon-view text-teal"><i class="isax isax-location-tick"></i></span>
                        </div>
                    </div>
                </div>
                 <div class="col-sm-6 col-lg-4 col-4 d-flex">
                    <div class="card benefit-card mb-0 flex-fill wow fadeInUp" data-wow-delay="0.2s">
                        <div class="card-body text-center">
                            <div class="benefit-icon mb-2 bg-danger text-white mx-auto">
                                <i class="isax isax-car"></i>
                            </div>
                            <h5 class="mb-2">Delhi to Agra</h5>
                            <span class="icon-view text-teal"><i class="isax isax-location-tick"></i></span>
                        </div>
                    </div>
                </div>
                 <div class="text-center view-all wow fadeInUp">
                <a href="cab-services.php" class="btn btn-dark d-inline-flex align-items-center">View All<i
                        class="isax isax-arrow-right-3 ms-2"></i></a>
            </div>
            </div>
        </div>
    </section>
    <!-- /Benefit Section -->

    <!-- Travelers Section -->
    <section class="section">
        <div class="container">
            <div class="section-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                <div>
                    <h2>Traveler & Preferences<span class="text-primary"></span></h2>
                    <p class="mb-2 fw-medium d-flex align-items-center"><span class="text-bar"></span>Popular Destinations</p>
                </div>
                
            </div>
            <div class="row g-4">
                <div class="col-lg-6 col-md-6">
                    <div class="location-wrap location-wrap-two">
                        <a href="shimla-manali-5N-6D.php"><img src="assets/images/tour/1b.jpg" alt="Dial4trip"></a>
                        <div class="loc-name-top">
                            <h5 class="text-white mb-1">Shimla Manali </h5>
                            <span class="text-white">5N/6D</span>
                        </div>
                        <a href="shimla-manali-5N-6D.php" class="loc-view-bottom"><i class="isax isax-arrow-right-1"></i></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="location-wrap location-wrap-two">
                        <a href="exotic-shimla-10N-11D.php"><img src="assets/images/tour/2b.jpg" alt="Dial4trip"></a>
                        <div class="loc-name-top">
                            <h5 class="text-white mb-1">Exotic Shimla</h5>
                            <span class="text-white">10N/11D</span>
                        </div>
                        <a href="exotic-shimla-10N-11D.php" class="loc-view-bottom"><i class="isax isax-arrow-right-1"></i></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="location-wrap location-wrap-two">
                        <a href="exotic-shimla-manali-7N-8D.php"><img src="assets/images/tour/3b.jpg" alt="Dial4trip"></a>
                        <div class="loc-name-top">
                            <h5 class="text-white mb-1">Exotic Shimla Manali</h5>
                            <span class="text-white">7N/8D</span>
                        </div>
                        <a href="exotic-shimla-manali-7N-8D.php" class="loc-view-bottom"><i class="isax isax-arrow-right-1"></i></a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="location-wrap location-wrap-two">
                        <a href="spiti-4N-5D.php"><img src="assets/images/tour/4b.jpg" alt="Dial4trip"></a>
                        <div class="loc-name-top">
                            <h5 class="text-white mb-1">Spiti</h5>
                            <span class="text-white">4N/5D</span>
                        </div>
                        <a href="spiti-4N-5D.php" class="loc-view-bottom"><i class="isax isax-arrow-right-1"></i></a>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- /Travelers Section -->


    <!-- About Section -->
    <section class="section adavantages-sec bg-light-200">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <div>
                        <div class="section-right-img-two wow fadeInUp" data-wow-delay="1.5">
                            <img src="assets/images/about/1.webp" alt="Dial4trip">
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div>
                        <div class="section-header-six mb-4 wow fadeInUp" data-wow-delay="1.5">
                            
                            <h2 class="mb-2">Welcome to Dial4Trip</h2>
                            <p>Your dedicated travel partner based in the scenic town of Shimla, where we specialize in crafting bespoke holidays that are as unique as you are. Whether you're seeking a serene getaway in the mountains, an adrenaline-fueled adventure, or a luxurious retreat, we tailor every aspect of your trip to suit your time, budget, and mood.</p>
                        </div>
                        <div class="row g-2 mb-4">
                            <div class="col-md-6 col-6">
                                <span class="d-block mb-2">
                                    <i class="isax isax-tick-circle5 text-teal fs-24"></i>
                                </span>
                                <h6 class="mb-1">Convenient Locations</h6>
                                <p style="text-align:left;">Multiple pick-up and drop-off locations to suit your travel plans.</p>
                            </div>
                            <div class="col-md-6 col-6">
                                <span class="d-block mb-2">
                                    <i class="isax isax-tick-circle5 text-orange fs-24"></i>
                                </span>
                                <h6 class="mb-1">Customer-Centric Service</h6>
                                <p style="text-align:left;">Our team is always ready to assist you with any inquiries or needs.</p>
                            </div>
                        </div>
                        <a href="about-us.php" class="btn btn-dark d-inline-flex align-items-center">Read More<i class="isax isax-arrow-right-3 ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /About Section -->

    <!-- Providers Section -->
    <section class="section">
        <div class="container">
            <div class="providers-slider owl-carousel owl-dot-bottom">
                <div class="card">
                    <div class="card-body text-center">
                        <a href="javascript:void(0)" class="d-block mb-3"><img src="assets/images/icon/bottom1.png"
                                class="rounded-circle w-auto m-auto" alt="Dial4trip"></a>
                        <h5 class="mb-2"><a href="javascript:void(0)">Easy Booking</a></h5>
                        <div class="d-flex align-items-center seperate-dot justify-content-center">
                            <span>Seamless online reservations through user-friendly Platform</span>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body text-center">
                        <a href="javascript:void(0)" class="d-block mb-3"><img src="assets/images/icon/bottom2.png"
                                class="rounded-circle w-auto m-auto" alt="Dial4trip"></a>
                        <h5 class="mb-2"><a href="javascript:void(0)">Customizable Itineraries</a></h5>
                        <div class="d-flex align-items-center seperate-dot justify-content-center">
                            <span>Tailored travel plans to match your preferences and schedule</span>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body text-center">
                        <a href="javascript:void(0)" class="d-block mb-3"><img src="assets/images/icon/bottom3.png"
                                class="rounded-circle w-auto m-auto" alt="Dial4trip"></a>
                        <h5 class="mb-2"><a href="javascript:void(0)">24/7 Customer Support</a></h5>
                        <div class="d-flex align-items-center seperate-dot justify-content-center">
                            <span>Dedicated assistance for smooth travel experiences anytime</span>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body text-center">
                        <a href="javascript:void(0)" class="d-block mb-3"><img src="assets/images/icon/bottom4.png"
                                class="rounded-circle w-auto m-auto" alt="Dial4trip"></a>
                        <h5 class="mb-2"><a href="javascript:void(0)">Multi-Mode Connectivity</a></h5>
                        <div class="d-flex align-items-center seperate-dot justify-content-center">
                            <span>Access to flights, trains, buses, and rental services all in one place</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Providers Section -->

    <?php include("inc/footer.php"); ?>
</body>

</html>