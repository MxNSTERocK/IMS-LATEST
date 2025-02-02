<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<style>
    @keyframes vibrate {
        0% {
            transform: translateX(0);
        }

        20% {
            transform: translateX(-2px);
        }

        40% {
            transform: translateX(2px);
        }

        60% {
            transform: translateX(-2px);
        }

        80% {
            transform: translateX(2px);
        }

        100% {
            transform: translateX(0);
        }
    }

    .vibrate {
        animation: vibrate 0.3s ease-in-out;
    }

    .device-button {
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        margin: 5px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 12px;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .device-button:hover {
        background-color: #45a049;
        transform: scale(1.05);
    }

    .device-button:active {
        background-color: #3e8e41;
    }

    .device-button br {
        margin-bottom: 5px;
    }

    #clearBtn {
        position: absolute;
        right: 10px;
        top: 10px;
        background: none;
        border: none;
        cursor: pointer;
        font-size: 16px;
        color: gray;
    }

    #clearBtn:hover {
        color: black;
    }

    .selected-devices {
        border: 1px solid #ccc;
        padding: 10px;
        min-height: 100px;
        overflow: auto;
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        background-color: #f9f9f9;
        border-radius: 5px;
    }

    .device-box {
        background-color: #4CAF50;
        padding: 5px 10px;
        border-radius: 5px;
        display: inline-block;
        cursor: pointer;
        font-size: 14px;
        color: white;
    }

    .device-box:hover {
        background-color: #45a049;
    }

    .card-action {
        text-align: right;
    }
</style>

<div class="container">
    <div class="page-inner">
        <div class="page-header position-relative">
            <h3 class="fw-bold mb-3">Consumable Table</h3>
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
                    <a href="#">Consumable</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Consumable List</a>
                </li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Request Consumable</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-row mb-3">
                            <div class="p-1">
                                <div class="hstack gap-3">
                                    <div class="p-2" id="deviceButtons">
                                        <?php
                                        $sql = "SELECT * FROM table_consumable_and_peripherals WHERE status = 'Active'";
                                        $result = $conn->query($sql);

                                        if ($result && $result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                $id = htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8');
                                                $name = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
                                                $serial = htmlspecialchars($row['serial'], ENT_QUOTES, 'UTF-8');

                                                echo "<button class='device-button' onclick=\"insertValue('$id', '$name', '$serial')\">$name<br>$serial</button>";
                                            }
                                        } else {
                                            echo "<p>No active devices available.</p>";
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group form-group-default">
                                    <label>Request Device</label>
                                    <div id="selectedDevices" class="selected-devices"
                                        placeholder="Selected device IDs"></div>
                                    <button id="clearBtn" onclick="clearInput()">✖</button>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label for="borrowers_email">Borrower's Email</label>
                                <select class="form-select" name="borrowers_email" id="borrowers_email" required>
                                    <option value="" disabled selected>Select borrower</option>
                                    <?php
                                    $query = "SELECT * FROM table_borrowers_users";
                                    $query_run = mysqli_query($conn, $query);
                                    while ($row = mysqli_fetch_assoc($query_run)) {
                                        echo '<option value="' . htmlspecialchars($row['email']) . '" data-firstname="' . htmlspecialchars($row['firstname']) . '" data-lastname="' . htmlspecialchars($row['lastname']) . '">' . htmlspecialchars($row['email']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group form-group-default">
                                    <label>Borrowers Name</label>
                                    <input type="text" name="borrowers_name" id="borrowers_name" placeholder="Enter borrowers name" class="form-control" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group form-group-default">
                                    <label>Date Deploy</label>
                                    <input type="date" name="date_deployed" id="date_deployed" placeholder="Employee ID"
                                        class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-action">
                <a href="request-bulk.php" class="btn btn-danger">Cancel</a>
                <button class="btn btn-primary" id="submitRequestBtn" onclick="submitRequest()">Submit</button>
            </div>
        </div>
    </div>

    <script>
        jQuery(document).ready(function($) {
            $('#borrowers_email').on('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const firstName = selectedOption.getAttribute('data-firstname');
                const lastName = selectedOption.getAttribute('data-lastname');
                document.getElementById('borrowers_name').value = `${firstName} ${lastName}`;
            });
        });

        jQuery(document).ready(function($) {
        $('#borrowers_email').select2({
            placeholder: 'Select a email',
            allowClear: true
        });

        $('#borrowers_email').on('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const firstName = selectedOption.getAttribute('data-firstname');
            const lastName = selectedOption.getAttribute('data-lastname');
            document.getElementById('borrowers_name').value = `${firstName} ${lastName}`;
        });
    });
    </script>

    <?php
    include 'query/ajax.php';
    include 'layouts/footer.php';
    include 'layouts/script.php';
    ?>