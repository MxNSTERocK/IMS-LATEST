<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>


<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/dataTables.buttons.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.dataTables.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.0/js/buttons.html5.min.js"></script>


<link rel="stylesheet" type="text/css"
    href="https://cdn.datatables.net/2.2.1/css/dataTables.dataTables.css">

<link rel="stylesheet" type="text/css"
    href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.dataTables.css">


<div class="container">
  <div class="page-inner">
    <div class="page-header">
      <h3 class="fw-bold mb-3">Generate Report</h3>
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
          <a href="#">Report</a>
        </li>
        <li class="separator">
          <i class="icon-arrow-right"></i>
        </li>
        <li class="nav-item">
          <a href="#">Generate Report</a>
        </li>
      </ul>
    </div>

    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <div class="d-flex align-items-center">
              <h4 class="card-title"></h4>
              <div class="card-body">
                <!-- Form -->
                <form id="generateReportForm">
                  <div class="col-sm-12 d-flex justify-content-between">
                    <!-- User Role Dropdown -->
                    <div class="form-group form-group-default">
                      <label>Department</label>
                      <?php
                      $query = "SELECT DISTINCT role FROM table_user_role";
                      $query_run = mysqli_query($conn, $query);

                      if ($query_run && mysqli_num_rows($query_run) > 0) {
                      ?>
                        <select class="form-select" name="role" id="role" aria-label="Default select example">
                          <option value="" disabled selected>Select Department</option>
                          <?php
                          while ($row = mysqli_fetch_assoc($query_run)) {
                            $role = htmlspecialchars($row['role'], ENT_QUOTES, 'UTF-8');
                            echo "<option value=\"$role\">$role</option>";
                          }
                          ?>
                        </select>
                      <?php
                      } else {
                        echo "<p>No records found.</p>";
                      }
                      ?>
                    </div>


                    &nbsp;

                    <!-- Building Dropdown -->
                    <div class="form-group form-group-default">
                      <label>Building</label>
                      <select class="form-select" id="building" name="building">
                        <option value="" disabled selected>Select Building</option>
                        <option value="BED">BED</option>
                        <option value="HED">HED</option>
                      </select>
                    </div>

                    <!-- Floor Dropdown -->
                    <div class="form-group form-group-default">
                      <label>Floor</label>
                      <select class="form-select" id="floor" name="floor">
                        <option value="" disabled selected>Select Floor</option>
                        <option value="1st">1st</option>
                        <option value="2nd">2nd</option>
                        <option value="3rd">3rd</option>
                        <option value="4th">4th</option>
                        <option value="5th">5th</option>
                      </select>
                    </div>

                    &nbsp;

                    <div class="form-group form-group-default">
                      <label>Room</label>
                      <?php
                      $query = "SELECT * FROM table_location";
                      $query_run = mysqli_query($conn, $query);

                      if ($query_run && mysqli_num_rows($query_run) > 0) {
                      ?>
                        <select class="form-select" name="room" id="room" aria-label="Default select example">
                          <option value="" disabled selected>Select Room</option>
                          <?php
                          while ($row = mysqli_fetch_assoc($query_run)) {
                            $room = htmlspecialchars($row['room'], ENT_QUOTES, 'UTF-8');
                            echo "<option value=\"$room\">$room</option>";
                          }
                          ?>
                        </select>
                      <?php
                      } else {
                        echo "<p>No records found.</p>";
                      }
                      ?>
                    </div>

                    <!-- Submit Button -->
                    <div class="modal-footer border-0">
                      <button type="submit" class="filterReportBtn btn btn-primary">Submit</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- Results Section -->
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <div class="card-title">Generating Report</div>
                <button type="button" id="downloadButton" class="btn btn-primary" style="display: none;">Download</button>
              </div>

              <div class="card-body">
                <div class="table-responsive">
                  <table id="example" class="display">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Device</th>
                        <th>Serial</th>
                        <th>Borrow Date</th>
                        <th>Location</th>
                        <th>User Role</th>
                      </tr>
                    </thead>
                    <tbody id="reportTableBody">
                      <!-- Data will be inserted here dynamically -->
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
</div>

<script>
  function initializeDataTable() {
    // Initialize DataTable with export buttons after a slight delay
    setTimeout(function() {
      $('#example').DataTable({
        dom: 'Bfrtip', // B = buttons, f = filter, r = processing, t = table, i = information, p = pagination
        buttons: [
          'copyHtml5', 
          'excelHtml5', 
          'csvHtml5', 
          'pdfHtml5'
        ]
      });
    }, 100); // Adjust delay if necessary
  }

  $(document).ready(function() {
    // Initial DataTable setup
    initializeDataTable();

    // Form submit for filtering data
    $('#generateReportForm').submit(function(e) {
      e.preventDefault(); // Prevent page reload

      // Collect filter values
      let role = $('#role').val();
      let building = $('#building').val();
      let floor = $('#floor').val();
      let room = $('#room').val();

      // AJAX request to fetch filtered data
      $.ajax({
        url: 'generate_report.php',
        type: 'POST',
        data: {
          role: role,
          building: building,
          floor: floor,
          room: room,
        },
        success: function(response) {
          // Destroy existing DataTable before updating content
          let table = $('#example').DataTable();
          table.clear().destroy(); // Clear the current table data and destroy the DataTable instance

          // Empty the table body and insert the new rows
          $('#reportTableBody').empty().html(response);

          // Reinitialize DataTable to apply buttons to the new data
          initializeDataTable();
        },
        error: function() {
          alert('Failed to fetch data. Please try again.');
        },
      });
    });
  });
</script>



<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>