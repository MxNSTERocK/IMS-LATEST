<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<!-- ////////////////////////////////////////// ADMIN ////////////////////////////////////////////////// -->
<?php if ($_SESSION['user_role'] == 'admin'): ?>
  <div class="wrapper">
    <div class="sidebar sidebar-style-2" data-background-color="dark">
      <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
          <a href="index.php" class="logo">
            <img src="assets/img/feu-logo.png" alt="navbar brand" class="navbar-brand" height="65" />
          </a>
          <div class="nav-toggle">
            <button class="btn btn-toggle toggle-sidebar">
              <i class="gg-menu-right"></i>
            </button>
            <button class="btn btn-toggle sidenav-toggler">
              <i class="gg-menu-left"></i>
            </button>
          </div>
          <button class="topbar-toggler more">
            <i class="gg-more-vertical-alt"></i>
          </button>
        </div>
        <!-- End Logo Header -->
      </div>
      <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
          <ul class="nav nav-secondary">
            <li class="nav-item">
              <a href="index.php">
                <i class="fas fa-home"></i>
                <p>Dashboard</p>
                <!-- <span class="badge badge-success">4</span> -->
              </a>
            </li>
            <li class="nav-section">
              <span class="sidebar-mini-icon">
                <i class="fa fa-ellipsis-h"></i>
              </span>
              <h4 class="text-section">Components</h4>
            </li>
            <li class="nav-item">
              <a data-bs-toggle="collapse" href="#base">
                <i class="fas fa-users"></i>
                <p>User</p>
                <span class="caret"></span>
              </a>
              <div class="collapse" id="base">
                <ul class="nav nav-collapse">
                  <li>
                    <a href="users.php">
                      <span class="sub-item">Users</span>
                    </a>
                  </li>
                  <li>
                    <a href="users-log.php">
                      <span class="sub-item">Users Logs</span>
                    </a>
                  </li>
                  <!-- <li>
                    <a href="">
                      <span class="sub-item">Other</span>
                    </a>
                  </li> -->
                </ul>
              </div>
            </li>
            <li class="nav-item active submenu">
              <a data-bs-toggle="collapse" href="#sidebarInventory">
                <i class="fas fa-th-list"></i>
                <p>Inventory Management</p>
                <span class="caret"></span>
              </a>
              <div class="collapse" id="sidebarInventory">
                <ul class="nav nav-collapse">
                  <li class="active">
                    <a href="its-inventory.php">
                      <span class="sub-item">Inventory</span>
                    </a>
                  </li>
                  <li>
                    <a href="requested_consumable.php">
                      <span class="sub-item">Consumables</span>
                    </a>
                  </li>
                  <li>
                    <a href="requested_peripheral.php">
                      <span class="sub-item">Peripherals</span>
                    </a>
                  </li>
                </ul>
              </div>
            </li>
            <li class="nav-item active submenu">
              <a data-bs-toggle="collapse" href="#sidebarRequest">
                <i class="fas fa-th-list"></i>
                <p>Request Management</p>
                <span class="caret"></span>
              </a>
              <div class="collapse" id="sidebarRequest">
                <ul class="nav nav-collapse">
                  <li class="active">
                    <a href="deploy.php">
                      <span class="sub-item">Deployment</span>
                    </a>
                  </li>
                  <li>
                    <a href="consumable.php">
                      <span class="sub-item">Consumable</span>
                    </a>
                  </li>
                  <li>
                    <a href="peripheral.php">
                      <span class="sub-item">Peripheral</span>
                    </a>
                  </li>
                  <hr>
                  <li>
                    <a href="pullout.php">
                      <span class="sub-item">Pullout</span>
                    </a>
                  </li>
                  <hr>
                  <!-- <li>
                    <a href="clearance.php">
                      <span class="sub-item">Clearance</span>
                    </a>
                  </li> -->
                </ul>
              </div>
            </li>
            <li class="nav-item">
              <a data-bs-toggle="collapse" href="#forms">
                <i class="fas fa-pen-square"></i>
                <p>Device History</p>
                <span class="caret"></span>
              </a>
              <div class="collapse" id="forms">
                <ul class="nav nav-collapse">
                  <li>
                    <a href="repair.php">
                      <span class="sub-item">Repair History</span>
                    </a>
                  </li>
                  <li>
                    <a href="disposable.php">
                      <span class="sub-item">Disposable History</span>
                    </a>
                  </li>
                </ul>
              </div>
            </li>

            <li class="nav-item">
              <a data-bs-toggle="collapse" href="#tables">
                <i class="fas fa-table"></i>
                <p>Category</p>
                <span class="caret"></span>
              </a>
              <div class="collapse" id="tables">
                <ul class="nav nav-collapse">
                  <li>
                    <a href="category.php">
                      <span class="sub-item">Category</span>
                    </a>
                  </li>
                  <!-- <li>
                    <a href="tables/datatables.html">
                      <span class="sub-item">Datatables</span>
                    </a>
                  </li> -->
                </ul>
              </div>
            </li>
            <!-- <li class="nav-item">
              <a data-bs-toggle="collapse" href="#maps">
                <i class="fas fa-map-marker-alt"></i>
                <p>Maps</p>
                <span class="caret"></span>
              </a>
              <div class="collapse" id="maps">
                <ul class="nav nav-collapse">
                  <li>
                    <a href="maps/googlemaps.html">
                      <span class="sub-item">Google Maps</span>
                    </a>
                  </li>
                  <li>
                    <a href="maps/jsvectormap.html">
                      <span class="sub-item">Jsvectormap</span>
                    </a>
                  </li>
                </ul>
              </div>
            </li>
            <li class="nav-item">
              <a data-bs-toggle="collapse" href="#charts">
                <i class="far fa-chart-bar"></i>
                <p>Charts</p>
                <span class="caret"></span>
              </a>
              <div class="collapse" id="charts">
                <ul class="nav nav-collapse">
                  <li>
                    <a href="charts/charts.html">
                      <span class="sub-item">Chart Js</span>
                    </a>
                  </li>
                  <li>
                    <a href="charts/sparkline.html">
                      <span class="sub-item">Sparkline</span>
                    </a>
                  </li>
                </ul>
              </div>
            </li>
            <li class="nav-item">
              <a href="widgets.html">
                <i class="fas fa-desktop"></i>
                <p>Widgets</p>
                <span class="badge badge-success">4</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="../../documentation/index.html">
                <i class="fas fa-file"></i>
                <p>Documentation</p>
                <span class="badge badge-secondary">1</span>
              </a>
            </li>
            <li class="nav-item">
              <a data-bs-toggle="collapse" href="#submenu">
                <i class="fas fa-bars"></i>
                <p>Menu Levels</p>
                <span class="caret"></span>
              </a>
              <div class="collapse" id="submenu">
                <ul class="nav nav-collapse">
                  <li>
                    <a data-bs-toggle="collapse" href="#subnav1">
                      <span class="sub-item">Level 1</span>
                      <span class="caret"></span>
                    </a>
                    <div class="collapse" id="subnav1">
                      <ul class="nav nav-collapse subnav">
                        <li>
                          <a href="#">
                            <span class="sub-item">Level 2</span>
                          </a>
                        </li>
                        <li>
                          <a href="#">
                            <span class="sub-item">Level 2</span>
                          </a>
                        </li>
                      </ul>
                    </div>
                  </li>
                  <li>
                    <a data-bs-toggle="collapse" href="#subnav2">
                      <span class="sub-item">Level 1</span>
                      <span class="caret"></span>
                    </a>
                    <div class="collapse" id="subnav2">
                      <ul class="nav nav-collapse subnav">
                        <li>
                          <a href="#">
                            <span class="sub-item">Level 2</span>
                          </a>
                        </li>
                      </ul>
                    </div>
                  </li>
                  <li>
                    <a href="#">
                      <span class="sub-item">Level 1</span>
                    </a>
                  </li>
                </ul>
              </div>
            </li> -->
          </ul>
        </div>
      </div>
    </div>

    <div class="main-panel">
      <div class="main-header">
        <div class="main-header-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="index.html" class="logo">
              <img src="assets/img/kaiadmin/logo_light.svg" alt="navbar brand" class="navbar-brand" height="20" />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <!-- Navbar Header -->
        <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
          <div class="container-fluid">
            <nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
              <div class="input-group">
                <div class="input-group-prepend">
                  <button type="submit" class="btn btn-search pe-1">
                    <i class="fa fa-search search-icon"></i>
                  </button>
                </div>
                <input type="text" placeholder="Search ..." class="form-control" />
              </div>
            </nav>

            <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
              <li class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false"
                  aria-haspopup="true">
                  <i class="fa fa-search"></i>
                </a>
                <ul class="dropdown-menu dropdown-search animated fadeIn">
                  <form class="navbar-left navbar-form nav-search">
                    <div class="input-group">
                      <input type="text" placeholder="Search ..." class="form-control" />
                    </div>
                  </form>
                </ul>
              </li>

              <!-- MESSAGES -->
              <li class="nav-item topbar-icon dropdown hidden-caret">
                <a class="nav-link dropdown-toggle" href="#" id="messageDropdown" role="button" data-bs-toggle="dropdown"
                  aria-haspopup="true" aria-expanded="false">
                  <i class="fa fa-envelope"></i>
                </a>
                <ul class="dropdown-menu messages-notif-box animated fadeIn" aria-labelledby="messageDropdown">
                  <li>
                    <div class="dropdown-title d-flex justify-content-between align-items-center">
                      Messages
                      <a href="#" class="small">Mark all as read</a>
                    </div>
                  </li>
                  <li>
                    <div class="message-notif-scroll scrollbar-outer">
                      <div class="notif-center">
                        <a href="#">
                          <div class="notif-img">
                            <img src="assets/img/jm_denis.jpg" alt="Img Profile" />
                          </div>
                          <div class="notif-content">
                            <span class="subject">Jimmy Denis</span>
                            <span class="block"> How are you ? </span>
                            <span class="time">5 minutes ago</span>
                          </div>
                        </a>
                        <a href="#">
                          <div class="notif-img">
                            <img src="assets/img/chadengle.jpg" alt="Img Profile" />
                          </div>
                          <div class="notif-content">
                            <span class="subject">Chad</span>
                            <span class="block"> Ok, Thanks ! </span>
                            <span class="time">12 minutes ago</span>
                          </div>
                        </a>
                        <a href="#">
                          <div class="notif-img">
                            <img src="assets/img/mlane.jpg" alt="Img Profile" />
                          </div>
                          <div class="notif-content">
                            <span class="subject">Jhon Doe</span>
                            <span class="block">
                              Ready for the meeting today...
                            </span>
                            <span class="time">12 minutes ago</span>
                          </div>
                        </a>
                        <a href="#">
                          <div class="notif-img">
                            <img src="assets/img/talha.jpg" alt="Img Profile" />
                          </div>
                          <div class="notif-content">
                            <span class="subject">Talha</span>
                            <span class="block"> Hi, Apa Kabar ? </span>
                            <span class="time">17 minutes ago</span>
                          </div>
                        </a>
                      </div>
                    </div>
                  </li>
                  <li>
                    <a class="see-all" href="javascript:void(0);">See all messages<i class="fa fa-angle-right"></i>
                    </a>
                  </li>
                </ul>
              </li>

              <?php
              $query = "SELECT COUNT(*) AS items_count FROM table_clearance WHERE is_pending = 'pending' ";
              $query_run = mysqli_query($conn, $query);

              if ($query_run) {
                $row = mysqli_fetch_assoc($query_run);
                $items_count = $row['items_count'];
              ?>

                <li class="nav-item topbar-icon dropdown hidden-caret">
                  <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-bell"></i>
                    <span class="notification"><?= $items_count ?></span>
                  </a>
                  <ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
                    <li>
                      <div class="dropdown-title">
                        You have <?= $items_count ?> new notifications
                      </div>
                    </li>

                  <?php
                }
                  ?>
                  <li>
                    <div class="notif-scroll scrollbar-outer">
                      <div class="notif-center">
                        <?php
                        $query = "SELECT * FROM table_clearance WHERE is_pending = 'pending'";
                        $query_run = mysqli_query($conn, $query);

                        if (mysqli_num_rows($query_run) > 0) {
                          foreach ($query_run as $req) {
                        ?>
                            <a href="#">
                              <div class="notif-icon notif-primary">
                                <i class="fas fa-desktop"></i>
                              </div>
                              <div class="notif-content">
                                <span class="block"><?= htmlspecialchars($req['its_device'], ENT_QUOTES, 'UTF-8') ?> </span>
                                <span class="time"><?= htmlspecialchars($req['serial'], ENT_QUOTES, 'UTF-8') ?></span>
                              </div>
                              <div class="notif-content ms-auto">
                                <button type="button" class="approveBtn btn btn-warning btn-sm"
                                  value="<?= htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                  data-status="approve">Approve</button>
                                <button type="button" class="disapproveBtn btn btn-info btn-sm"
                                  value="<?= htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                  data-status="disapprove">Disapprove</button>
                              </div>
                            </a>
                        <?php
                          }
                        }
                        ?>
                      </div>
                    </div>
                  </li>
                  <li>
                    <a class="see-all" href="javascript:void(0);">See all notifications<i class="fa fa-angle-right"></i>
                    </a>
                  </li>
                  </ul>
                </li>
                <li class="nav-item topbar-icon dropdown hidden-caret">
                  <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                    <i class="fas fa-layer-group"></i>
                  </a>
                  <div class="dropdown-menu quick-actions animated fadeIn">
                    <div class="quick-actions-header">
                      <span class="title mb-1">Quick Actions</span>
                      <span class="subtitle op-7">Shortcuts</span>
                    </div>
                    <div class="quick-actions-scroll scrollbar-outer">
                      <div class="quick-actions-items">
                        <div class="row m-0">
                          <a class="col-6 col-md-4 p-0" href="event.php">
                            <div class="quick-actions-item">
                              <div class="avatar-item bg-danger rounded-circle">
                                <i class="far fa-calendar-alt"></i>
                              </div>
                              <span class="text">Calendar</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="report.php">
                            <div class="quick-actions-item">
                              <div class="avatar-item bg-info rounded-circle">
                                <i class="fas fa-file-excel"></i>
                              </div>
                              <span class="text">Reports</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="gatepass_viewing.php">
                            <div class="quick-actions-item">
                              <div class="avatar-item bg-warning rounded-circle">
                                <i class="fas fa-map"></i>
                              </div>
                              <span class="text">Gatepass Viewing</span>
                            </div>
                          </a>
                          <!-- <?php if ($user_role == 'admin' or $user_role == 'its custodian'): ?> -->
                          <a class="col-6 col-md-4 p-0" href="import-export.php">
                            <div class="quick-actions-item">
                              <div class="avatar-item bg-success rounded-circle">
                                <i class="fas fa-envelope"></i>
                              </div>
                              <span class="text">Import and Export</span>
                            </div>
                          </a>

                        <?php else: ?>
                          <h2>General User Dashboard</h2>
                          <!-- General user content goes here -->
                          <p>Welcome to the user portal. Access your information here.</p>

                        <?php endif; ?>

                        <a class="col-6 col-md-4 p-0" href="clearance.php">
                          <div class="quick-actions-item">
                            <div class="avatar-item bg-secondary rounded-circle">
                              <i class="fas fa-credit-card"></i>
                            </div>
                            <span class="text">Clearance</span>
                          </div>
                        </a>
                        <a class="col-6 col-md-4 p-0" href="approval.php">
                          <div class="quick-actions-item">
                            <div class="avatar-item bg-primary rounded-circle">
                              <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <span class="text">Borrowed History</span>
                          </div>
                        </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>

                <li class="nav-item topbar-user dropdown hidden-caret">
                  <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                    <div class="avatar-sm">
                      <img src="assets/img/profile.jpg" alt="..." class="avatar-img rounded-circle" />
                    </div>
                    <span class="profile-username">
                      <span class="op-7">Hi,</span>
                      <span class="fw-bold"><?php echo "" . $_SESSION['firstname']; ?></span>
                    </span>
                  </a>
                  <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                      <li>
                        <div class="user-box">
                          <div class="avatar-lg">
                            <img src="assets/img/profile.jpg" alt="image profile" class="avatar-img rounded" />
                          </div>
                          <div class="u-text">
                            <h4><?php echo "" . $_SESSION['firstname']; ?></h4>
                            <p class="text-muted"><?php echo "" . $_SESSION['email']; ?></p>
                            <a href="profile.html" class="btn btn-xs btn-secondary btn-sm">View
                              Profile</a>
                          </div>
                        </div>
                      </li>
                      <li>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">My Profile</a>
                        <a class="dropdown-item" href="#">My Balance</a>
                        <a class="dropdown-item" href="#">Inbox</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="reset_password.php">Reset Password</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="javascript:void(0);" onclick="confirmLogout()">Logout</a>
                      </li>
                    </div>
                  </ul>
                </li>
            </ul>
          </div>
        </nav>
      </div>

      <!-- ////////////////////////////////////////// FTS CUSTODIAN ////////////////////////////////////////////////// -->

    <?php elseif ($_SESSION['user_role'] == 'fts custodian'): ?>

      <div class="wrapper">
        <div class="sidebar sidebar-style-2" data-background-color="dark">
          <div class="sidebar-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
              <a href="index.php" class="logo">
                <img src="assets/img/feu-logo.png" alt="navbar brand" class="navbar-brand" height="65" />
              </a>
              <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                  <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                  <i class="gg-menu-left"></i>
                </button>
              </div>
              <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
              </button>
            </div>
            <!-- End Logo Header -->
          </div>
          <div class="sidebar-wrapper scrollbar scrollbar-inner">
            <div class="sidebar-content">
              <ul class="nav nav-secondary">
                <li class="nav-item">
                  <a href="index.php">
                    <i class="fas fa-home"></i>
                    <p>Dashboard</p>
                    <!-- <span class="badge badge-success">4</span> -->
                  </a>
                </li>
                <li class="nav-section">
                  <span class="sidebar-mini-icon">
                    <i class="fa fa-ellipsis-h"></i>
                  </span>
                  <h4 class="text-section">Components</h4>
                </li>
                <li class="nav-item active submenu">
                  <a data-bs-toggle="collapse" href="#sidebarInventory">
                    <i class="fas fa-th-list"></i>
                    <p>Inventory Management</p>
                    <span class="caret"></span>
                  </a>
                  <div class="collapse" id="sidebarInventory">
                    <ul class="nav nav-collapse">
                      <li class="active">
                        <a href="its-inventory.php">
                          <span class="sub-item">Inventory</span>
                        </a>
                      </li>
                      <!-- <li>
                        <a href="peripherals-consumable.php">
                          <span class="sub-item">Consumable & Peripheral</span>
                        </a>
                      </li> -->
                    </ul>
                  </div>
                </li>
                <!-- <li class="nav-item active submenu">
                  <a data-bs-toggle="collapse" href="#sidebarRequest">
                    <i class="fas fa-th-list"></i>
                    <p>Request Management</p>
                    <span class="caret"></span>
                  </a>
                  <div class="collapse" id="sidebarRequest">
                    <ul class="nav nav-collapse">
                      <li class="active">
                        <a href="request.php">
                          <span class="sub-item">Request</span>
                        </a>
                      </li>
                      <li>
                        <a href="request-bulk.php">
                          <span class="sub-item">Consumable</span>
                        </a>
                      </li>
                      <li>
                        <a href="clearance.php">
                          <span class="sub-item">Clearance</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li> -->
                <!-- <li class="nav-item">
                  <a data-bs-toggle="collapse" href="#forms">
                    <i class="fas fa-pen-square"></i>
                    <p>Device History</p>
                    <span class="caret"></span>
                  </a>
                  <div class="collapse" id="forms">
                    <ul class="nav nav-collapse">
                      <li>
                        <a href="repair.php">
                          <span class="sub-item">Repair History</span>
                        </a>
                      </li>
                      <li>
                        <a href="disposable.php">
                          <span class="sub-item">Disposable History</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li> -->

                <li class="nav-item">
                  <a data-bs-toggle="collapse" href="#tables">
                    <i class="fas fa-table"></i>
                    <p>Category</p>
                    <span class="caret"></span>
                  </a>
                  <div class="collapse" id="tables">
                    <ul class="nav nav-collapse">
                      <li>
                        <a href="category.php">
                          <span class="sub-item">Category</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <div class="main-panel">
          <div class="main-header">
            <div class="main-header-logo">
              <!-- Logo Header -->
              <div class="logo-header" data-background-color="dark">
                <a href="index.html" class="logo">
                  <img src="assets/img/kaiadmin/logo_light.svg" alt="navbar brand" class="navbar-brand" height="20" />
                </a>
                <div class="nav-toggle">
                  <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                  </button>
                  <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                  </button>
                </div>
                <button class="topbar-toggler more">
                  <i class="gg-more-vertical-alt"></i>
                </button>
              </div>
              <!-- End Logo Header -->
            </div>
            <!-- Navbar Header -->
            <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
              <div class="container-fluid">
                <nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <button type="submit" class="btn btn-search pe-1">
                        <i class="fa fa-search search-icon"></i>
                      </button>
                    </div>
                    <input type="text" placeholder="Search ..." class="form-control" />
                  </div>
                </nav>

                <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                  <li class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false"
                      aria-haspopup="true">
                      <i class="fa fa-search"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-search animated fadeIn">
                      <form class="navbar-left navbar-form nav-search">
                        <div class="input-group">
                          <input type="text" placeholder="Search ..." class="form-control" />
                        </div>
                      </form>
                    </ul>
                  </li>

                  <!-- MESSAGES -->
                  <li class="nav-item topbar-icon dropdown hidden-caret">
                    <a class="nav-link dropdown-toggle" href="#" id="messageDropdown" role="button" data-bs-toggle="dropdown"
                      aria-haspopup="true" aria-expanded="false">
                      <i class="fa fa-envelope"></i>
                    </a>
                    <ul class="dropdown-menu messages-notif-box animated fadeIn" aria-labelledby="messageDropdown">
                      <li>
                        <div class="dropdown-title d-flex justify-content-between align-items-center">
                          Messages
                          <a href="#" class="small">Mark all as read</a>
                        </div>
                      </li>
                      <li>
                        <div class="message-notif-scroll scrollbar-outer">
                          <div class="notif-center">
                            <a href="#">
                              <div class="notif-img">
                                <img src="assets/img/jm_denis.jpg" alt="Img Profile" />
                              </div>
                              <div class="notif-content">
                                <span class="subject">Jimmy Denis</span>
                                <span class="block"> How are you ? </span>
                                <span class="time">5 minutes ago</span>
                              </div>
                            </a>
                            <a href="#">
                              <div class="notif-img">
                                <img src="assets/img/chadengle.jpg" alt="Img Profile" />
                              </div>
                              <div class="notif-content">
                                <span class="subject">Chad</span>
                                <span class="block"> Ok, Thanks ! </span>
                                <span class="time">12 minutes ago</span>
                              </div>
                            </a>
                            <a href="#">
                              <div class="notif-img">
                                <img src="assets/img/mlane.jpg" alt="Img Profile" />
                              </div>
                              <div class="notif-content">
                                <span class="subject">Jhon Doe</span>
                                <span class="block">
                                  Ready for the meeting today...
                                </span>
                                <span class="time">12 minutes ago</span>
                              </div>
                            </a>
                            <a href="#">
                              <div class="notif-img">
                                <img src="assets/img/talha.jpg" alt="Img Profile" />
                              </div>
                              <div class="notif-content">
                                <span class="subject">Talha</span>
                                <span class="block"> Hi, Apa Kabar ? </span>
                                <span class="time">17 minutes ago</span>
                              </div>
                            </a>
                          </div>
                        </div>
                      </li>
                      <li>
                        <a class="see-all" href="javascript:void(0);">See all messages<i class="fa fa-angle-right"></i>
                        </a>
                      </li>
                    </ul>
                  </li>

                  <?php
                  $query = "SELECT COUNT(*) AS items_count FROM table_clearance WHERE is_pending = 'pending' ";
                  $query_run = mysqli_query($conn, $query);

                  if ($query_run) {
                    $row = mysqli_fetch_assoc($query_run);
                    $items_count = $row['items_count'];
                  ?>

                    <li class="nav-item topbar-icon dropdown hidden-caret">
                      <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-bell"></i>
                        <span class="notification"><?= $items_count ?></span>
                      </a>
                      <ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
                        <li>
                          <div class="dropdown-title">
                            You have <?= $items_count ?> new notifications
                          </div>
                        </li>

                      <?php
                    }
                      ?>
                      <li>
                        <div class="notif-scroll scrollbar-outer">
                          <div class="notif-center">
                            <?php
                            $query = "SELECT * FROM table_clearance WHERE is_pending = 'pending'";
                            $query_run = mysqli_query($conn, $query);

                            if (mysqli_num_rows($query_run) > 0) {
                              foreach ($query_run as $req) {
                            ?>
                                <a href="#">
                                  <div class="notif-icon notif-primary">
                                    <i class="fas fa-desktop"></i>
                                  </div>
                                  <div class="notif-content">
                                    <span class="block"><?= htmlspecialchars($req['its_device'], ENT_QUOTES, 'UTF-8') ?> </span>
                                    <span class="time"><?= htmlspecialchars($req['serial'], ENT_QUOTES, 'UTF-8') ?></span>
                                  </div>
                                  <div class="notif-content ms-auto">
                                    <button type="button" class="approveBtn btn btn-warning btn-sm"
                                      value="<?= htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                      data-status="approve">Approve</button>
                                    <button type="button" class="disapproveBtn btn btn-info btn-sm"
                                      value="<?= htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                      data-status="disapprove">Disapprove</button>
                                  </div>
                                </a>
                            <?php
                              }
                            }
                            ?>
                          </div>
                        </div>
                      </li>
                      <li>
                        <a class="see-all" href="javascript:void(0);">See all notifications<i class="fa fa-angle-right"></i>
                        </a>
                      </li>
                      </ul>
                    </li>
                    <li class="nav-item topbar-icon dropdown hidden-caret">
                      <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                        <i class="fas fa-layer-group"></i>
                      </a>
                      <div class="dropdown-menu quick-actions animated fadeIn">
                        <div class="quick-actions-header">
                          <span class="title mb-1">Quick Actions</span>
                          <span class="subtitle op-7">Shortcuts</span>
                        </div>
                        <div class="quick-actions-scroll scrollbar-outer">
                          <div class="quick-actions-items">
                            <div class="row m-0">
                              <a class="col-6 col-md-4 p-0" href="event.php">
                                <div class="quick-actions-item">
                                  <div class="avatar-item bg-danger rounded-circle">
                                    <i class="far fa-calendar-alt"></i>
                                  </div>
                                  <span class="text">Calendar</span>
                                </div>
                              </a>
                              <a class="col-6 col-md-4 p-0" href="report.php">
                                <div class="quick-actions-item">
                                  <div class="avatar-item bg-info rounded-circle">
                                    <i class="fas fa-file-excel"></i>
                                  </div>
                                  <span class="text">Reports</span>
                                </div>
                              </a>
                              <a class="col-6 col-md-4 p-0" href="gatepass_viewing.php">
                                <div class="quick-actions-item">
                                  <div class="avatar-item bg-warning rounded-circle">
                                    <i class="fas fa-map"></i>
                                  </div>
                                  <span class="text">Gatepass Viewing</span>
                                </div>
                              </a>

                              <a class="col-6 col-md-4 p-0" href="import-export.php">
                                <div class="quick-actions-item">
                                  <div class="avatar-item bg-success rounded-circle">
                                    <i class="fas fa-envelope"></i>
                                  </div>
                                  <span class="text">Import and Export</span>
                                </div>
                              </a>

                              <a class="col-6 col-md-4 p-0" href="clearance.php">
                                <div class="quick-actions-item">
                                  <div class="avatar-item bg-secondary rounded-circle">
                                    <i class="fas fa-credit-card"></i>
                                  </div>
                                  <span class="text">Clearance</span>
                                </div>
                              </a>
                              <a class="col-6 col-md-4 p-0" href="approval.php">
                                <div class="quick-actions-item">
                                  <div class="avatar-item bg-primary rounded-circle">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                  </div>
                                  <span class="text">Borrowed History</span>
                                </div>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </li>

                    <li class="nav-item topbar-user dropdown hidden-caret">
                      <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                        <div class="avatar-sm">
                          <img src="assets/img/profile.jpg" alt="..." class="avatar-img rounded-circle" />
                        </div>
                        <span class="profile-username">
                          <span class="op-7">Hi,</span>
                          <span class="fw-bold"><?php echo "" . $_SESSION['firstname']; ?></span>
                        </span>
                      </a>
                      <ul class="dropdown-menu dropdown-user animated fadeIn">
                        <div class="dropdown-user-scroll scrollbar-outer">
                          <li>
                            <div class="user-box">
                              <div class="avatar-lg">
                                <img src="assets/img/profile.jpg" alt="image profile" class="avatar-img rounded" />
                              </div>
                              <div class="u-text">
                                <h4><?php echo "" . $_SESSION['firstname']; ?></h4>
                                <p class="text-muted"><?php echo "" . $_SESSION['email']; ?></p>
                                <a href="profile.html" class="btn btn-xs btn-secondary btn-sm">View
                                  Profile</a>
                              </div>
                            </div>
                          </li>
                          <li>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#">My Profile</a>
                            <a class="dropdown-item" href="#">My Balance</a>
                            <a class="dropdown-item" href="#">Inbox</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="reset_password.php">Reset Password</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="javascript:void(0);" onclick="confirmLogout()">Logout</a>
                          </li>
                        </div>
                      </ul>
                    </li>
                </ul>
              </div>
            </nav>
          </div>

          <!-- ///////////////////////////////////////////// ITS CUSTODIAN /////////////////////////////////////////////-->


        <?php elseif ($_SESSION['user_role'] == 'its custodian'): ?>


          <!-- ////////////////////////////////////////// FTS CUSTODIAN ////////////////////////////////////////////////// -->

        <?php elseif ($_SESSION['user_role'] == 'fts custodian'): ?>







          <!-- ////////////////////////////////////////// EAO CUSTODIAN ////////////////////////////////////////////////// -->

        <?php elseif ($_SESSION['user_role'] == 'eao custodian'): ?>



          <!-- ////////////////////////////////////////// HRM CUSTODIAN ////////////////////////////////////////////////// -->





        <?php elseif ($_SESSION['user_role'] == 'hrm custodian'): ?>



          <!-- ////////////////////////////////////////// NURSING CUSTODIAN ////////////////////////////////////////////////// -->

        <?php elseif ($_SESSION['user_role'] == 'nursing custodian'): ?>



          <!-- ////////////////////////////////////////// DEANS CUSTODIAN ////////////////////////////////////////////////// -->

        <?php elseif ($_SESSION['user_role'] == 'deans custodian'): ?>



          <!-- ////////////////////////////////////////// PROPERTY CUSTODIAN ////////////////////////////////////////////////// -->

        <?php elseif ($_SESSION['user_role'] == 'property custodian'): ?>

          <div class="wrapper">
            <!-- Sidebar -->
            <div class="sidebar sidebar-style-2" data-background-color="dark">
              <div class="sidebar-logo">
                <!-- Logo Header -->
                <div class="logo-header" data-background-color="dark">
                  <a href="index.php" class="logo">
                    <img src="assets/img/feu-logo.png" alt="navbar brand" class="navbar-brand" height="65" />
                  </a>
                  <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar">
                      <i class="gg-menu-right"></i>
                    </button>
                    <button class="btn btn-toggle sidenav-toggler">
                      <i class="gg-menu-left"></i>
                    </button>
                  </div>
                  <button class="topbar-toggler more">
                    <i class="gg-more-vertical-alt"></i>
                  </button>
                </div>
                <!-- End Logo Header -->
              </div>
              <div class="sidebar-wrapper scrollbar scrollbar-inner">
                <div class="sidebar-content">
                  <ul class="nav nav-secondary">
                    <li class="nav-item">
                      <a href="index.php">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                        <!-- <span class="badge badge-success">4</span> -->
                      </a>
                    </li>
                    <li class="nav-section">
                      <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                      </span>
                      <h4 class="text-section">Components</h4>
                    </li>
                    <li class="nav-item active submenu">
                      <a data-bs-toggle="collapse" href="#sidebarInventory">
                        <i class="fas fa-th-list"></i>
                        <p>Inventory Management</p>
                        <span class="caret"></span>
                      </a>
                      <div class="collapse" id="sidebarInventory">
                        <ul class="nav nav-collapse">
                          <li class="active">
                            <a href="its-inventory.php">
                              <span class="sub-item">Inventory</span>
                            </a>
                          </li>
                        </ul>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
            <!-- End Sidebar -->

            <div class="main-panel">
              <div class="main-header">
                <div class="main-header-logo">
                  <!-- Logo Header -->
                  <div class="logo-header" data-background-color="dark">
                    <a href="index.html" class="logo">
                      <img src="assets/img/kaiadmin/logo_light.svg" alt="navbar brand" class="navbar-brand" height="20" />
                    </a>
                    <div class="nav-toggle">
                      <button class="btn btn-toggle toggle-sidebar">
                        <i class="gg-menu-right"></i>
                      </button>
                      <button class="btn btn-toggle sidenav-toggler">
                        <i class="gg-menu-left"></i>
                      </button>
                    </div>
                    <button class="topbar-toggler more">
                      <i class="gg-more-vertical-alt"></i>
                    </button>
                  </div>
                  <!-- End Logo Header -->
                </div>
                <!-- Navbar Header -->
                <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
                  <div class="container-fluid">
                    <nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <button type="submit" class="btn btn-search pe-1">
                            <i class="fa fa-search search-icon"></i>
                          </button>
                        </div>
                        <input type="text" placeholder="Search ..." class="form-control" />
                      </div>
                    </nav>

                    <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                      <li class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false"
                          aria-haspopup="true">
                          <i class="fa fa-search"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-search animated fadeIn">
                          <form class="navbar-left navbar-form nav-search">
                            <div class="input-group">
                              <input type="text" placeholder="Search ..." class="form-control" />
                            </div>
                          </form>
                        </ul>
                      </li>

                      <!-- MESSAGES -->
                      <li class="nav-item topbar-icon dropdown hidden-caret">
                        <a class="nav-link dropdown-toggle" href="#" id="messageDropdown" role="button" data-bs-toggle="dropdown"
                          aria-haspopup="true" aria-expanded="false">
                          <i class="fa fa-envelope"></i>
                        </a>
                        <ul class="dropdown-menu messages-notif-box animated fadeIn" aria-labelledby="messageDropdown">
                          <li>
                            <div class="dropdown-title d-flex justify-content-between align-items-center">
                              Messages
                              <a href="#" class="small">Mark all as read</a>
                            </div>
                          </li>
                          <li>
                            <div class="message-notif-scroll scrollbar-outer">
                              <div class="notif-center">
                                <a href="#">
                                  <div class="notif-img">
                                    <img src="assets/img/jm_denis.jpg" alt="Img Profile" />
                                  </div>
                                  <div class="notif-content">
                                    <span class="subject">Jimmy Denis</span>
                                    <span class="block"> How are you ? </span>
                                    <span class="time">5 minutes ago</span>
                                  </div>
                                </a>
                                <a href="#">
                                  <div class="notif-img">
                                    <img src="assets/img/chadengle.jpg" alt="Img Profile" />
                                  </div>
                                  <div class="notif-content">
                                    <span class="subject">Chad</span>
                                    <span class="block"> Ok, Thanks ! </span>
                                    <span class="time">12 minutes ago</span>
                                  </div>
                                </a>
                                <a href="#">
                                  <div class="notif-img">
                                    <img src="assets/img/mlane.jpg" alt="Img Profile" />
                                  </div>
                                  <div class="notif-content">
                                    <span class="subject">Jhon Doe</span>
                                    <span class="block">
                                      Ready for the meeting today...
                                    </span>
                                    <span class="time">12 minutes ago</span>
                                  </div>
                                </a>
                                <a href="#">
                                  <div class="notif-img">
                                    <img src="assets/img/talha.jpg" alt="Img Profile" />
                                  </div>
                                  <div class="notif-content">
                                    <span class="subject">Talha</span>
                                    <span class="block"> Hi, Apa Kabar ? </span>
                                    <span class="time">17 minutes ago</span>
                                  </div>
                                </a>
                              </div>
                            </div>
                          </li>
                          <li>
                            <a class="see-all" href="javascript:void(0);">See all messages<i class="fa fa-angle-right"></i>
                            </a>
                          </li>
                        </ul>
                      </li>

                      <?php
                      $query = "SELECT COUNT(*) AS items_count FROM table_clearance WHERE approval_status = 'approved' ";
                      $query_run = mysqli_query($conn, $query);

                      if ($query_run) {
                        $row = mysqli_fetch_assoc($query_run);
                        $items_count = $row['items_count'];
                      ?>

                        <li class="nav-item topbar-icon dropdown hidden-caret">
                          <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            <i class="fa fa-bell"></i>
                            <span class="notification"><?= $items_count ?></span>
                          </a>
                          <ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
                            <li>
                              <div class="dropdown-title">
                                You have <?= $items_count ?> new notifications
                              </div>
                            </li>

                          <?php
                        }
                          ?>
                          <li>
                            <div class="notif-scroll scrollbar-outer">
                              <div class="notif-center">
                                <?php
                                $query = "SELECT * FROM table_clearance WHERE is_pending = 'pending'";
                                $query_run = mysqli_query($conn, $query);

                                if (mysqli_num_rows($query_run) > 0) {
                                  foreach ($query_run as $req) {
                                ?>
                                    <a href="#">
                                      <div class="notif-icon notif-primary">
                                        <i class="fas fa-desktop"></i>
                                      </div>
                                      <div class="notif-content">
                                        <span class="block"><?= htmlspecialchars($req['its_device'], ENT_QUOTES, 'UTF-8') ?> </span>
                                        <span class="time"><?= htmlspecialchars($req['serial'], ENT_QUOTES, 'UTF-8') ?></span>
                                      </div>
                                      <div class="notif-content ms-auto">
                                        <button type="button" class="approveBtn btn btn-warning btn-sm"
                                          value="<?= htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                          data-status="approve">Approve</button>
                                        <button type="button" class="disapproveBtn btn btn-info btn-sm"
                                          value="<?= htmlspecialchars($req['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                          data-status="disapprove">Disapprove</button>
                                      </div>
                                    </a>
                                <?php
                                  }
                                }
                                ?>
                              </div>
                            </div>
                          </li>
                          <li>
                            <a class="see-all" href="javascript:void(0);">See all notifications<i class="fa fa-angle-right"></i>
                            </a>
                          </li>
                          </ul>
                        </li>
                        <li class="nav-item topbar-icon dropdown hidden-caret">
                          <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                            <i class="fas fa-layer-group"></i>
                          </a>
                          <div class="dropdown-menu quick-actions animated fadeIn">
                            <div class="quick-actions-header">
                              <span class="title mb-1">Quick Actions</span>
                              <span class="subtitle op-7">Shortcuts</span>
                            </div>
                            <div class="quick-actions-scroll scrollbar-outer">
                              <div class="quick-actions-items">
                                <div class="row m-0">
                                  <a class="col-6 col-md-4 p-0" href="event.php">
                                    <div class="quick-actions-item">
                                      <div class="avatar-item bg-danger rounded-circle">
                                        <i class="far fa-calendar-alt"></i>
                                      </div>
                                      <span class="text">Calendar</span>
                                    </div>
                                  </a>
                                  <!-- <a class="col-6 col-md-4 p-0" href="#">
                    <div class="quick-actions-item">
                      <div class="avatar-item bg-warning rounded-circle">
                        <i class="fas fa-map"></i>
                      </div>
                      <span class="text">Maps</span>
                    </div>
                  </a> -->
                                  <a class="col-6 col-md-4 p-0" href="report.php">
                                    <div class="quick-actions-item">
                                      <div class="avatar-item bg-info rounded-circle">
                                        <i class="fas fa-file-excel"></i>
                                      </div>
                                      <span class="text">Reports</span>
                                    </div>
                                  </a>
                                  <!-- <a class="col-6 col-md-4 p-0" href="#">
                    <div class="quick-actions-item">
                      <div class="avatar-item bg-success rounded-circle">
                        <i class="fas fa-envelope"></i>
                      </div>
                      <span class="text">Emails</span>
                    </div>
                  </a> -->
                                  <a class="col-6 col-md-4 p-0" href="clearance.php">
                                    <div class="quick-actions-item">
                                      <div class="avatar-item bg-secondary rounded-circle">
                                        <i class="fas fa-credit-card"></i>
                                      </div>
                                      <span class="text">Clearance</span>
                                    </div>
                                  </a>
                                  <a class="col-6 col-md-4 p-0" href="approval.php">
                                    <div class="quick-actions-item">
                                      <div class="avatar-item bg-primary rounded-circle">
                                        <i class="fas fa-file-invoice-dollar"></i>
                                      </div>
                                      <span class="text">Borrowed History</span>
                                    </div>
                                  </a>
                                </div>
                              </div>
                            </div>
                          </div>
                        </li>

                        <li class="nav-item topbar-user dropdown hidden-caret">
                          <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                            <div class="avatar-sm">
                              <img src="assets/img/profile.jpg" alt="..." class="avatar-img rounded-circle" />
                            </div>
                            <span class="profile-username">
                              <span class="op-7">Hi,</span>
                              <span class="fw-bold"><?php echo "" . $_SESSION['firstname']; ?></span>
                            </span>
                          </a>
                          <ul class="dropdown-menu dropdown-user animated fadeIn">
                            <div class="dropdown-user-scroll scrollbar-outer">
                              <li>
                                <div class="user-box">
                                  <div class="avatar-lg">
                                    <img src="assets/img/profile.jpg" alt="image profile" class="avatar-img rounded" />
                                  </div>
                                  <div class="u-text">
                                    <h4><?php echo "" . $_SESSION['firstname']; ?></h4>
                                    <p class="text-muted"><?php echo "" . $_SESSION['email']; ?></p>
                                    <a href="profile.html" class="btn btn-xs btn-secondary btn-sm">View
                                      Profile</a>
                                  </div>
                                </div>
                              </li>
                              <li>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#">My Profile</a>
                                <a class="dropdown-item" href="#">My Balance</a>
                                <a class="dropdown-item" href="#">Inbox</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="reset_password.php">Reset Password</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="javascript:void(0);" onclick="confirmLogout()">Logout</a>
                              </li>
                            </div>
                          </ul>
                        </li>
                    </ul>
                  </div>
                </nav>
              </div>


            <?php else: ?>
              <h2>General User Dashboard</h2>
              <!-- General user content goes here -->
              <p>Welcome to the user portal. Access your information here.</p>

            <?php endif; ?>

            <script>
              // Logout
              function confirmLogout() {
                Swal.fire({
                  title: "Are you sure?",
                  text: "You want to log out",
                  icon: "question",
                  showCancelButton: true,
                  confirmButtonColor: "##7066e0",
                  cancelButtonText: "No",
                  confirmButtonText: "Yes",
                  reverseButtons: true
                }).then((result) => {
                  if (result.isConfirmed) {
                    var xhr = new XMLHttpRequest();
                    xhr.open("GET", "./query/code.php?logout=true", true);
                    xhr.onreadystatechange = function() {
                      if (xhr.readyState == 4 && xhr.status == 200) {
                        Swal.fire("Logged out!", "You have been logged out.", "success").then(() => {
                          window.location.href = './login.php';
                        });
                      }
                    };
                    xhr.send();
                  }
                });
              }
            </script>


            <?php
            include 'query/test.php';
            ?>