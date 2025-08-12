<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();


if (isset($_POST['add_features'])) {
    var_dump($_POST['add_features']);exit;
    $frm_data = filteration($_POST);
    $q = "INSERT INTO `features`(`name`) VALUES (?)";
    $values = [$frm_data['name']];
    $res = insert($q, $values, 's');
    echo $res;
}
if (isset($_POST['get_members'])) {
    $res = selecAll('team_details');

    while ($row = mysqli_fetch_assoc($res)) {

        echo '<div class="col-md-2 mb-3">
                <div class="card bg-dark text-white">
                    <img src="../images/about/' . $row['picture'] . '" class="card-img" alt="...">
                    <div class="card-img-overlay text-end">
                       <button type="button" onclick="rem_member(' . $row['sr_id'] . ')" class="btn btn-danger btn-sm shadow-none">
                       <i class="bi bi-trash"></i> Deletd
                       </button>
                    </div>
                    <p class="card-text text-center px-3 py-2">' . $row['name'] . '</p>
                </div>
                </div>';
    }
}
if (isset($_POST['rem_member'])) {

    $frm_data = filteration($_POST);

    $values = [$frm_data['rem_member']];

    $pre_q = "SELECT * FROM `team_details` WHERE `sr_id`=?";
    $res = select($pre_q, $values, 'i');
    $img = mysqli_fetch_assoc($res);
    if (deleteImages($img['picture'], ABOUT_FOLDER)) {
        $q = "DELETE FROM `team_details` WHERE `sr_id`=?";
        $res = delete($q, $values, 'i');
        echo $res;
    } else {
        echo 0;
    }
}
