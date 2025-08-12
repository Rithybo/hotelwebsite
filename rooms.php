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
    <h2 class="mt-5 mb-4 pt-4 fw-bold h-font text-center">OUR ROOMS</h2>
    <div class="h-line bg-dark"></div>
    <p class="text-center mt-3">
        Lorem ipsum dolor sit amet consectetur adipisicing elit.
        Voluptatem sapiente ducimus maxime, quibusdam doloremque </br> architecto numquam, quia sequi deserunt quasi odit sint aliquam harum ea impedit consequuntur totam unde eos.
    </p>
</div>
<div class="container">
    <div class="row">
        <div class="col-lg-3 col-md-12 mb-4 mb-lg-0 px-lg-0">
            <nav class="navbar navbar-expand-lg navbar-light bg-light rounded shadow">
                <div class="container-fluid flex-lg-column align-items-stretch">
                    <h4 class="mt-2">FILTERS</h4>
                    <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#filterDropdown" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon "></span>
                    </button>
                    <div class="collapse navbar-collapse mt-2 flex-column align-items-stretch" id="filterDropdown">
                        <div class="border bg-light p-3 rounded mb-3">
                            <h5 class="mb-3" style="font-size:15px">CHECK AVAILABILITY</h5>
                            <label class="form-label">Check-in</label>
                            <div class="mb-1">
                                <input type="date" class="form-control shadow-none mb-3">
                            </div>
                            <label class="form-label">Check-out</label>
                            <div class="mb-1">
                                <input type="date" class="form-control shadow-none">
                            </div>

                        </div>
                        <div class="border bg-light p-3 rounded mb-3">
                            <h5 class="mb-3" style="font-size:18px">FACILITIES</h5>
                            <div class="mb-2">
                                <input type="checkbox" name="f1" id="f1" class="form-check-input shadow-none me-1">
                                <label class="form-check-label" for="f1">Facilities one</label>
                            </div>
                            <div class="mb-2">
                                <input type="checkbox" name="f1" id="f2" class="form-check-input shadow-none me-1">
                                <label class="form-check-label" for="f2">Facilities Two</label>
                            </div>
                            <div class="mb-2">
                                <input type="checkbox" name="f1" id="f3" class="form-check-input shadow-none me-1">
                                <label class="form-check-label" for="f3">Facilities Three</label>
                            </div>
                        </div>
                        <div class="border bg-light p-3 rounded mb-3">
                            <h5 class="mb-3" style="font-size:15px">GUESTS</h5>
                            <div class="d-flex">
                                <div class="me-1">
                                    <label class="form-label">Adults</label>
                                    <div class="mb-1">
                                        <input type="number" class="form-control shadow-none mb-3">
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label">Children</label>
                                    <div class="mb-1">
                                        <input type="number" class="form-control shadow-none">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </nav>
        </div>
        <div class="col-lg-9 col-md-12 px-4">
            <div class="card mb-4 border-0 shadow">
                <div class="row g-0 p-3 align-items-center">
                    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                        <img src="images/room/1.png" class="img-fluid rounded">
                    </div>
                    <div class="col-md-5 px-0 px-lg-3 px-md-3">
                        <h5 class="mb-4">Simple Room Name</h5>
                        <div class="feature mb-4">
                            <h6 class="mb-2">Features</h6>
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
                            <h6 class="mb-2">Facilities</h6>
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
                        <div class="guests">
                            <h6 class="mb-2">Guests</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                5 Adults
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                4 Children
                            </span>
                        </div>
                    </div>
                    <div class="col-md-2 mt-4 text-center">
                        <h6 class="mb-3">$200 per night</h6>
                        <div class="mb-2 mx-2">
                            <a href="#" class="btn btn-ms custom-bg w-100 text-white shadow-none px-2 mb-2">Book Now</a>
                            <a href="#" class="btn btn-ms btn-outline-dark w-100 shadow-none">More details</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4 border-0 shadow">
                <div class="row g-0 p-3 align-items-center">
                    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                        <img src="images/room/1.png" class="img-fluid rounded">
                    </div>
                    <div class="col-md-5 px-0 px-lg-3 px-md-3">
                        <h5 class="mb-4">Simple Room Name</h5>
                        <div class="feature mb-4">
                            <h6 class="mb-2">Features</h6>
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
                            <h6 class="mb-2">Facilities</h6>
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
                        <div class="guests">
                            <h6 class="mb-2">Guests</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                5 Adults
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                4 Children
                            </span>
                        </div>
                    </div>
                    <div class="col-md-2 mt-4 text-center">
                        <h6 class="mb-3">$200 per night</h6>
                        <div class="mb-2 mx-2">
                            <a href="#" class="btn btn-ms custom-bg w-100 text-white shadow-none px-2 mb-2">Book Now</a>
                            <a href="#" class="btn btn-ms btn-outline-dark w-100 shadow-none">More details</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4 border-0 shadow">
                <div class="row g-0 p-3 align-items-center">
                    <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                        <img src="images/room/1.png" class="img-fluid rounded">
                    </div>
                    <div class="col-md-5 px-0 px-lg-3 px-md-3">
                        <h5 class="mb-4">Simple Room Name</h5>
                        <div class="feature mb-4">
                            <h6 class="mb-2">Features</h6>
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
                            <h6 class="mb-2">Facilities</h6>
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
                        <div class="guests">
                            <h6 class="mb-2">Guests</h6>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                5 Adults
                            </span>
                            <span class="badge rounded-pill bg-light text-dark text-wrap">
                                4 Children
                            </span>
                        </div>
                    </div>
                    <div class="col-md-2 mt-4 text-center">
                        <h6 class="mb-3">$200 per night</h6>
                        <div class="mb-2 mx-2">
                            <a href="#" class="btn btn-ms custom-bg w-100 text-white shadow-none px-2 mb-2">Book Now</a>
                            <a href="#" class="btn btn-ms btn-outline-dark w-100 shadow-none">More details</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once('inc/footer.php') ?>