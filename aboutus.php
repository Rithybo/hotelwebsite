<?php require_once('inc/title.php') ?>
<?php require('inc/header.php'); ?>
<style>
    .box {
        border-top-color: var(--teal) !important;
    }
</style>
<div class="my-5 px-4">
    <h2 class="mt-5 mb-4 pt-4 fw-bold h-font text-center">OUR FACILITY</h2>
    <div class="h-line bg-dark"></div>
    <p class="text-center mt-3">
        Lorem ipsum dolor sit amet consectetur adipisicing elit.
        Voluptatem sapiente ducimus maxime, quibusdam doloremque </br> architecto numquam, quia sequi deserunt quasi odit sint aliquam harum ea impedit consequuntur totam unde eos.
    </p>
</div>
<div class="container">
    <div class="row justify-content-between align-items-center">
        <div class="col-lg-6 col-md-5 mb-4">
            <h3 class="mb-3">Lorem ipsum dolor sit</h3>
            <p class="mb-2 mt-2">Lorem ipsum dolor sit amet consectetur adipisicing elit. Adipisci, voluptates animi? Inventore soluta quo aperiam?</p>
        </div>
        <div class="col-lg-5 col-md-6 mb-4">
            <img src="images/about/about.jpg" class="w-100">
        </div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col-lg-3 col-md-6 mb-4 px-4 ">
            <div class="bg-white shodow rounded border-top border-4 p-4 text-center box">
                <img src="images/about/hotel.svg" width="70px">
                <h4 class="mt-3">100+ ROOMS</h4>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4 px-4 ">
            <div class="bg-white shodow rounded border-top border-4 p-4 text-center box">
                <img src="images/about/customers.svg" width="70px">
                <h4 class="mt-3">200+ CUSTOMERS</h4>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4 px-4 ">
            <div class="bg-white shodow rounded border-top border-4 p-4 text-center box">
                <img src="images/about/staff.svg" width="70px">
                <h4 class="mt-3">200+ STAFFS</h4>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4 px-4 ">
            <div class="bg-white shodow rounded border-top border-4 p-4 text-center box">
                <img src="images/about/rating.svg" width="70px">
                <h4 class="mt-3">150+ REVIEWS</h4>
            </div>
        </div>
    </div>
</div>

<div class="container px-4">
    <h2 class="mt-5 mb-4 pt-4 fw-bold h-font text-center">OUR MANAGEMENT</h2>

    <div class="swiper mySwiper">
        <div class="swiper-wrapper mb-5">
            <?php
            $aboutus_q = selecAll('team_details');
            while ($row = mysqli_fetch_assoc($aboutus_q)) {
                echo '<div class="swiper-slide bg-white text-center overflow-hidden rounded">
                <img src="images/about/' . $row['picture'] . '" class="w-100">
                <h5 class="mt-2">' . $row['name'] . '</h5>
            </div>';
            }
            ?>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</div>
<?php require_once('inc/footer.php') ?>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper(".mySwiper", {
        slidesPerView: 4,
        spaceBetween: 40,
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