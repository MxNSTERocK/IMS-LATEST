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
    <div class="page-header position-relative">
      <h3 class="fw-bold mb-3">Repair Table</h3>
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
          <a href="#">Repair</a>
        </li>
        <li class="separator">
          <i class="icon-arrow-right"></i>
        </li>
        <li class="nav-item">
          <a href="#">Repair List</a>
        </li>
      </ul>

      <!-- Report Button aligned to the right -->
      <form action="export_excel.php" method="POST" class="position-absolute" style="top: 0; right: 0;">
        <button type="submit" name="report_repair" class="btn btn-primary">
          Report
        </button>
      </form>
    </div>

    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <div class="d-flex align-items-center">
              <h4 class="card-title">Repair Management</h4>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table id="repairTable" class="cell-border">
                  <thead>
                    <tr>
                      <th>Device</th>
                      <th>Brand</th>
                      <th>S/N</th>
                      <th>Problem</th>
                      <th>#</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Device</th>
                      <th>Brand</th>
                      <th>S/N</th>
                      <th>Problem</th>
                      <th>#</th>
                    </tr>
                  </tfoot>
                  <tbody>
                    <?php
                    $query = "SELECT * FROM table_inventory WHERE status = 'Repair'";
                    $query_run = mysqli_query($conn, $query);

                    if (mysqli_num_rows($query_run) > 0) {
                      foreach ($query_run as $req) {
                    ?>
                        <tr>
                          <td><?= $req['its_device'] ?></td>
                          <td><?= $req['brand'] ?></td>
                          <td><?= $req['serial'] ?></td>
                          <td><?= $req['remarks'] ?></td>
                          <td>
                            <input type="checkbox" data-bs-toggle="offcanvas"
                              data-bs-target="#offcanvasIssuedLabel" data-id="<?= $req['id'] ?>"
                              data-its_device="<?= $req['its_device'] ?>"
                              data-location="<?= $req['location'] ?>"
                              data-status="<?= $req['status'] ?>"
                              onclick="showRepairDeviceDetails(this)">
                          </td>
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

  <!-- Offcanvas for Issued -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasIssuedLabel" aria-labelledby="offcanvasIssuedLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="offcanvasIssuedLabel">Repair Device Details</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <form id="repairUpdateForm">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <input type="hidden" id="issued_device_id" name="id">
        <div class="form-group form-group-default">
          <label>Device</label>
          <input type="text" name="its_device" id="issued_its_device" class="form-control" readonly>
        </div>
        <div class="form-group form-group-default">
          <label>Remarks</label>
          <input type="text" name="remarks" id="issued_remarks" class="form-control">
        </div>
        <div class="form-group">
          <label for="issued_status">Status</label>
          <select class="form-select" name="status" id="issued_status" required>
            <option value="" disabled>Select a status</option>
            <?php
            $status_query = 'SELECT * FROM table_status WHERE status_name != "repair" AND status_name != "issued"';
            $status_query_run = mysqli_query($conn, $status_query);

            if (mysqli_num_rows($status_query_run) > 0) {
              while ($status = mysqli_fetch_assoc($status_query_run)) {
                $status_name = $status['status_name'];
                echo "<option value=\"" . htmlspecialchars($status_name) . "\">" . htmlspecialchars($status_name) . "</option>";
              }
            } else {
              echo '<option disabled>No status found</option>';
            }
            ?>
          </select>
        </div>
        <div class="card-action float-end">
          <button type="submit" class="btn btn-primary" id="submitRepairBtn">Assign</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Issued -->
<script>
  function showRepairDeviceDetails(checkbox) {
    const deviceId = checkbox.getAttribute('data-id');
    const its_device = checkbox.getAttribute('data-its_device');
    const status = checkbox.getAttribute('data-status');
    const remarks = checkbox.getAttribute('data-remarks');

    document.getElementById('issued_device_id').value = deviceId || '';
    document.getElementById('issued_its_device').value = its_device || '';
    document.getElementById('issued_status').value = status || '';
    document.getElementById('issued_remarks').value = remarks || '';
  }
</script>


<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>