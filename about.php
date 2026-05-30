<?php 
include 'include/header.php';
?>

    <!--   Title  -->

    <section class="our-menu sec-pad bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-10 offset-md-1">
                    <div class="text-center head1 pt-5">
                        <h1 class="page-title" data-aos="fade-up" data-aos-delay="0">About Our Restaurant</h1>
                        <!-- <p class="mb-0" data-aos="fade-up" data-aos-delay="100">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Fugiat, quas voluptatem cupiditate praesentium commodi magnam eligendi dicta aliquam rem. Maiores eos placeat earum quo culpa totam
                        </p> -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--   Title  End -->

    <!-- About Section -->

    <section class="home-about sec-pad">
    <div class="container">
        <div class="row flex align-items-center justify-content-between">
            <div class="col-md-6">
                <div class="img-collage-wrap">
                    <img class="first" src="./assets/images/v1.jpeg" alt="" data-aos="fade-up" data-aos-delay="0">
                    <img class="second" src="./assets/images/v3.jpeg" alt="" data-aos="fade-up" data-aos-delay="100">
                    <img class="third" src="./assets/images/v2.jpeg" alt="" data-aos="fade-up" data-aos-delay="200">
                </div>
            </div>
            <div class="col-md-6">
                <h2 class="mb-4 font-heading f-40" data-aos="fade-up" data-aos-delay="0">
                    About Voyage
                </h2>

                <h4 class="mb-4" data-aos="fade-up" data-aos-delay="100">
                 A Perfect Destination for Multicuisine Dining & Memorable Celebrations Since 30th August 2024
                </h4>

                <p data-aos="fade-up" data-aos-delay="200">
                   Welcome to Voyage, where flavors from around the world come together under one roof. Since 2024, we have been serving delicious multicuisine dishes that satisfy every taste – from traditional Indian delicacies to popular global cuisines. What started as a small dining space has grown into a favorite destination for families, friends, and food lovers who seek quality, taste, and a warm ambiance.
                </p>

                <p data-aos="fade-up" data-aos-delay="300">
                  Voyage is not just about food – it’s about creating unforgettable moments. We offer table booking and dedicated spaces for all kinds of celebrations, including birthday parties, marriage functions, receptions, and corporate events. With a perfect blend of great food, elegant atmosphere, and personalized service, we ensure that every occasion becomes special and memorable for you and your guests.
                </p>
            </div>
        </div>
    </div>
</section>

    <!-- About Section End -->

    <!-- Gallery  -->

    <section class="sec-pad pt-0">
        <div class="container my-5">
            <div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-md-4">
                <div class="col" data-aos="fade-up" data-aos-delay="0">
                    <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal">
                        <img src="./assets/images/voyagehaldi.jpeg" class="img-fluid" alt="Restaurant">
                    </div>
                </div>
                <div class="col" data-aos="fade-up" data-aos-delay="100">
                    <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal">
                        <img src="./assets/images/v1.jpeg" class="img-fluid" alt="Restaurant">
                    </div>
                </div>
                <div class="col" data-aos="fade-up" data-aos-delay="200">
                    <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal">
                        <img src="./assets/images/v2.jpeg" class="img-fluid" alt="Restaurant">
                    </div>
                </div>
                <div class="col" data-aos="fade-up" data-aos-delay="300">
                    <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal">
                        <img src="./assets/images/v3.jpeg" class="img-fluid" alt="Restaurant">
                    </div>
                </div>
                <div class="col" data-aos="fade-up" data-aos-delay="400">
                    <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal">
                        <img src="./assets/images/v4.jpeg" class="img-fluid" alt="Restaurant">
                    </div>
                </div>
                <div class="col" data-aos="fade-up" data-aos-delay="500">
                    <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal">
                        <img src="./assets/images/reception.jpeg" class="img-fluid" alt="Restaurant">
                    </div>
                </div>
                <div class="col" data-aos="fade-up" data-aos-delay="600">
                    <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal">
                        <img src="./assets/images/corporate.jpeg" class="img-fluid" alt="Restaurant">
                    </div>
                </div>
                <div class="col" data-aos="fade-up" data-aos-delay="700">
                    <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal">
                        <img src="./assets/images/v7.jpeg" class="img-fluid" alt="Restaurant">
                    </div>
                </div>

            </div>
        </div>

        <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content bg-transparent border-0">
                    <div class="modal-body p-0">
                        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" style="z-index: 1060;" data-bs-dismiss="modal" aria-label="Close"></button>

                        <div id="galleryCarousel" class="carousel slide" data-bs-interval="false">
                            <div class="carousel-inner" id="carouselInner">
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <!-- Gallery  End -->

    <?php
include 'include/footer.php';
?>