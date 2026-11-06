<?php include'Header.php';?>
<br>
<br>
<br>
<br>

<body>
    <div class="container">

        <!-- Hero Section -->
        <section class="hero animated fadeIn scrollable">
            <div class="background-image" style="background-image: url(image/bg_2.jpg);"></div>
            <div class="hero-content-area" style="color:black;">
                    <h1>About Cleck E-market</h1>
                    <p>Food from shops in Cleckhuddersfax.</p>
            </div>
        </section>
        <section>
            <div class="container px-lg-5">
                <div class="row mx-lg-n5 d-flex">
                    <div class="col py-3 px-lg-5">
                        <div>
                            <img src="image/about.jpg" alt="Shop produce" style="display:flex; width:500px; max-width:100%; height:auto;">
                        </div>
                    </div>
                    <div class="col py-3 px-lg-5">
                        <div class="row justify-content-start py-5">
                            <div class="col-md-12 heading-section ftco-animate">

                                <h2 class="mb-4">Shops</h2>
                                <p>These traders list products on Cleck E-market.</p>
                                <div class="container mt-3">
                                    <p class="mt-3"><a class="btn btn-info btn-block" href="product.php">Fresh Mart</a></p>
                                    <p class="mt-3"><a class="btn btn-info btn-block" href="product.php">Fresh Meat</a></p>
                                    <p class="mt-3"><a class="btn btn-info btn-block" href="product.php">Fresh Bakery</a></p>
                                    <p class="mt-3"><a class="btn btn-info btn-block" href="product.php">Fish Shop</a></p>
                                    <p class="mt-3"><a class="btn btn-info btn-block" href="product.php">Fresh Deli</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>




    </div>

    <style>
    /*Hero Styles*/
    *General Styles*/ * {
        margin: 0;
        padding: 0;

    }

    html {
        font: normal 16px sans-serif;
    }

    section {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 100px 80px;
    }




    section h3.title {
        text-transform: capitalize;
        font: bold 32px "Open Sans", sans-serif;
        margin-bottom: 30px;
        text-align: center;
    }



    @media (max-width: 500px) {
        section {
            padding: 50px 20px;
        }
    }

    .hero {
        position: relative;
        justify-content: center;
        text-align: center;
        min-height: 60vh;
        color: white;
    }

    .hero-content-area {
        opacity: 1;
        margin-top: 200px;
        animation: 1s slidein 0.5s forwards;
    }

    .hero .background-image {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        z-index: -1;

    }

    .hero h1 {
        font: bold 60px;
        margin-bottom: 15px;

    }

    .hero h3 {
        font: normal 28px "Open Sans", sans-serif;
        margin-bottom: 40px;
    }



    @media (max-width: 500px) {
        .hero {
            min-height: 500px;
        }

        .hero h1 {
            font-size: 48px;
        }

        .hero h3 {
            font-size: 24px;
        }

    }

    /*Hero Styles*/

    cta-100 {
        margin-top: 100px;
        padding-left: 8%;
        padding-top: 7%;
    }

    .col-md-4 {
        padding-bottom: 20px;
    }

    .white {
        color: #fff !important;
    }

    .mt {
        float: left;
        margin-top: -20px;
        padding-top: 20px;
    }

    .bg-blue-ui {
        background-color: #708198 !important;
    }

    figure img {
        width: 300px;
    }

    #blogCarousel {
        padding-bottom: 100px;
    }

    .blog .carousel-indicators {
        left: 0;
        top: -50px;
        height: 40%;
    }


    /* The colour of the indicators */

    .blog .carousel-indicators li {
        background: #708198;
        border-radius: 50%;
        width: 18px;
        height: 0px;
    }

    .blog .carousel-indicators .active {
        background: #0fc9af;
    }




    .item-carousel-blog-block {
        outline: medium none;
        padding: 15px;
    }

    .item-box-blog {
        border: 1px solid #dadada;
        text-align: center;
        z-index: 4;
        padding: 20px;
    }

    .item-box-blog-image {
        position: relative;
    }

    .item-box-blog-image figure img {
        width: 100%;
        height: auto;
    }

    .item-box-blog-date {
        position: absolute;
        z-index: 5;
        padding: 4px 20px;
        top: -20px;
        right: 8px;
        background-color: #41cb52;
    }

    .item-box-blog-date span {
        color: #fff;
        display: block;
        text-align: center;
        line-height: 1.2;
    }

    .item-box-blog-date span.mon {
        font-size: 18px;
    }

    .item-box-blog-date span.day {
        font-size: 16px;
    }

    .item-box-blog-body {
        padding: 10px;
    }

    .item-heading-blog a h5 {
        margin: 0;
        line-height: 1;
        text-decoration: none;
        transition: color 0.3s;
    }

    .item-box-blog-heading a {
        text-decoration: none;
    }

    .item-box-blog-data p {
        font-size: 13px;
    }

    .item-box-blog-data p i {
        font-size: 12px;
    }

    .item-box-blog-text {
        max-height: 100px;
        overflow: hidden;
    }

    .mt-10 {
        float: left;
        margin-top: -10px;
        padding-top: 10px;
    }

    .btn.bg-blue-ui.white.read {
        cursor: pointer;
        padding: 4px 20px;
        float: left;
        margin-top: 10px;
    }

    .btn.bg-blue-ui.white.read:hover {
        box-shadow: 0px 5px 15px inset #4d5f77;
    }
    </style>

    <script>
    $(document).ready(function() {
                $('.btn btn-info btn-block').popover({
                    title: "Header",
                    content: "Blabla",
                    animation: true
                });
    </script>
</body>
<?php include'footer.php';?>