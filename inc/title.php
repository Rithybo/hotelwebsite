<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>BSHOTEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="../css/common.css">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Merienda:wght@600&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<script>
    function setActive() {
                let navber = document.getElementById('nav-bar');
                if (!navber) return; // Exit if #nav-bar doesn't exist
                let a_tages = navber.getElementsByTagName('a'); // Select all <a> tags within #nav-bar
                let currentFile = new URL(document.location.href).pathname.split('/').pop();
                for (let i = 0; i < a_tages.length; i++) {
                        let file = new URL(a_tages[i].href).pathname.split('/').pop();
                        if (file === currentFile) {
                                a_tages[i].classList.add('active');
                        }

                }
        }
        document.addEventListener('DOMContentLoaded', setActive);
</script>