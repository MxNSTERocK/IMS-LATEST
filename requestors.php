<?php
include 'layouts/header.php';
?>

<style>
    body {
    margin: 0;
    font-family: 'Roboto', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: linear-gradient(-45deg, #ff9a9e, #fad0c4, #fbc2eb, #a1c4fd);
    background-size: 400% 400%;
    animation: gradientBG 8s ease infinite;
    /* background-image: url('assets/img/feu_image_manila.jpg'); */
  }
</style>

<div class="container">
    <div class="page-inner">
        <!-- <div class="page-header position-relative">
            <h3 class="fw-bold mb-3">IT Inventory Table</h3>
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
                    <a href="#">ITS Tables</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Device List</a>
                </li>
            </ul>
        </div> -->

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Employee Request Devices</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="container mt-5">
                            <div class="row text-center">
                                <div class="col-6 col-sm-4 col-md-4 mb-4">
                                    <a href="choices.php?department=ITS" class="btn btn-success btn-block">ITS</a>
                                </div>
                                <div class="col-6 col-sm-4 col-md-4 mb-4">
                                    <a href="choices.php?department=FTS" class="btn btn-success btn-block">FTS</a>
                                </div>
                                <div class="col-6 col-sm-4 col-md-4 mb-4">
                                    <a href="choices.php?department=EAO" class="btn btn-success btn-block">EAO</a>
                                </div>
                                <div class="col-6 col-sm-4 col-md-4 mb-4">
                                    <a href="choices.php?department=HRM" class="btn btn-success btn-block">HRM</a>
                                </div>
                                <div class="col-6 col-sm-4 col-md-4 mb-4">
                                    <a href="choices.php?department=Nursing" class="btn btn-success btn-block">Nursing</a>
                                </div>
                                <div class="col-6 col-sm-4 col-md-4 mb-4">
                                    <a href="choices.php?department=Deans" class="btn btn-success btn-block">Deans</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>