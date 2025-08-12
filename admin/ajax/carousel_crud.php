<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();
if (isset($_POST['add_carousel'])) {
    $frm_data = filteration($_POST);
    $img_r = uploadImages($_FILES['picture'], CARAOUSEL_FOLDER);
    if ($img_r == 'inv_img') {
        echo 'inv_img';
    } else if ($img_r == 'inv_size') {
        echo 'inv_size';
    } else if ($img_r == 'Upload_failed') {
        echo $img_r;
    } else {
        $q = "INSERT INTO `carousel`(`image`) VALUES (?)";
        $values = [$img_r];
        $res = insert($q, $values, 's');
        echo $res;
    }
}
if (isset($_POST['get_carousel'])) {
    $res = selecAll('carousel');
    while ($row = mysqli_fetch_assoc($res)) {
        echo '<div class="col-md-4 mb-4">
                <div class="card bg-dark text-white">
                    <img src="../images/carousel/' . $row['image'] . '" class="card-img d-block w-100" alt="...">
                    <div class="card-img-overlay text-end">
                       <button type="button" onclick="rem_carousel(' . $row['sr_id'] . ')" class="btn btn-danger btn-sm shadow-none">
                       <i class="bi bi-trash"></i> Deletd
                       </button>
                    </div>
                 
                </div>
                </div>';
    }
}
if (isset($_POST['rem_carousel'])) {
    $frm_data = filteration($_POST);
    // var_dump($frm_data);exit;
    $values = [$frm_data['rem_carousel']];
    $pre_q = "SELECT * FROM `carousel` WHERE `sr_id`=?";
    $res = select($pre_q, $values, 'i');
    $img = mysqli_fetch_assoc($res);
    if (deleteImages($img['image'], CARAOUSEL_FOLDER)) {
        $q = "DELETE FROM `carousel` WHERE `sr_id`=?";
        $res = delete($q, $values, 'i');
        echo $res;
    } else {
        echo 0;
    }
}
