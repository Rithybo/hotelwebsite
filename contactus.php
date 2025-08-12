<?php require_once('inc/title.php') ?>
<?php require('inc/header.php'); ?>

<style>
    .pop:hover {
        border-top-color: var(--teal) !important;
        transform: scale(1.03);
        transition: all 0.3s;
    }
</style>
<div class="my-5 px-4">
    <h2 class="mt-5 mb-4 pt-4 fw-bold h-font text-center">OUR CONTACT US</h2>
    <div class="h-line bg-dark"></div>
    <p class="text-center mt-3">
        Lorem ipsum dolor sit amet consectetur adipisicing elit.
        Voluptatem sapiente ducimus maxime, quibusdam doloremque </br> architecto numquam, quia sequi deserunt quasi odit sint aliquam harum ea impedit consequuntur totam unde eos.
    </p>
</div>


<div class="container">
    <div class="row">
        <div class="col-lg-6 col-md-6 mb-5 px-4">
            <div class="bg-white rounded p-4 shadow">
                <iframe class="w-100 rounded mb-4" height="320"
                    src="<?php echo $contactUs_r['iframe'] ?>"
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                <h5>Address</h5>
                <a class="d-inline-block text-decoration-none text-dark " href="<?php echo $contactUs_r['iframe'] ?>" target="_blank">
                    <i class="bi bi-geo-alt"></i><?php echo $contactUs_r['address'] ?>
                </a>
                <h5 class="mt-4">Call Us</h5>
                <?php if ($contactUs_r['pn1'] != '') {
                    echo ' <a class="d-inline-block text-decoration-none text-dark " href="tel:' . $contactUs_r['pn1'] . '" target="_blank">
                            <i class="bi bi-telephone-fill"></i> ' . $contactUs_r['pn1'] . '
                            </a>';
                } ?>

                <br>
                <?php if ($contactUs_r['pn2'] != '') {
                    echo ' <a class="d-inline-block text-decoration-none text-dark " href="tel:' . $contactUs_r['pn2'] . '" target="_blank">
                            <i class="bi bi-telephone-fill"></i> ' . $contactUs_r['pn2'] . '
                            </a>';
                } ?>

                <h5 class="mt-4">Email</h5>
                <?php if ($contactUs_r['email'] != '') {
                    echo ' <a class="d-inline-block text-decoration-none text-dark " href="mailto:' . $contactUs_r['email'] . '" target="_blank">
                            <i class="bi bi-envelope"></i> ' . $contactUs_r['email'] . '
                            </a>';
                } ?>

                <h5 class="mt-4">Follow us</h5>
                <?php if ($contactUs_r['tw'] != '') {
                    echo ' <a href="' . $contactUs_r['tw'] . '" class="text-dark d-inline-block text-decoration-none me-2">
                    <i class="bi bi-twitter me-1"></i>
                </a>';
                } ?>
                <?php if ($contactUs_r['fb'] != '') {
                    echo ' <a href="' . $contactUs_r['fb'] . '" class="text-dark d-inline-block text-decoration-none me-2">
                    <i class="bi bi-facebook me-1"></i>
                </a>';
                } ?>
                <?php if ($contactUs_r['inst'] != '') {
                    echo ' <a href="' . $contactUs_r['inst'] . '" class="text-dark d-inline-block text-decoration-none me-2">
                    <i class="bi bi-instagram me-1"></i>
                </a>';
                } ?>
            </div>

        </div>
        <div class="col-lg-6 col-md-6 mb-5 px-4">
            <div class="bg-white rounded p-4">
                <form action="" method="POST">
                    <h5>Send Message</h5>
                    <div class="mt-3">
                        <label class="form-label fw-bold">Name</label>
                        <input name="name" required type="text" name="name" id="name" class="form-control shadow-none">
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-bold">Email</label>
                        <input name="email" required type="email" name="email" id="email" class="form-control shadow-none">
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-bold">Subject</label>
                        <input name="subject" required type="text" class="form-control shadow-none">
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-bold">Message</label>
                        <textarea name="message" required class="form-control shadow-none" rows="5" style="resize: none;"></textarea>
                    </div>
                    <button type="submit" name="send" class="btn text-white custom-bg mt-3">Send</button>
                </form>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
<?php
if (isset($_POST['send'])) {
    $frm_data = filteration($_POST);
    $q = "INSERT INTO `user_queries`(`name`, `email`, `subject`, `message`) VALUES (?,?,?,?)";
    $values = [$frm_data['name'], $frm_data['email'], $frm_data['subject'], $frm_data['message']];
    $res = insert($q, $values, 'ssss');
    // var_dump($res);
    // exit;
    if ($res == 1) {
        alert('success', 'Mail send!');
    } else {
        alert('error', 'Server Donw! Try again later');
    }
}
?>
<?php require_once('inc/footer.php') ?>
