<?php require('inc/title.php') ?>

<body>
    <?php
    require('inc/header.php');
    ?>
    <!-- carousel -->
    <div class="container-fluid px-lg-4 mt-4">
        <div class="swiper swiper-container">
            <div class="swiper-wrapper">
                <?php
                // $carousal = false
                $carousel_q = selecAll('carousel');
                $hasData = false;
                while ($row = mysqli_fetch_assoc($carousel_q)) {
                    $hasData = true; // Set to true if there is at least one row
                    echo '<div class="swiper-slide">
                    <img src="../images/carousel/' . $row['image'] . '" class="w-100 d-block" />
                </div>';
                }
                 // Handle the case when there is no data
                if (!$hasData) {
                    echo '<div class="swiper-slide">
                <img src="../images/carousel/1.png" class="w-100 d-block" />
            </div>';
                    echo '<div class="swiper-slide">
                <img src="../images/carousel/2.png" class="w-100 d-block" />
            </div>';
                    echo '<div class="swiper-slide">
                <img src="../images/carousel/3.png" class="w-100 d-block" />
            </div>';
                    echo '<div class="swiper-slide">
                <img src="../images/carousel/1.png" class="w-100 d-block" />
            </div>';
                }
                ?>
                <?php

                ?>
            </div>
        </div>
    </div>
    <!-- carousel -->
    <!-- check availability form -->
    <div class="container avalableform">
        <div class="row">
            <div class="col-lg-12 p-4 shadow bg-white rounded">
                <h5 class="mb-4">Check Booking Availability</h5>
                <form>
                    <div class="row align-items-end">
                        <div class="col-lg-3 mb-3">
                            <label class="form-label" style="font-weight: 500px">Check In</label>
                            <input type="date" class="form-control shadow-none" />
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label class="form-label" style="font-weight: 500px">Check Out</label>
                            <input type="date" class="form-control shadow-none" />
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label class="form-label" style="font-weight: 500px">Adult</label>
                            <select class="form-select shadow-none">
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </div>
                        <div class="col-lg-2 mb-3">
                            <label class="form-label" style="font-weight: 500px">Children</label>
                            <select class="form-select shadow-none">
                                <option value="1">One</option>
                                <option value="2">Two</option>
                                <option value="3">Three</option>
                            </select>
                        </div>
                        <div class="col-lg-1 mb-lg-3 mt-2">
                            <button type="submit" class="btn text-white shadow-none custom-bg">
                                Submit
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--End check availability form -->
    <!--Our Room -->
    <h2 class="mt-5 mb-4 pt-4 fw-bold h-font text-center">OUR ROOMS</h2>
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 my-3">
                <div class="card shadow border-0" style="max-width: 350px; margin: auto">
                    <img src="../images/room/1.png" class="card-img-top" alt="..." />
                    <div class="card-body">
                        <h5>Simple Room Name</h5>
                        <h6 class="mb-4">$200 per night</h6>
                        <div class="feature mb-4">
                            <h6 class="mb-1">Features</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                2 Rooms
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                1 Bathroom
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                1 Balcony
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                3 Sofa
                            </span>
                        </div>
                        <div class="facilities mb-4">
                            <h6 class="mb-1">Facilities</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Wifi
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Television
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                AC
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Room heater
                            </span>
                        </div>
                        <div class="guests mb-4">
                            <h6 class="mb-1">Guests</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                5 Adults
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                4 Children
                            </span>
                        </div>
                        <div class="rating mb-3">
                            <h6 class="mb-1">Rating</h6>
                            <span class="badge rounded-pill bg-light">
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                            </span>
                        </div>
                        <div class="d-flex justify-content-evenly mb-2">
                            <a href="#" class="btn btn-ms custom-bg text-white shadow-none">Book Now</a>
                            <a href="#" class="btn btn-ms btn-outline-dark shadow-none">More details</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 my-3">
                <div class="card shadow border-0" style="max-width: 350px; margin: auto">
                    <img src="../images/room/1.png" class="card-img-top" alt="..." />
                    <div class="card-body">
                        <h5>Simple Room Name</h5>
                        <h6 class="mb-4">$200 per night</h6>
                        <div class="feature mb-4">
                            <h6 class="mb-1">Features</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                2 Rooms
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                1 Bathroom
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                1 Balcony
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                3 Sofa
                            </span>
                        </div>
                        <div class="facilities mb-4">
                            <h6 class="mb-1">Facilities</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Wifi
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Television
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                AC
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Room heater
                            </span>
                        </div>
                        <div class="guests mb-4">
                            <h6 class="mb-1">Guests</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                5 Adults
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                4 Children
                            </span>
                        </div>
                        <div class="rating mb-4">
                            <h6 class="mb-1">Rating</h6>
                            <span class="badge rounded-pill bg-light">
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                            </span>
                        </div>
                        <div class="d-flex justify-content-evenly mb-2">
                            <a href="#" class="btn btn-ms custom-bg text-white shadow-none">Book Now</a>
                            <a href="#" class="btn btn-ms btn-outline-dark shadow-none">More details</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 my-3">
                <div class="card shadow border-0" style="max-width: 350px; margin: auto">
                    <img src="../images/room/1.png" class="card-img-top" alt="..." />
                    <div class="card-body">
                        <h5>Simple Room Name</h5>
                        <h6 class="mb-4">$200 per night</h6>
                        <div class="feature mb-4">
                            <h6 class="mb-1">Features</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                2 Rooms
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                1 Bathroom
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                1 Balcony
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                3 Sofa
                            </span>
                        </div>
                        <div class="facilities mb-4">
                            <h6 class="mb-1">Facilities</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Wifi
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Television
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                AC
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                Room heater
                            </span>
                        </div>
                        <div class="guests mb-4">
                            <h6 class="mb-1">Guests</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                5 Adults
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                4 Children
                            </span>
                        </div>
                        <div class="rating mb-4">
                            <h6 class="mb-1">Rating</h6>
                            <span class="badge rounded-pill bg-light">
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                            </span>
                        </div>
                        <div class="d-flex justify-content-evenly mb-2">
                            <a href="#" class="btn btn-ms custom-bg text-white shadow-none">Book Now</a>
                            <a href="#" class="btn btn-ms btn-outline-dark shadow-none">More details</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12 text-center mt-5 mb-5">
            <a href="#" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Room>>>></a>
        </div>
    </div>
    <!--End Our Room -->
    <!--Our Facilities -->
    <h2 class="mt-5 mb-4 pt-4 fw-bold h-font text-center">OUR FACILITIES</h2>
    <div class="container">
        <div class="row d-flex justify-content-evenly px-5 px-lg-0 px-md-0">
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 ">
                <img src="../images/facility/wifi.svg" width="80px">
                <h5 class="mt-3">Wifi</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 ">
                <img src="../images/facility/wifi.svg" width="80px">
                <h5 class="mt-3">Wifi</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 ">
                <img src="../images/facility/wifi.svg" width="80px">
                <h5 class="mt-3">Wifi</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 ">
                <img src="../images/facility/wifi.svg" width="80px">
                <h5 class="mt-3">Wifi</h5>
            </div>
            <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 ">
                <img src="../images/facility/wifi.svg" width="80px">
                <h5 class="mt-3">Wifi</h5>
            </div>
        </div>
        <div class="col-lg-12 text-center mt-5 mb-5">
            <a href="#" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Facility>>>></a>
        </div>
    </div>
    <!--End Our Facilities -->
    <!--Our Testimonials -->
    <h2 class="mt-5 mb-4 pt-4 fw-bold h-font text-center">OUR TESTIMOMIALS</h2>
    <div class="container mt-5">
        <!-- Swiper -->
        <div class="swiper swipertestimonials">
            <div class="swiper-wrapper mb-5">
                <div class="swiper-slide bg-white p-4">
                    <div class="profile d-flex align-items-center">
                        <img src="../images/facility/star.svg" width="30px" />
                        <h6 class="m-0 ms-2">Random user1</h6>
                    </div>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Repellat nulla, eligendi
                        asperiores illo facere expedita ad libero ipsa voluptas tempora numquam
                        porro reiciendis similique debitis ut temporibus atque saepe doloremque?
                    </p>
                    <div class="rating mb-3">
                        <h6 class="mb-1">Rating</h6>
                        <span class="badge rounded-pill bg-light">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </span>
                    </div>
                </div>
                <div class="swiper-slide bg-white p-4">
                    <div class="profile d-flex align-items-center">
                        <img src="../images/facility/star.svg" width="30px" />
                        <h6 class="m-0 ms-2">Random user1</h6>
                    </div>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Repellat nulla, eligendi
                        asperiores illo facere expedita ad libero ipsa voluptas tempora numquam
                        porro reiciendis similique debitis ut temporibus atque saepe doloremque?
                    </p>
                    <div class="rating mb-3">
                        <h6 class="mb-1">Rating</h6>
                        <span class="badge rounded-pill bg-light">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </span>
                    </div>
                </div>
                <div class="swiper-slide bg-white p-4">
                    <div class="profile d-flex align-items-center">
                        <img src="../images/facility/star.svg" width="30px" />
                        <h6 class="m-0 ms-2">Random user1</h6>
                    </div>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Repellat nulla, eligendi
                        asperiores illo facere expedita ad libero ipsa voluptas tempora numquam
                        porro reiciendis similique debitis ut temporibus atque saepe doloremque?
                    </p>
                    <div class="rating mb-3">
                        <h6 class="mb-1">Rating</h6>
                        <span class="badge rounded-pill bg-light">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </span>
                    </div>
                </div>
                <div class="swiper-slide bg-white p-4">
                    <div class="profile d-flex align-items-center">
                        <img src="../images/facility/star.svg" width="30px" />
                        <h6 class="m-0 ms-2">Random user1</h6>
                    </div>
                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Repellat nulla, eligendi
                        asperiores illo facere expedita ad libero ipsa voluptas tempora numquam
                        porro reiciendis similique debitis ut temporibus atque saepe doloremque?
                    </p>
                    <div class="rating mb-3">
                        <h6 class="mb-1">Rating</h6>
                        <span class="badge rounded-pill bg-light">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
        <div class="col-lg-12 text-center mt-5 mb-5">
            <a href="#" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Testimonials>>>></a>
        </div>
    </div>
    <!--Reach us -->
    <h2 class="mt-5 mb-4 pt-4 fw-bold h-font text-center">OUR REACH US</h2>
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 p-4 mb-lg-0 mb-3 bg-white rounded">
                <iframe class="w-100 rounded" height="320"
                    src="<?php echo $contactUs_r['iframe'] ?>"
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="col-lg-4 col-md-4">
                <div class="bg-white p-4 rounded mb-4">
                    <h5>Call us</h5>
                    <?php if ($contactUs_r['pn1'] != '') {
                        echo '<a href="' . $contactUs_r["pn1"] . '" class="text-dark d-inline-block mb-2 text-decoration-none">
                        <i class="bi bi-telephone-fill"></i> ' . $contactUs_r["pn1"] . '</a>';
                    } ?>
                    <br>
                    <?php if ($contactUs_r['pn2'] != '') {
                        echo '<a href="' . $contactUs_r["pn2"] . '" class="text-dark d-inline-block mb-2 text-decoration-none">
                        <i class="bi bi-telephone-fill"></i> ' . $contactUs_r["pn2"] . '</a>';
                    } ?>

                </div>
                <div class="bg-white p-4 rounded mb-4">
                    <h5>Follow us</h5>
                    <?php if ($contactUs_r['tw'] != '') {
                        echo '<a href="' . $contactUs_r['tw'] . '" class="text-dark d-inline-block mb-2 text-decoration-none" target="_blank">
                        <span class="badge bg-light text-dark fs-6 p-2">
                            <i class="bi bi-twitter me-1"></i>Twitter
                        </span>
                    </a>';
                    } ?>
                    <br>
                    <?php if ($contactUs_r['fb'] != '') {
                        echo '<a href="' . $contactUs_r['fb'] . '" class="text-dark d-inline-block mb-2 text-decoration-none">
                        <span class="badge bg-light text-dark fs-6 p-2">
                            <i class="bi bi-facebook me-1"></i>Facebook
                        </span>
                    </a>';
                    } ?>
                    <br>
                    <?php if ($contactUs_r['inst'] != '') {
                        echo '<a href="' . $contactUs_r['inst'] . '" class="text-dark d-inline-block mb-2 text-decoration-none">
                        <span class="badge bg-light text-dark fs-6 p-2">
                            <i class="bi bi-instagram me-1"></i>Instagram
                        </span>
                    </a>';
                    } ?>

                    <br>

                </div>
            </div>

        </div>
    </div>
    <!--End Reach us -->
    <!--End Our Testimonials -->
    <?php require_once('inc/footer.php') ?>
</body>

</html>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    var swiper = new Swiper(".swiper-container", {
        spaceBetween: 30,
        effect: "fade",
        loop: true,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
        },
    });
    var swiper = new Swiper(".swipertestimonials", {
        effect: "coverflow",
        grabCursor: true,
        centeredSlides: true,
        slidesPerView: "auto",
        slidesPerView: "3",
        loop: true,
        coverflowEffect: {
            rotate: 50,
            stretch: 0,
            depth: 100,
            modifier: 1,
            slideShadows: false,
        },
        pagination: {
            el: ".swiper-pagination",
        },
        breakpoints: {
            320: {
                slidesPerView: 1,
            },
            640: {
                slidesPerView: 1,
            },
            768: {
                slidesPerView: 2,
            },
            1024: {
                slidesPerView: 3,
            }
        }
    });
</script>