<?php
require("inc/essentials.php");
adminLogin();
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel -carousel</title>
    <?php require('inc/title.php') ?>
</head>
<body class="bg-light">
    <?php require("inc/header.php") ?>
    <div class="container-fluid" id="main-content">
        <div class="row">
            <div class="col-lg-10 ms-auto p-4 overflow-hiden">
                <h3>CAROUSELS</h3>
                <!-- Managerment Team section-->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title mb-3">Management Carousels</h5>
                            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#editCarousel">
                                <i class="bi bi-plus-square"></i> Add
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="editCarousel" tabindex="-1" aria-labelledby="editManagementLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="team_s_form">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="editManagementLabel">Add Carousels</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <label for="">Picture</label>
                                    <input type="file" name="carousel_picture" id="caruosel_picture_inp" accept="[.jpg,.png,.webp,.jpeg]" class="form-control shadow-none">
                                </div>
                                <div class="modal-footer">
                                    <button type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Cencel</button>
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
<script src="script/carousel.js"></script>


