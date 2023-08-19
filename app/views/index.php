<!DOCTYPE html>
<html lang="en">

<?php include_once(FILEURL . "components/head.php") ?>

<body>
    <?php include_once(FILEURL . "components/navbar.php") ?>
    <div class="slider">
        <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="<?php image("slider/s1.jpg") ?>" class="d-block w-100" height="500" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="<?php image("slider/s2.jpg") ?>" class="d-block w-100" height="500" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="<?php image("slider/s3.jpg") ?>" class="d-block w-100" height="500" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="<?php image("slider/s4.jpg") ?>" class="d-block w-100" height="500" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>

    <div class="latest-products pt-5 pb-0 mb-5">
        <div class="container-xl">
            <div class="section-tile row">
                <div class="col-md-10 text-center mx-auto mb-2">
                    <h2 class="text-primary fw-bold">Trending Gift</h2>
                    <p>The hottest trending gift right now is a personalized digital art frame that displays an ever-changing gallery of your favorite photos and artworks.</p>
                </div>
            </div>
            <div class="row mt-5">
                <?php
                if (array_key_exists("error", $data)) {
                    echo '<div class="alert alert-danger" role="alert">
                                ' . $data["error"] . '
                                </div>';
                } else {
                    foreach ($data as $row) {
                        $image = $row['image'];
                        echo '<div class="col-lg-3 col-md-4 mb-4">
                            <div class="bg-white p-2 shadow-md">
                                <div class="text-center">
                                    <a href="detail.html">
                                        <img src="' . BASEURL . '/assets/images/product/' . $image . '.jpg"  width="300" height="250" alt="Product Image">
                                    </a>
                                </div>
                                <div class="detail p-2">
                                    <h4 class="mb-1 fs-5 fw-bold">' . $row["name"] . '</h4>
                                    <b class="fs-4 text-primary">$' . $row["price"] . '</b>

                                    <ul class="mt-0 vgth">
                                        <li class="fs-8">
                                            <i class="bi text-warning bi-star-fill"></i>
                                            <i class="bi text-warning bi-star-fill"></i>
                                            <i class="bi text-warning bi-star-fill"></i>
                                            <i class="bi text-warning bi-star-fill"></i>
                                            <i class="bi text-warning bi-star-fill"></i>
                                        </li>
                                        <li class="float-end gvi">
                                            <b class="text-secondaru">' . $row["category"] . '</b>
                                        </li>
                                    </ul>
                                    <div class="row pt-2">
                                        <div class="col-md-6">
                                            <p class="btn mb-2 fw-bold w-100 btn-primary">Buy Now</p>                                            
                                        </div>
                                        <div class="col-md-6">
                                            <button class="btn fw-bold w-100 btn-outline-primary">Add to Cart</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>';
                    }
                } ?>
            </div>
            <nav>
                <ul class="pagination pagination-lg justify-content-center">
                    <?php for ($i = 1; $i <= $extra; $i++) { ?>
                        <li class="page-item"><a class="page-link" href="<?php url("/home/index/$i") ?>"><?php echo $i; ?></a></li>
                    <?php } ?>
                </ul>
            </nav>
        </div>
    </div>

    <div class="ad-cover container-fluid pb-4">
        <div class="container-lg">
            <div class="col-md-10 text-center mx-auto mb-2">
                <h2 class="text-primary fw-bold">Lavish Wrappings</h2>
                <p>Each carefully chosen item was presented in lavish wrappings, adorned with satin ribbons and intricate details, creating an aura of luxury and anticipation.</p>
            </div>
            <div class="row">
                <?php for ($i = 1; $i <= 6; $i++) { ?>
                    <div class="col-md-4 mb-2">
                        <img class="bg-white shadow-md p-2" src="<?php image("ads/wrap-$i.jpg") ?>" alt="">
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="popular-brands big-padding bg-white container-fluid">
        <div class="container">
            <div class="section-tile row">
                <div class="col-md-10 text-center mx-auto">
                    <h2 class="text-primary fw-bold">Popular Brands</h2>
                    <p>The fashion-conscious crowd gravitates towards popular brands, recognizing their quality and style as symbols of modern trends and status.</p>
                </div>
            </div>
            <div class="row pt-5">

                <?php for ($i = 1; $i <= 6; $i++) { ?>
                    <div class="col-lg-2 col-md-4 col-6 mb-4">
                        <div class="brand-cover">
                            <img src="<?php image("brand/client-0$i.jpeg") ?>" alt="">
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>


    <?php include_once(FILEURL . "components/footer.php") ?>


    <?php include_once(FILEURL . "components/scripts.php") ?>
</body>

</html>