<?php include'Header.php';?>

<body>


    <!--slider-->
    <div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            <li data-target="#carouselExampleCaptions" data-slide-to="0" class="active"></li>
            <li data-target="#carouselExampleCaptions" data-slide-to="1"></li>
            <li data-target="#carouselExampleCaptions" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="image/ecommerce.jpg" class="d-block w-100" alt="Produce at Cleck E-market">
                <div class="carousel-caption d-none d-md-block">

                    <h1 style="color:black;">Cleck E-market</h1>
                    <p style="color:black;font-size:20px;">Food from local shops in Cleckhuddersfax.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="image/e-commerce.jpg" class="d-block w-100" alt="Shop shelves">
                <div class="carousel-caption d-none d-md-block">
                    <h1 style="color:black;">One checkout for several shops</h1>
                    <p style="color:black;font-size:20px;">Add items from more than one trader, then check out once.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="image/slide-1.jpg" class="d-block w-100" alt="Market stall">
                <div class="carousel-caption d-none d-md-block">
                    <h1 style="color:#083e4a;">Opening offers</h1>
                    <p style="color:#083e4a;font-size:20px;">Discounts are shown on the product.</p>
                </div>
            </div>
        </div>
        <a class="carousel-control-prev" href="#carouselExampleCaptions" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleCaptions" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>
    <!--slider-->
    <!--welcome part-->
    <div class="container-fluid padding">
        <div class="row welcome text-center">
            <div class="col-12">
                <h1 class="display-4">Cleck E-market</h1>
            </div>
            <hr>
            <div class="col-12">
                <p class="lead">Cleck E-market lists food from traders in Cleckhuddersfax. Create an account to add items to a cart and check out.</p>
            </div>
        </div>
    </div>
    <!--welcome part-->
    <br>
    <hr class="my-4">
    <br>
    <!--product cards-->
    <div class="container ">

        <!-- Section: Block Content -->
        <section>

            <h1 class="font-weight-bold text-center dark-grey-text mb-5">Popular Products</h1>

            <!-- Grid row -->
            <div class="row">
                <!-- Grid column -->

                <?php
