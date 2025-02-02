<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.jqueryui.css">

<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">User Logs</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="#">
                        <i class="icon-home"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">User Logs</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">User Logs</a>
                </li>
            </ul>
        </div>
        <?php
        // echo '<pre>';
        // var_dump($_SESSION);
        // echo '</pre>';
        ?>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">User Activity Log</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="userLog" class="cell-border">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Activity</th>
                                    <th>Browser</th>
                                    <th>Hostname</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>User</th>
                                    <th>Activity</th>
                                    <th>Browser</th>
                                    <th>Hostname</th>
                                    <th>Date</th>
                                </tr>
                            </tfoot>
                            <tbody>
                                <?php
                                $query = "SELECT * FROM table_user_activity";
                                $query_run = mysqli_query($conn, $query);

                                if (mysqli_num_rows($query_run) > 0) {
                                    foreach ($query_run as $log) {
                                ?>
                                        <tr>
                                            <td><?= $log['email'] ?></td>
                                            <td><?= $log['activity'] ?></td>
                                            <td><?= $log['user_agent'] ?></td>
                                            <td><?= $log['hostname'] ?></td>
                                            <td><?= $log['activity_time'] ?></td>
                                        </tr>
                                <?php
                                    }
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

<?php
include 'layouts/footer.php';
include 'layouts/script.php';
?>