

<?php
// require('admin/inc/pagefile.php');
// $PageFileHead = getPageFile($pageUrl);
//front end
// define('SITE_URL','http://10.0.1.144/bshotelwebsite/');
// define('ABOUT_IMG_PATH',SITE_URL.'images/about/');

//backend

define('UPLOAD_IMAGE_PATH', $_SERVER['DOCUMENT_ROOT'] . '/images/');
define('ABOUT_FOLDER', 'about/');
define('CARAOUSEL_FOLDER', 'carousel/');
function adminLogin()
{
    session_start();
    if (!(isset($_SESSION['adminLogin']) && $_SESSION['adminLogin'] == true)) {
        echo "<script>
        window.location.href='index.php';
        </script>
        ";
        exit;
    }
    // session_regenerate_id(true);
}
function redirect($url)
{
    echo "<script>
    window.location.href='$url';
    </script>
    ";
    exit;
}
function alert($type, $msg)
{
    $bs_class = ($type == "success") ? "alert-success" : "alert-danger";
    echo '<div class="alert ' . $bs_class . ' alert-dismissible fade show custom_alert" role="alert">
    <strong class="me-3">' . $msg . '</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
}
function uploadImages($image, $folder)
{
    $valid_mime = ['image/jpeg', 'image/png', 'image/webp'];
    $img_mime = $image['type'];
    error_log("Uploaded image MIME: " . $img_mime); // Log the MIME type
    if (!in_array($img_mime, $valid_mime)) {
        return 'inv_img';// invalid images mime or format
    } else if (($image['size'] / (1024 * 1024)) > 2) {
        return 'inv_size';//invalid size greater then 2mb
    } else {
        $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
        $rname = 'IMG_'.mt_rand(11111, 99999) . ".$ext";
        $img_path = UPLOAD_IMAGE_PATH . $folder . $rname;
        if (move_uploaded_file($image['tmp_name'], $img_path)) {
            return $rname;
        } else {
            return 'Upload_failed';
        }
    }
}

function deleteImages($image, $folder) {
   if(unlink(UPLOAD_IMAGE_PATH.$folder.$image)){
    return true;
   }else{
    return false;
   }
}
