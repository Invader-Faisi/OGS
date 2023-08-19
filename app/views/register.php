<!DOCTYPE html>
<html lang="en">

<?php include_once(FILEURL . "components/head.php") ?>

<body>
    <?php include_once(FILEURL . "components/navbar.php") ?>

    <!--  ************************* Page Title Starts Here ************************** -->
    <div class="page-nav no-margin row">
        <div class="container">
            <div class="row">
                <h2 class="text-start">Registration Page</h2>
                <ul>
                    <li> <a href="<?php url("/") ?>"><i class="bi bi-house-door"></i> Home</a></li>
                    <li><i class="bi bi-chevron-double-right pe-2"></i> User Registration</li>
                </ul>
            </div>
        </div>
    </div>


    <!--####################### Registration Starts Here ###################-->
    <div class="container-fluid big-padding">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-10 col-md-12 py-5 mx-auto">
                    <div class="login-card bg-white shadow-md p-5">
                        <h4 class="text-center mb-5">Registration Form</h4>
                        <div class="form-row row">
                            <div class="col-md-4 pt-2">
                                <label for="">Full Name</label>
                                <span class="fw-bolder float-end">:</span>
                            </div>
                            <div class="col-md-8">
                                <input type="text" placeholder="Enter Full Name" class="form-control">
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="col-md-4 pt-2">
                                <label for="">Mobile number</label>
                                <span class="fw-bolder float-end">:</span>
                            </div>
                            <div class="col-md-8">
                                <input type="text" placeholder="Enter Mobile Number" class="form-control">
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="col-md-4 pt-2">
                                <label for="">Email Address</label>
                                <span class="fw-bolder float-end">:</span>
                            </div>
                            <div class="col-md-8">
                                <input type="text" placeholder="Enter Email Address" class="form-control">
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="col-md-4 pt-2">
                                <label for="">Password</label>
                                <span class="fw-bolder float-end">:</span>
                            </div>
                            <div class="col-md-8">
                                <input type="text" placeholder="Enter Password" class="form-control">
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="col-md-4 pt-2">
                                <label for="">Confirm Password</label>
                                <span class="fw-bolder float-end">:</span>
                            </div>
                            <div class="col-md-8">
                                <input type="text" placeholder="Enter Password" class="form-control">
                            </div>
                        </div>
                        <div class="form-row row">
                            <div class="col-md-4 pt-2">

                            </div>
                            <div class="col-md-8">
                                <button class="btn btn-primary">Register</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>






    <?php include_once(FILEURL . "components/footer.php") ?>


    <?php include_once(FILEURL . "components/scripts.php") ?>
</body>

</html>