$qry = "SELECT PRODUCT_ID FROM CART WHERE ROWNUM <= 6";
$stmt = oci_parse($con, $qry);
oci_execute($stmt);
while ($rows = oci_fetch_array($stmt)) {
    $products = $rows['PRODUCT_ID'];
    $productQuery = oci_parse($con, "SELECT * FROM PRODUCT WHERE PRODUCT_ID = :id");
    oci_bind_by_name($productQuery, ':id', $products);
    if (oci_execute($productQuery)) {
        while ($row = oci_fetch_array($productQuery)) {
            echo product_card($row);
        }
    }
}
?>




            </div>
            <!-- Grid row -->




        </section>
        <!-- Section: Block Content -->
    </div>
    <!--product cards finished-->

    <hr class="my-4">
    <!--discription-->
    <div class="container mt-5">


        <!--Section: Content-->
        <section class="">

            <!-- Grid row -->
            <div class="row">

                <!-- Grid column -->
                <div class="col-lg-5 col-md-12 mb-lg-0 mb-4">

                    <!-- Featured image -->
                    <div class="view-overlay rounded z-depth-1 mb-lg-0 mb-4">
                        <a href="index.php"><img class="img-fluid" src="image/logo.png" alt="Cleck E-market"></a>

                    </div>

                </div>
                <!-- Grid column -->

                <!-- Grid column -->
                <div class="col-lg-7 col-md-6 mb-md-0 mb-4 mt-xl-4">

                    <h2 class="font-weight-normal mb-4">Shops on this site</h2>
                    <p class="text-muted">Fresh Mart, Fresh Bakery, Fresh Meat, Fish Shop, and Fresh Deli list products here. Open an account, then use the cart to collect from more than one shop.</p>

                </div>
                <!-- Grid column -->

            </div>
            <!-- Grid row -->

        </section>
        <!--Section: Content-->


    </div>
    <!-- discription-->
    <hr class="my-4">
    <!--buzz-->
    <div class="container z-depth-1 my-5">

        <section class="text-center py-5">

            <h2 class="mb-4 pb-2 lead font-weight-bold">Shops</h2>

            <!--  trader Logo carousel -->
            <div id="carouselExampleSlidesOnly" class="carousel slide" data-ride="carousel" data-interval="1800">
                <div class="carousel-inner">
                    <!-- First slide -->
                    <div class="carousel-item active">
                        <!--Grid row-->
                        <div class="row">

                            <!--First column-->
                            <div class="col-lg-3 col-md-6 d-flex align-items-center justify-content-center">
                                <img src="image/Fresh Mart.png" class="img-fluid px-4" alt="Fresh Mart">
                            </div>
                            <!--/First column-->

                            <!--Second column-->
                            <div class="col-lg-3 col-md-6 d-flex align-items-center justify-content-center">
                                <img src="image/FreshBakery.png" class="img-fluid px-4" alt="Fresh Bakery">
                            </div>
                            <!--/Second column-->

                            <!--Third column-->
                            <div class="col-lg-3 col-md-6 d-flex align-items-center justify-content-center">
                                <img src="image/Fresh Meat.png" class="img-fluid px-4" alt="Fresh Meat">
                            </div>
                            <!--/Third column-->

                            <!--Fourth column-->
                            <div class="col-lg-3 col-md-6 d-flex align-items-center justify-content-center">
                                <img src="image/FreshDeli.png" class="img-fluid px-4" alt="Fresh Deli">
                            </div>
                            <!--/Fourth column-->

                        </div>
                        <!--/Grid row-->
                    </div>
                    <!-- First slide -->

                    <!-- Second slide -->
                    <div class="carousel-item">
                        <!--Grid row-->
                        <div class="row">

                            <!--First column-->
                            <div class="col-lg-3 col-md-6 d-flex align-items-center justify-content-center">
                                <img src="image/FishShop.png" class="img-fluid px-4" alt="Fish Shop">
                            </div>
                            <!--/First column-->

                            <!--Second column-->
                            <div class="col-lg-3 col-md-6 d-flex align-items-center justify-content-center">
                                <img src="image/Fresh Mart.png" class="img-fluid px-4" alt="Fresh Mart">
                            </div>
                            <!--/Second column-->

                            <!--Third column-->
                            <div class="col-lg-3 col-md-6 d-flex align-items-center justify-content-center">
                                <img src="image/Fresh Meat.png" class="img-fluid px-4" alt="Fresh Meat">
                            </div>
                            <!--/Third column-->

                            <!--Fourth column-->
                            <div class="col-lg-3 col-md-6 d-flex align-items-center justify-content-center">
                                <img src="image/FreshBakery.png" class="img-fluid px-4" alt="Fresh Bakery">
                            </div>
                            <!--/Fourth column-->

                        </div>
                        <!--/Grid row-->
                    </div>
                    <!-- Second slide -->

                    <!-- Third slide -->
                    <div class="carousel-item">
                        <!--Grid row-->
                        <div class="row">

                            <!--First column-->
                            <div class="col-lg-3 col-md-6 d-flex align-items-center justify-content-center">
                                <img src="image/FreshDeli.png" class="img-fluid px-4" alt="Fresh Deli">
                            </div>
                            <!--/First column-->

                            <!--Second column-->
                            <div class="col-lg-3 col-md-6 d-flex align-items-center justify-content-center">
                                <img src="image/FreshBakery.png" class="img-fluid px-4" alt="Fresh Bakery">
                            </div>
                            <!--/Second column-->

                            <!--Third column-->
                            <div class="col-lg-3 col-md-6 d-flex align-items-center justify-content-center">
                                <img src="image/Fresh Mart.png" class="img-fluid px-4" alt="Fresh Mart">
                            </div>
                            <!--/Third column-->

                            <!--Fourth column-->
                            <div class="col-lg-3 col-md-6 d-flex align-items-center justify-content-center">
                                <img src="image/FishShop.png" class="img-fluid px-4" alt="Fish Shop">
                            </div>
                            <!--/Fourth column-->

                        </div>
                        <!--/Grid row-->
                    </div>
                    <!-- Third slide -->
                </div>

            </div>
            <!--trader  Logo carousel -->

        </section>

    </div>
    <!--buzz-->
</body>
<?php include 'footer.php';?>
<style>
.product-card {
    position: relative;
    border: 1px solid #333;
    background-color: #f1f1f1;
    border-radius: 5px;
    margin-bottom: 8px;
    padding: 20px;
    text-align: center;
}

.overlay {
    position: absolute;
    bottom: 0;
    left: 0.5;
    right: 1;
    top: 0;
    background-color: #008CBA;
    opacity: 75%;
    overflow: hidden;
    width: 85%;
    height: 56%;
    -webkit-transform: scale(0);
    -ms-transform: scale(0);
    transform: scale(0);
    -webkit-transition: .3s ease;
    transition: .3s ease;
}

.col-md-4:hover .overlay {
    -webkit-transform: scale(1);
    -ms-transform: scale(1);
    transform: scale(1);
}

.text {
    color: black;
    font-size: 20px;
    position: absolute;
    top: 20%;
    left: 50%;
    -webkit-transform: translate(-50%, -50%);
    -ms-transform: translate(-50%, -50%);
    transform: translate(-50%, -50%);
    text-align: center;
}

.text-info1 {
    color: black;
    font-size: 15px;
    position: absolute;
    top: 60%;
    left: 50%;
    -webkit-transform: translate(-50%, -50%);
    -ms-transform: translate(-50%, -50%);
    transform: translate(-50%, -50%);
    text-align: center;
}
</style>