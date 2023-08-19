<header class="container-fluid bg-white">
    <div class="header-top bg-gray  border-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <ul class="d-inline-flex pt-0 pt-md-2 fs-6">
                        <li class="p-2 "><i class="bi bi-envelope"></i> Support@OGS.com</li>
                        <li class="p-2 d-none d-md-block"><i class="bi bi-headphones"></i> +92 300 1234567</li>
                    </ul>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <ul class="ms-auto d-inline-flex">
                        <li class="p-2"><a href="<?php url("/user/login") ?>"><button class="btn px-4 btn-primary">Login</button></a></li>
                        <li class="p-2"><a href="<?php url("/user/register") ?>"><button class="btn px-4 btn-outline-primary">Sign Up</button></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="logo-contaienr p-2">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-9 pt-1 pb-2">
                    <a href="<?php url("/") ?>">
                        <img class="logo" src="<?php image("logo.png") ?>" alt="">
                    </a>
                </div>
                <div class="col-md-6 d-none d-md-block pt-2">
                    <div class="input-group pt-1 mb-0">
                        <input type="text" class="form-control border-end-0 mb-0" placeholder="Search Apps" aria-label="Recipient's username" aria-describedby="basic-addon2">
                        <span class="input-group-text sit border-start-0" id="basic-addon2"><i class="bi bi-search"></i></span>
                    </div>
                </div>
                <div class="col-md-3 col-3 pt-1 text-end">
                    <a href="cart.html">
                        <button type="button" class="btn btn-light shadow-md border position-relative">
                            <i class="bi fs-4 bi-basket"></i>
                            <span class="position-absolute fs-6 top-0 start-100 translate-middle badge rounded-pill bg-primary">
                                2
                            </span>
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="menu-bar bg-primary container-fluid border-top">
        <div class="container">
            <h6 class="d-md-none text-white p-3 mb-0 fw-bold">Menu
                <a class="text-white" data-bs-target="#menu" data-bs-toggle="collapse" aria-expanded="false" aria-controls="menu"><i class="bi cp bi-list float-end fs-1 dmji"></i></a>
            </h6>
            <ul id="menu" class=" navcol fw-bold d-none d-md-inline-flex">
                <li class="p-21 px-4"><a class="text-white" href="">Categories <i class="bi pt-2 bi-chevron-down"></i></a>
                    <div class="inner-div">
                        <ul class="">
                            <li><a href="">Art and Craft</a></li>
                            <li><a href="">Apparel</a></li>
                            <li><a href="">Baby Gears</a></li>
                            <li><a href="">Flowers</a></li>
                            <li><a href="">Leisure</a></li>
                            <li><a href="">Electronics</a></li>
                            <li><a href="">Food</a></li>
                            <li><a href="">Jewellery</a></li>
                            <li><a href="">Toys</a></li>
                        </ul>
                    </div>
                </li>
                <li class="p-21 px-4"><a class="text-white" href="#">Home <i class="bi pt-2 bi-chevron-down"></i></a>
                    <div class="inner-div">
                        <ul class="">
                            <li><a href="<?php url("/")?>">Products</a></li>
                            <li><a href="login.html">Cart</a></li>
                            <li><a href="<?php url("/user/profile")?>">Profile</a></li>
                            <li><a href="about.html">Order History</a></li>
                            <li><a href="<?php url("/user/login") ?>">Login</a></li>
                            <li><a href="<?php url("/user/register") ?>">Register</a></li>
                        </ul>
                    </div>
                </li>
                <li class="p-21 px-4"><a class="text-white" href="">Promotions <i class="bi pt-2 bi-chevron-down"></i></a>
                    <div class="inner-div">
                        <ul class="">
                            <li><a href="index.html">Mother's Day</a></li>
                            <li><a href="login.html">Eid Discount</a></li>
                            <li><a href="about.html">Azadi Offers</a></li>
                            <li><a href="about.html">Valentine Day</a></li>
                        </ul>
                    </div>
                </li>
                <li class="p-21 px-4"><a class="text-white" href="">Suggestions </a></li>
                <li class="p-21 px-4"><a class="text-white" href="">About Us </a></li>
                <li class="p-21 px-4"><a class="text-white" href="">Contact Us </a></li>
            </ul>
        </div>
    </div>
</header>