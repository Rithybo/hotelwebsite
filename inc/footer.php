
<div class="container-fluid bg-white mt-5">
    <div class="row">
        <div class="col-lg-4 p-4">
            <h3 class="h-font fw-bold fs-3 mb-2">PS HOTEL</h3>
            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Commodi repudiandae
                qui illum dolorem consectetur corporis neque rerum, eius laborum enim dicta
                ut quam praesentium molestias cumque, autem tenetur tempora voluptatibus!
            </p>
        </div>
        <div class="col-lg-4 p-4">
            <h5 class="mb-3">Links</h5>
            <a href="index.php" class="d-inline-block mb-2 text-dark text-decoration-none">Home</a><br>
            <a href="rooms.php" class="d-inline-block mb-2 text-dark text-decoration-none">Rooms</a><br>
            <a href="facility.php" class="d-inline-block mb-2 text-dark text-decoration-none">Facilities</a><br>
            <a href="contactus.php" class="d-inline-block mb-2 text-dark text-decoration-none">Contact us</a><br>
            <a href="aboutus.php" class="d-inline-block mb-2 text-dark text-decoration-none">About</a>

        </div>
        <div class="col-lg-4 p-4">
            <h5 class="mb-3">Follow us</h5>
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
            } ?><br>
            <?php if ($contactUs_r['inst'] != '') {
                echo '<a href="' . $contactUs_r['inst'] . '" class="text-dark d-inline-block mb-2 text-decoration-none">
                        <span class="badge bg-light text-dark fs-6 p-2">
                            <i class="bi bi-instagram me-1"></i>Instagram
                        </span>
                    </a>';
            } ?><br>
        </div>
    </div>
</div>
<h6 class="text-center bg-dark text-white p-3 m-0">@Designd and deverloper by Rithy</h6><br>
