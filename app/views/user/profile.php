<!DOCTYPE html>
<html lang="en">

<?php include_once(FILEURL . "components/head.php")  ?>

<body>
    <?php include_once(FILEURL . "components/navbar.php") ?>

    <div class="container rounded bg-white mt-5 mb-5">
        <div class="row">
            <div class="col-md-3 border-right">
                <div class="d-flex flex-column align-items-center text-center p-3 py-5">
                    <img class="rounded-circle mt-5" width="150px" src="<?php image("profile.jpg") ?>">
                    <span class="font-weight-bold">Edogaru</span>
                    <span class="text-black-50">edogaru@mail.com.my</span>
                </div>
            </div>
            <div class="col-md-5 border-right">
                <div class="p-3 py-5">
                    <form action="">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="border px-3 p-1 bg-success text-white">Profile Settings</span>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="labels">First Name</label><input type="text" class="form-control" placeholder="first name" value="">
                            </div>
                            <div class="col-md-6">
                                <label class="labels">Last Name</label><input type="text" class="form-control" value="" placeholder="last name">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <label class="labels">Email</label>
                                <input type="email" class="form-control" placeholder="enter email" value="">
                            </div>
                            <div class="col-md-12">
                                <label class="labels">Mobile Number</label>
                                <input type="text" class="form-control" placeholder="enter phone number" value="">
                            </div>
                            <div class="col-md-12">
                                <label class="labels">Address</label>
                                <input type="text" class="form-control" placeholder="enter address" value="">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="labels">Country</label>
                                <input type="text" class="form-control" placeholder="country" value="">
                            </div>
                            <div class="col-md-6">
                                <label class="labels">State/Region</label>
                                <input type="text" class="form-control" value="" placeholder="state">
                            </div>
                        </div>
                        <div class="mt-5 text-center"><button class="btn btn-primary" type="button">Update Profile</button></div>
                    </form>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 py-5">
                    <form action="">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="border px-3 p-1 bg-success text-white">Payment Options</span>
                        </div><br>
                        <div class="col-md-12">
                            <label class="labels">Credit/Debit Card No</label>
                            <input type="text" class="form-control" placeholder="card no" value="">
                        </div> <br>
                        <div class="col-md-12">
                            <label class="labels">Online Payment Account No</label>
                            <input type="text" class="form-control" placeholder="account no" value="">
                        </div>
                        <div class="mt-5 text-center"><button class="btn btn-primary" type="button">Update</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include_once(FILEURL . "components/footer.php") ?>
    <?php include_once(FILEURL . "components/scripts.php") ?>
</body>

</html>