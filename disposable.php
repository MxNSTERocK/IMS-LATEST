<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<!-- swal.fire || toast notification -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<div class="container">
  <div class="page-inner">
    <div class="page-header">
      <h3 class="fw-bold mb-3">Disposable Table</h3>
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
          <a href="#">Disposable Table</a>
        </li>
        <li class="separator">
          <i class="icon-arrow-right"></i>
        </li>
        <li class="nav-item">
          <a href="#">Disposable List</a>
        </li>
      </ul>

      <!-- Report Button aligned to the right -->
      <form action="form/disposal_form.php" method="get" class="ms-auto" style="top: 0; right: 0;">
        <button type="submit" name="download" class="btn btn-primary">
          Generate Disposal
        </button>
      </form>
    </div>

    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <div class="d-flex align-items-center">
              <h4 class="card-title">Disposable Management</h4>
            </div>

            <div class="card-body">
              <div class="table-responsive">
                <table id="tableDispose" class="cell-border">
                  <thead>
                    <tr>
                      <th>DEVICE</th>
                      <th>Brand</th>
                      <th>Model</th>
                      <th>Serial No.</th>
                      <th>Status</th>
                      <!-- <th>Location</th> -->
                      <!-- <th>Action</th> -->
                    </tr>
                  </thead>
                  <tfoot>
                    <th>Device</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Serial No.</th>
                    <th>Status</th>
                    <!-- <th>Location</th> -->
                    <!-- <th>Action</th> -->
                  </tfoot>
                  <tbody>
                    <?php
                    $query = "SELECT * FROM table_inventory WHERE status = 'Dispose'";
                    $query_run = mysqli_query($conn, $query);

                    if (mysqli_num_rows($query_run) > 0) {
                      foreach ($query_run as $inv) {
                    ?>
                        <tr>
                          <td><?= $inv['its_device'] ?></td>
                          <td><?= $inv['brand'] ?></td>
                          <td><?= $inv['model'] ?></td>
                          <td><?= $inv['serial'] ?></td>
                          <td><?= $inv['status'] ?></td>
                          <!-- <td><?= $inv['location'] ?></td> -->
                          <!-- <td>
                            <div class="form-button-action">
                              <button type="button" class="btn btn-success btn-sm"
                                data-id="<?= $inv['id'] ?>" onclick="editDevice(this.dataset.id)">
                                <i class="fa fa-edit"></i>
                              </button>
                            </div>
                          </td> -->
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
  </div>
</div>

<?php
include 'layouts/footer.php';
include 'layouts/script.php';
?>