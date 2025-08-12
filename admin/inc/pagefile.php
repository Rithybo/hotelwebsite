<?php 
session_start();
function getPageFile($pageUrl){
    $pagefile="";
    switch ($pageUrl) {
        case 'footer':
            $pagefile="../footer.php";break;
        case 'about':
            $pagefile="../aboutus.php";break;
        default:
            # code...
            break;
    }
    return $pagefile;
}

?>
