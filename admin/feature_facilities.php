<?php
require("inc/essentials.php");
require("inc/db_config.php");
adminLogin();

?>
<?php
if (isset($_GET['seen'])) {
    $frm_data = filteration($_GET);
    if ($frm_data['seen'] == 'all') {
        $q = "UPDATE `user_queries` SET `seen` =? ";
        $value = [1];
        if (update($q, $value, 'i')) {
            alert('success', 'Marked all as read!');
        } else {
            alert('error', 'Operation Failed!');
        }
    } else {
        $q = "UPDATE `user_queries` SET `seen` =? WHERE sr_id=?";
        $value = [1, $frm_data['seen']];
        if (update($q, $value, 'ii')) {
            alert('success', 'Marked as read!');
        } else {
            alert('error', 'Operation Failed!');
        }
    }
}
if (isset($_GET['del'])) {
    $frm_data = filteration($_GET);
    if ($frm_data['del'] == 'all') {
        $q = "DELETE FROM `user_queries`";
        // $value = [$frm_data['del']];
        if (mysqli_query($conn, $q)) {
            alert('success', 'Deleted all Success!');
        } else {
            alert('error', 'Operation Failed!');
        }
    } else {
        $q = "DELETE FROM `user_queries` WHERE sr_id=?";
        $value = [$frm_data['del']];
        if (delete($q, $value, 'i')) {
            alert('success', 'Deleted Success!');
        } else {
            alert('error', 'Operation Failed!');
        }
    }
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel -Features</title>
    <?php require('inc/title.php') ?>
</head>

<body class="bg-light">
    <?php require("inc/header.php") ?>

    <div class="container-fluid" id="main-content">

        <div class="row">
            <div class="col-lg-10 ms-auto p-4 overflow-hiden">
                <h3>FEATURES & FACILITIES</h3>
                <!-- Managerment Team section-->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <h5 class="card-title mb-3">Add Features</h5>
                            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#feature-s">
                                <i class="bi bi-plus-square"></i> Add
                            </button>
                        </div>
                        <div class="table-responsive-md" style="height: 250px; overflow-y:scroll ">
                            <table class="table table-hover border">
                                <thead class="sticky-top">
                                    <tr class="table-dark text-light">
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="feature-data">
                                    <!-- <?php
                                    $q = "SELECT * FROM `user_queries` ORDER BY sr_id Desc";
                                    $data = mysqli_query($conn, $q);
                                    $i = 1;
                                    $date = date('Y:m:d');
                                    while ($row = mysqli_fetch_assoc($data)) {
                                        $seen = '';
                                        if ($row['seen'] != 1) {
                                            $seen = "<a href='?seen=$row[sr_id]' class='btn btn-sm rounded-pill btn-primary'>Mark as read</a>";
                                        }
                                        $seen .= "<a href='?del=$row[sr_id]' class='btn btn-sm rounded-pill btn-danger'>Deleted</a>";
                                        echo "
                                         <tr>
                                        <td>$i</td>
                                         <td>$row[name]</td>
                                        <td>$row[email]</td>
                                        <td>$row[subject]</td>
                                        <td>$row[message]</td>
                                        <td>$row[date]</td>
                                        <td>$seen</td>
                                        </tr>
                                        ";
                                        $i++;
                                    }
                                    ?> -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="feature-s" tabindex="-1" aria-labelledby="editManagementLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="feature_s_form">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="editManagementLabel">Add Features</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <label for="">Name</label>
                        <input type="text" name="feature_name" id="feature_name_inp" class="form-control shadow-none">
                        <!-- <label for="">Picture</label>
                        <input type="file" name="memeber_picture" id="member_picture_inp" accept="[.jpg,.png,.webp,.jpeg]" class="form-control shadow-none"> -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" onclick="document.getElementById('site_title_inp').value = general_data.site_title; document.getElementById('site_about_inp').value = general_data.site_about;" class="btn btn-secondary" data-bs-dismiss="modal">Cencel</button>
                        <button type="submit" class="btn custom-bg text-white">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?php require("inc/script.php") ?>
    <script>
        let feature_s_form = document.getElementById('feature_s_form');
        feature_s_form.addEventListener('submit', function(e) {
            e.preventDefault();
            add_features();
        });

        function add_features() {
            let data = new FormData();
            data.append('name', feature_s_form.elements['feature_name'].value);
            data.append('add_features', ''); // Appending the form action identifier
            let xhttp = new XMLHttpRequest(); // Create an XMLHttpRequest object
            xhttp.open("POST", "ajax/feature_facilitie_crud.php", true);
            // Define a callback function
            xhttp.onload = function() {
                var myModalEl = document.getElementById('feature-s');
                var modal = bootstrap.Modal.getInstance(myModalEl);
                modal.hide();
                if (this.responseText == 1) {
                    alert('success', 'New feature addes!');
                    feature_s_form.elements['feature_name'].value='';
                    get_contacts();
                } else {
                    alert('error', 'No changes made!');
                }
            }
            // Send a request
            xhttp.send("add_features");
        }
    </script>
</body>

</html>