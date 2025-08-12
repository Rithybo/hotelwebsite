<?php
require("inc/essentials.php");
adminLogin();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel -setting</title>
    <?php require('inc/title.php') ?>
</head>

<body class="bg-light">
    <?php require("inc/header.php") ?>
    <div class="container-fluid" id="main-content">
        <div class="row">
            <div class="col-lg-10 ms-auto p-4 overflow-hiden">
                <h3>SETTING</h3>
                <!-- General setting -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title m-0">General Setting</h5>
                            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#editModal">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                        </div>
                        <h6 class="card-subtitle mb-1 fw-bold">Site Title</h6>
                        <p class="card-text" id="site_title"></p>
                        <h6 class="card-subtitle mb-1 fw-bold">Site Title</h6>
                        <p class="card-text" id="site_about"></p>
                    </div>
                </div>
                <!-- Modal general setting-->
                <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="general_s_form">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="editModalLabel">General Setting</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <label for="">Site Title</label>
                                    <input type="text" name="site_title" id="site_title_inp" class="form-control shadow-none">
                                    <label for="">About us</label>
                                    <textarea name="site_about" id="site_about_inp" class="form-control shadow-none" rows="6"></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" onclick="document.getElementById('site_title_inp').value = general_data.site_title; document.getElementById('site_about_inp').value = general_data.site_about;" class="btn btn-secondary" data-bs-dismiss="modal">Cencel</button>
                                    <button type="button" onclick="submitGeneral()" class="btn custom-bg text-white">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- Shuotdown section  -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="card-title">Shutdown Website</h5>
                            <div class="form-check form-switch">
                                <form>
                                    <input onchange="upd_shutdown(this.value)" class="form-check-input" type="checkbox" id="shutdonw-toggle">
                                </form>
                            </div>
                        </div>
                        <p class="card-text">
                            No customers will be allowed to look hotel room, when Shutdown mode is turned on.
                        </p>
                    </div>
                </div>
                <!-- Contact_detail_section  -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title m-0">Contacts Settings</h5>
                            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#contactsModal">
                                <i class="bi bi-pencil-square"></i>Edit
                            </button>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-4">
                                    <h6 class="card-subtitle mb-1 fw-bold">Address</h6>
                                    <p class="card-text" id="address"></p>
                                </div>
                                <div class="mb-4">
                                    <h6 class="card-subtitle mb-1 fw-bold">Google Map</h6>
                                    <p class="card-text" id="gmap"></p>
                                </div>
                                <div class="mb-4">
                                    <h6 class="card-subtitle mb-1 fw-bold">Phone Number</h6>
                                    <p class="card-text" id="phone">
                                        <i class="bi bi-telephone-fill"></i>
                                        <span id="pn1"></span>
                                    </p>
                                    <p class="card-text" id="phone">
                                        <i class="bi bi-telephone-fill"></i>
                                        <span id="pn2"></span>
                                    </p>
                                </div>
                                <div class="mb-4">
                                    <h6 class="card-subtitle mb-1 fw-bold">E-mail</h6>
                                    <p class="card-text" id="email"></p>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-4">
                                    <h6 class="card-subtitle mb-1 fw-bold mb-4">Social Links</h6>
                                    <p class="card-text">
                                        <i class="bi bi-facebook me-1"></i>
                                        <span id="fb"></span>
                                    </p>
                                    <p class="card-text">
                                        <i class="bi bi-instagram me-1"></i>
                                        <span id="inst"></span>
                                    </p>
                                    <p class="card-text">
                                        <i class="bi bi-twitter me-1"></i>
                                        <span id="tw"></span>
                                    </p>

                                </div>
                                <div class="mb-4">
                                    <h6 class="card-subtitle mb-1 fw-bold mb-4">iFrame</h6>
                                    <iframe id="iframe" class="border p-2 w-100" loading='lazy'></iframe>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- Modal Contact settings -->
                <div class="modal modal-lg fade" id="contactsModal" tabindex="-1" aria-labelledby="contactsModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="contacts_s_form">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="contactsModalLabel">Contacts Setting</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="container_fluid">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-lable fw-bold">Address</label>
                                                    <input type="text" name="address" id="address_inp" class="form-control shadow-none">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-lable fw-bold">Google map Link</label>
                                                    <input type="text" name="gmap" id="gmap_inp" class="form-control shadow-none">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-lable fw-bold">Phone Number</label>
                                                    <div class="input-group mb-3">
                                                        <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                                        <input type="text" name="pn1" id="pn1_inp" class="form-control" placeholder="Phone">
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <div class="input-group mb-3">
                                                        <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                                        <input type="text" name="pn2" id="pn2_inp" class="form-control" placeholder="Phone">
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-lable fw-bold">Email</label>
                                                    <input type="email" name="email" id="email_inp" class="form-control shadow-none">
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-lable fw-bold">Socail Link</label>
                                                    <div class="input-group mb-3">
                                                        <span class="input-group-text"><i class="bi bi-facebook me-1"></i></span>
                                                        <input type="text" name="fb" id="fb_inp" class="form-control" placeholder="Facebook">
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <div class="input-group mb-3">
                                                        <span class="input-group-text"><i class="bi bi-instagram me-1"></i></span>
                                                        <input type="text" name="inst" id="inst_inp" class="form-control" placeholder="Instagram">
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <div class="input-group mb-3">
                                                        <span class="input-group-text"><i class="bi bi-twitter me-1"></i></span>
                                                        <input type="text" name="tw" id="tw_inp" class="form-control" placeholder="Twitter">
                                                    </div>
                                                </div>
                                                <label for="">iFrame</label>
                                                <input type="text" name="iframe" id="iframe_inp" class="form-control shadow-none">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" onclick="contacts_inp(contacts_data);" class="btn btn-secondary" data-bs-dismiss="modal">Cencel</button>
                                    <button type="submit" id="contacts_s_form" class="btn custom-bg text-white">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>


                <!-- Managerment Team Modal-->
                <!-- Managerment Team section-->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title mb-3">Management Teams</h5>
                            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#editManagerment">
                                <i class="bi bi-plus-square"></i> Add
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="editManagerment" tabindex="-1" aria-labelledby="editManagementLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="team_s_form">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="editManagementLabel">Add Team Member</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <label for="">Name</label>
                                    <input type="text" name="member_name" id="member_name_inp" class="form-control shadow-none">
                                    <label for="">Picture</label>
                                    <input type="file" name="memeber_picture" id="member_picture_inp" accept="[.jpg,.png,.webp,.jpeg]" class="form-control shadow-none">
                                </div>
                                <div class="modal-footer">
                                    <button type="button" onclick="document.getElementById('site_title_inp').value = general_data.site_title; document.getElementById('site_about_inp').value = general_data.site_about;" class="btn btn-secondary" data-bs-dismiss="modal">Cencel</button>
                                    <button type="submit" class="btn custom-bg text-white">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- get_images to show  -->
                <div class="row" id="team-data">
                </div>
                <!-- end get_images to show  -->
            </div>
        </div>
    </div>
</body>
</html>
<?php require("inc/script.php") ?>
<script src="script/setting.js"></script>

