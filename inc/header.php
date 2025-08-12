<?php 
session_start();
  require('admin/inc/db_config.php');
  require('admin/inc/essentials.php');
$contact_q = "SELECT * FROM `contact_details` WHERE `sr_id`=?";
$values = [1];
$contactUs_r = mysqli_fetch_array(select($contact_q, $values, 'i'));
?>

<nav class="navbar navbar-expand-lg shadow p-3 mb-5" data-bs-theme="dark" id="nav-bar">
    <div class="container-fluid">
        <a class="navbar-brand text-primary h-font" href="/">BS HOTEL</a>
        <button class="navbar-toggler bg-secondary" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarColor01" aria-controls="navbarColor01" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse text-secondary" id="navbarColor01">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link text-secondary" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-secondary" href="rooms.php">Room</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-secondary" href="facility.php">Facilities</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-secondary" href="contactus.php">Contact us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-secondary" href="aboutus.php">About</a>
                </li>
            </ul>
            <form class="d-flex" role="search">
                <button type="button" class="btn btn-outline-dark me-lg-2 me-3" data-bs-toggle="modal"
                    data-bs-target="#loginModal">
                    Login
                </button>
                <button type="button" class="btn btn-outline-dark" data-bs-toggle="modal"
                    data-bs-target="#registerModal">
                    Register
                </button>
            </form>
        </div>
    </div>
</nav>
<!-- login -->
<div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 d-flex align-items-center">
                    <i class="bi bi-person-circle me-2 fs-3"></i>User Login
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" class="form-control shadow-none" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control shadow-none" />
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <button type="submit" class="btn btn-dark shadow-none">
                            Submit
                        </button>
                        <a href="javascript:void(0)" class="text-secondary text-decoration-none">Forgot
                            Password?</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- register -->
<div class="modal fade" id="registerModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 d-flex align-items-center" id="staticBackdropLabel">
                    <i class="bi bi-person-lines-fill me-2 fs-3"></i>User Register
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <span class="badge text-bg-light text-dark mb-3 text-wrap Lh-base">Note: Your details must match
                    with your ID (Aadhaar card,
                    passport)</span>
                <form>
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6 ps-0 mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control shadow-none" />
                            </div>
                            <div class="col-md-6 p-0 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control shadow-none" />
                            </div>
                            <div class="col-md-6 ps-0 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="number" class="form-control shadow-none" />
                            </div>
                            <div class="col-md-6 p-0 mb-3">
                                <label class="form-label">Picture</label>
                                <input type="file" class="form-control shadow-none" />
                            </div>
                            <div class="col-md-12 ps-0 mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control shadow-none" rows="1"></textarea>
                            </div>
                            <div class="col-md-6 ps-0 mb-3">
                                <label class="form-label">Pincode</label>
                                <input type="number" class="form-control shadow-none" />
                            </div>
                            <div class="col-md-6 ps-0 mb-3">
                                <label class="form-label">Date of birth</label>
                                <input type="date" class="form-control shadow-none" />
                            </div>
                            <div class="col-md-6 ps-0 mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control shadow-none" />
                            </div>
                            <div class="col-md-6 ps-0 mb-3">
                                <label class="form-label">Comfirm Password</label>
                                <input type="password" class="form-control shadow-none" />
                            </div>
                        </div>
                    </div>
                    <div class="text-center my-1">
                        <button type="submit" class="btn btn-dark">Register</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
