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

<!-- switch -->
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.jqueryui.css">

<style>
    #passwordIndicators {
        list-style-type: none;
        padding: 0;
    }

    #passwordIndicators li {
        color: red;
    }

    #passwordIndicators li.valid {
        color: green;
    }
</style>

<div class="container">
    <div class="page-inner">
        <div class="page-header position-relative">
            <h3 class="fw-bold mb-3">Reset Password</h3>

            <!-- Breadcrumbs -->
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
                    <a href="#">Reset</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Password</a>
                </li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Reset Password</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form id="ResetPasswordForm">
                            <div class="form-group" id="passwordGroup">
                                <label for="password">New Password</label>
                                <input type="password" name="password" id="reset_password" class="form-control" required>
                            </div>
                            <div class="form-group" id="confirmPasswordGroup">
                                <label for="confirm_password">Confirm Password</label>
                                <input type="password" name="confirm_password" id="reset_confirm_password" class="form-control" required>
                            </div>

                            <div class="container" id="passwordIndicators" style="display:none;">
                                <ul>
                                    <li id="lengthIndicator" class="invalid">Minimum 8 characters</li>
                                    <li id="uppercaseIndicator" class="invalid">At least one uppercase letter</li>
                                    <li id="lowercaseIndicator" class="invalid">At least one lowercase letter</li>
                                    <li id="numberIndicator" class="invalid">At least one number</li>
                                    <li id="specialIndicator" class="invalid">At least one special character</li>
                                </ul>
                            </div>

                            <button type="submit" class="ResetBtn btn btn-block btn-primary" style="float: right;"
                             disabled>Submit</button>
                        </form>

                        <style>
                            #passwordIndicators {
                                list-style-type: none;
                                padding: 0;
                            }

                            #passwordIndicators li {
                                color: red;
                            }

                            #passwordIndicators li.valid {
                                color: green;
                            }
                        </style>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'query/ajax.php';
include 'layouts/footer.php';
include 'layouts/script.php';
?>