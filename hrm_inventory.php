<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<!-- swal.fire || toast notification -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Choices.js CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
<!-- Choices.js JS -->
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">HRM Inventory Table</h3>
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
                    <a href="#">Tables</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Inventory List</a>
                </li>
            </ul>
        </div>
        <?php
        // echo '<pre>';
        // var_dump($_SESSION);
        // echo '</pre>';
        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">HRM Inventory Management</h4>
                            <?php if ($user_role == 'hrm custodian'): ?>
                            <button class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal"
                                data-bs-target="#addFtsInventoryModal">
                                <i class="fa fa-plus"></i> &nbsp; New Device</a>
                                <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="modal fade" id="addFtsInventoryModal" tabindex="-1" role="dialog"
                            aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold">HRM</span>
                                            <span class="fw-light"> Add New Device </span>
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="AddFtsInventoryForm">
                                            <input type="hidden" name="csrf_token"
                                                value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Device Name</label>
                                                        <input name="its_device" type="text" class="form-control"
                                                            placeholder="" required />
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Brand</label>
                                                        <input name="brand" type="text" class="form-control"
                                                            placeholder="" required />
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Model</label>
                                                        <input name="model" type="text" class="form-control"
                                                            placeholder="" required />
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Serial</label>
                                                        <input name="serial" type="text" class="form-control"
                                                            placeholder="" required />
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="location">Location</label>
                                                        <select class="form-select" name="location"
                                                            aria-label="Default select example">
                                                            <option selected disabled>Select a location</option>
                                                            <?php
                                                            $location_query = 'SELECT * FROM table_location';
                                                            $location_query_run = mysqli_query($conn, $location_query);

                                                            if (mysqli_num_rows($location_query_run) > 0) {

                                                                while ($location = mysqli_fetch_assoc($location_query_run)) {
                                                                    $building = htmlspecialchars($location['building']);
                                                                    $floor = htmlspecialchars($location['floor']);
                                                                    $room = htmlspecialchars($location['room']);

                                                                    $selected = isset($stats['building']) && $building == $stats['building'] ? 'selected' : '';

                                                                    $value = $building . '-' . $floor . '-' . $room;
                                                                    $value = htmlspecialchars($value);

                                                                    echo "<option value=\"$value\" $selected>" .
                                                                        htmlspecialchars($building . " - " . $floor . " Floor, Room " . $room) .
                                                                        "</option>";
                                                                }
                                                            } else {
                                                                echo '<option disabled>No locations found</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label for="status">Status</label>
                                                        <select class="form-select" name="status"
                                                            aria-label="Default select example" required>
                                                            <option value="" disabled selected>Open to select status</option>
                                                            <option value="active">Available</option>
                                                            <option value="inactive">Not Available</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Price</label>
                                                        <input name="price" type="number" class="form-control"
                                                            placeholder="" />
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Supplier</label>
                                                        <input name="supplier" type="text" class="form-control"
                                                            placeholder="" />
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Purchase</label>
                                                        <input name="purchase" type="date" class="form-control"
                                                            placeholder="" />
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group form-group-default">
                                                        <label>Warranty</label>
                                                        <input name="warranty" type="date" class="form-control"
                                                            placeholder="" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="button" class="btn btn-danger"
                                                    data-dismiss="modal">Close</button>
                                                <button type="submit" id="addFtsInventoryBtn"
                                                    class="btn btn-primary">Add</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="ftsInventoryTable" class="cell-border" width="100%">
                                <thead>
                                    <tr>
                                        <th>Device</th>
                                        <th>Brand</th>
                                        <th>Model</th>
                                        <th>Serial</th>
                                        <th>Location</th>
                                        <th>Status</th>
                                        <?php if ($user_role == 'hrm custodian'): ?> <!-- Check if the user is an admin -->
                                            <th>Action</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM table_inventory WHERE user_role = 'hrm custodian'";
                                    $query_run = mysqli_query($conn, $query);

                                    if (mysqli_num_rows($query_run) > 0) {
                                        foreach ($query_run as $fts) {
                                    ?>
                                            <tr>
                                                <td><?= htmlspecialchars($fts['its_device'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($fts['brand'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($fts['model'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($fts['serial'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($fts['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <td><?= htmlspecialchars($fts['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                                <?php if ($user_role == 'hrm custodian'): ?> <!-- Show action column only for admins -->
                                                    <td>
                                                        <div class="form-button-action">
                                                            <button type="button" class="allEditInventoryBtn btn btn-success btn-sm"
                                                                value="<?= htmlspecialchars($fts['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                <?php endif; ?>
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

<!-- Modal -->
<div class="modal fade" id="updateAllInventoryUsersModal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="updateAllInventoryForm">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <div class="row">
                        <input type="hidden" id="id" name="id">
                        <div class="form-group">
                            <div class="form-group form-group-default">
                                <label>Device Name</label>
                                <input type="text" name="its_device" id="all_its_device" class="form-control"
                                    required />
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-group form-group-default">
                                <label>Brand</label>
                                <input type="text" name="brand" id="all_brand" class="form-control" required />
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-group form-group-default">
                                <label>Model</label>
                                <input type="text" name="model" id="all_model" class="form-control" required />
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-group form-group-default">
                                <label>Serial</label>
                                <input type="text" name="serial" id="all_serial" class="form-control" required />
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="location">Location</label>
                            <select class="form-select" name="location" id="all_location" required>
                                <option value="" disabled>Select a location</option>
                                <?php
                                $location_query = 'SELECT * FROM table_location';
                                $location_query_run = mysqli_query($conn, $location_query);

                                if (mysqli_num_rows($location_query_run) > 0) {
                                    while ($location = mysqli_fetch_assoc($location_query_run)) {
                                        $building = $location['building'];
                                        $floor = $location['floor'];
                                        $room = $location['room'];
                                        echo "<option value=\"" . htmlspecialchars($building . ' ' . $floor . ' ' . $room) . "\" 
                                      data-building=\"" . htmlspecialchars($building) . "\" 
                                      data-floor=\"" . htmlspecialchars($floor) . "\" 
                                      data-room=\"" . htmlspecialchars($room) . "\">" .
                                            htmlspecialchars($building) . " - " . htmlspecialchars($floor) . " - " . htmlspecialchars($room) . "</option>";
                                    }
                                } else {
                                    echo '<option disabled>No locations found</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <div class="form-group form-group-default">
                                <label for="status">Status</label>
                                <select class="form-select" name="status"
                                    aria-label="Default select example" required>
                                    <option value="" disabled selected>Open to select status</option>
                                    <option value="active">Available</option>
                                    <option value="inactive">Not Available</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-group form-group-default">
                                <label>Price</label>
                                <input type="text" name="price" id="all_price" class="form-control" required />
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-group form-group-default">
                                <label>Warranty</label>
                                <input type="text" name="warranty" id="all_warranty" class="form-control" required />
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-group form-group-default">
                                <label>Borrowers Name</label>
                                <input type="text" name="borrowers_name" id="all_borrowers_name" class="form-control"
                                    readonly />
                            </div>
                        </div>
                        <div class="form-group">
                            <?php
                            $query = "SELECT * FROM table_borrowers_users";
                            $query_run = mysqli_query($conn, $query);

                            if (mysqli_num_rows($query_run) > 0) {
                            ?>
                                <label for="its_device">Email</label>
                                <select class="form-select" name="borrowers_email" id="all_borrowers_email"
                                    aria-label="Default select example" required>
                                    <option value="" disabled selected></option>
                                    <?php
                                    while ($row = mysqli_fetch_assoc($query_run)) {
                                    ?>
                                        <option value="<?= htmlspecialchars($row['email']) ?>"
                                            data-firstname="<?= htmlspecialchars($row['firstname']) ?>"
                                            data-lastname="<?= htmlspecialchars($row['lastname']) ?>">
                                            <?= htmlspecialchars($row['email']) ?>
                                        </option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            <?php
                            } else {
                                echo "No records found.";
                            }
                            ?>
                        </div>
                        <div class="form-group">
                            <div class="form-group form-group-default">
                                <label>Borrowers Date</label>
                                <input type="date" name="borrowers_date" id="all_borrowers_date" class="form-control"
                                    required />
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-group form-group-default">
                                <label>Borrowers Returned Date</label>
                                <input type="date" name="borrowers_returned_date" id="all_borrowers_returned_date"
                                    class="form-control" required />
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" id="update_allInventoryBtn" class="btn btn-primary">Update</button>
            </div>
            </form>
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const locationSelect = document.getElementById('all_location');
        const borrowersEmailSelect = document.getElementById('all_borrowers_email');

        new Choices(locationSelect, {
            searchEnabled: true,
            placeholderValue: "Select a location",
            itemSelectText: "",
            allowHTML: true,
        });

        new Choices(borrowersEmailSelect, {
            searchEnabled: true,
            placeholderValue: "Select an email",
            itemSelectText: "",
            allowHTML: true,
        });
    });

    jQuery(document).ready(function($) {
        $('#all_borrowers_email').on('change', function() {
            const selectedOption = this.options[this.selectedIndex];

            const firstName = selectedOption.getAttribute('data-firstname');
            const lastName = selectedOption.getAttribute('data-lastname');

            $('#all_borrowers_name').val(`${firstName} ${lastName}`);
        });
    });
</script>


<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>