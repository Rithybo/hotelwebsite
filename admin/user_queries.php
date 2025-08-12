<?php
require("inc/essentials.php");
require("inc/db_config.php");
adminLogin();

?>
 <?php 
    if (isset($_GET['seen']))
    {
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
    if (isset($_GET['del']))
    {
        $frm_data = filteration($_GET);
        if ($frm_data['del'] == 'all') {
            $q = "DELETE FROM `user_queries`";
            // $value = [$frm_data['del']];
            if (mysqli_query($conn,$q)) {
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
    <title>Admin Panel -User_Queries</title>
    <?php require('inc/title.php') ?>
</head>
<body class="bg-light">
    <?php require("inc/header.php") ?>
   
    <div class="container-fluid" id="main-content">
   
        <div class="row">
            <div class="col-lg-10 ms-auto p-4 overflow-hiden">
                <h3>USER_QUERIES</h3>
                <!-- Managerment Team section-->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="text-end mb-2 mt-4 left-4">
                        <a href='?seen=all' class="btn rounded-pill btn-dark shadow-none" href=""><i class="bi bi-check-all"></i> Mark all read</a>
                        <a href='?del=all' class="btn rounded-pill btn-danger shadow-none" href=""><i class="bi bi-archive"></i> Deleted all</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive-md" style="height: 250px; overflow-y:scroll ">
                            <table class="table table-hover border">
                                <thead class="sticky-top">
                                    <tr class="table-dark text-light">
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Subject</th>
                                        <th scope="col">Message</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $q = "SELECT * FROM `user_queries` ORDER BY sr_id Desc";
                                    $data = mysqli_query($conn, $q);
                                    // var_dump($row = mysqli_fetch_assoc($data));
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
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
<?php require("inc/script.php") ?>