 <?php include 'includes/header.php'; ?>

 <?php include 'includes/navbar.php'; ?>

 <!-- 1) Hero Banner / Slider -->

 <section class="mb-5">
     <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
         <div class="carousel-indicators">
             <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
             <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
             <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
             <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
             <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4"></button>
             <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="5"></button>


         </div>

         <div class="carousel-inner">

             <!-- 1st Slide -->
             <div class="carousel-item active hero-slide">
                 <img src="assets/banners/genz.png" class="d-block w-100  object-fit-cover" alt="End of Season Sale banner image">
                 <div class="carousel-caption text-start">
                     <!-- <h1 class="fw-bold">End of Season Sale</h1> -->
                     <!-- <p class="lead">Flat 50% off • Limited time</p> -->
                     <a href="genz.php" class="btn btn-lg btn-outline-none px-4 rounded-pill" style="color: lightcyan;background-color:green">
                         Shop Now
                     </a>
                 </div>
             </div>

             <!-- 2nd Slide -->
             <div class="carousel-item hero-slide">
                 <img src="assets/banners/slider_3.avif" class="d-block w-100" alt="New Arrivals banner image">
                 <div class="carousel-caption">
                     <h1 class="fw-bold">New Arrivals</h1>
                     <p class="lead">Fresh styles just dropped</p>
                     <a href="new.php" class="btn btn-light px-4 rounded-pill">Explore</a>
                 </div>
             </div>

             <!-- 3rd Slide -->
             <div class="carousel-item hero-slide">
                 <img src="assets/banners/slider_5.jpg" class="d-block w-100" alt="Premium Collection banner image">
                 <div class="carousel-caption text-end">
                     <h1 class="fw-bold">Premium Collection</h1>
                     <p class="lead">Handpicked luxury brands</p>
                     <a href="premium.php" class="btn btn-info px-4 rounded-pill">Discover</a>
                 </div>
             </div>

             <!-- 4th Slide -->
             <div class="carousel-item hero-slide">
                 <img src="assets/banners/lady.png" class="d-block w-100  " alt="Festive Collection Banner">
                 <div class="carousel-caption text-start">
                     <!-- <h1 class="fw-bold">Festive Collection 2025</h1>
                     <p class="lead">Celebrate in style • Exclusive ethnic wear</p>  -->
                     <!-- <a href="collection.php" class="btn btn-info   rounded-pill ">Check Now</a> -->
                 </div>
             </div>
             <!-- 5th Slide -->
             <div class="carousel-item hero-slide">
                 <img src="assets/banners/slider6.avif" class="d-block w-100" alt="Winter Sale Banner">
                 <div class="carousel-caption text-start">
                     <!-- <h1 class="fw-bold">Winter Sale</h1>
                     <p class="lead">Upto 40% Off • Jackets & Sweaters</p> -->
                     <a href="winter.php" class="btn btn-info px-4 rounded-pill">Explore</a>
                 </div>
             </div>

             <!-- 6th Slide -->
             <div class="carousel-item hero-slide">
                 <img src="assets/banners/slider_4.jpg" class="d-block w-100" alt="Luxury Fashion Banner">
                 <div class="carousel-caption text-start">
                     <h1 class="fw-bold">Luxury Fashion</h1>
                     <p class="lead">Premium • Timeless • Elegant</p>
                     <a href="luxury.php" class="btn btn-info px-4 rounded-pill">Discover</a>
                 </div>
             </div>

         </div>



         <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
             <span class="carousel-control-prev-icon"></span>
         </button>
         <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
             <span class="carousel-control-next-icon"></span>
         </button>
     </div>
 </section>

<!-- 2) Shop by Category -->
<section class="container mb-5 mt-5">
  <h2 class="section-title mb-3">Shop by Category</h2>
  <div class="row g-4 row-cols-2 row-cols-md-4">
    <!-- Category Card -->
    <div class="col">
      <a href="user/category.php?id=men" class="tile d-block">
        <div class="tile-card">
          <img src="uploads/1755254977_m2.jpg" alt="Men">
        </div>
        <div class="caption text-center mt-2">
          <h6 class="mb-0">Men</h6>
        </div>
      </a>
    </div>

    <div class="col">
      <a href="category.php?id=women" class="tile d-block">
        <div class="tile-card">
          <img src="uploads/1754739091_work wear.jpg" alt="Women">
        </div>
        <div class="caption text-center mt-2">
          <h6 class="mb-0">Women</h6>
        </div>
      </a>
    </div>

    <div class="col">
      <a href="category.php?id=kids" class="tile d-block">
        <div class="tile-card">
          <img src="uploads/1754739166_kids2.jpg" alt="Kids">
        </div>
        <div class="caption text-center mt-2">
          <h6 class="mb-0">Kids</h6>
        </div>
      </a>
    </div>

    <div class="col">
      <a href="category.php?id=footwear" class="tile d-block">
        <div class="tile-card">
          <img src="uploads/1754977191_streetwaer.jpg" alt="Genz">
        </div>
        <div class="caption text-center mt-2">
          <h6 class="mb-0">GenZ</h6>
        </div>
      </a>
    </div>
  </div>
</section>


 <!-- 3) Trending Brands (logo strip – Myntra style) -->

 <section class="container mb-5 mt-5">
     <h2 class="section-title mb-3">Trending Brands</h2>
     <div class="brand-strip p-2 d-flex gap-3">
         <!-- Repeat brand items -->
         <a href="brand.php?b=blackberry" class="brand">
             <img src="assets/brand/blackberry.png" class="object-fit-cover mt-3 mb-3"  alt="blackberry" height="55" width="150">
         </a>
         <a href="brand.php?b=allensolly" class="brand">
             <img src="assets/brand/allensolly.png"  class="object-fit-cover mt-3 mb-3" alt="Adidas" height="55" width="150">
         </a>
         <a href="brand.php?b=zara" class="brand">
             <img src="assets/brand/zara.png" alt="zara" class="object-fit-cover mt-3 mb-3"  height="55" width="150">
         </a>
         <a href="brand.php?b=H&M" class="brand">
             <img src="assets/brand/hm.jpeg" alt="H&M" class="object-fit-cover mt-3 mb-3"  height="55" width="150">
         </a>
         <a href="brand.php?b=Levis" class="brand">
             <img src="assets/brand/levis.png" alt="Levis" class="object-fit-cover mt-3 mb-3"  height="55" width="150">
         </a>
         <!-- <a href="brand.php?b=Levis" class="brand">
             <img src="assets/brand/sparky.png" alt="sparky" class="object-fit-cover mt-3 mb-3"  height="55" width="150">
         </a> -->
         
     </div>
 </section>


 <!-- 4) Deals of the Day / Hot Offers (+ countdown) -->
 <section class="container mb-5">
     <div class="d-flex justify-content-between align-items-end">
         <h2 class="section-title mb-3">Deals of the Day</h2>
         <div class="text-muted">Ends in: <span id="dealTimer">--:--:--</span></div>
     </div>

     <div class="row g-3 row-cols-2 row-cols-md-4">
         <!-- Deal card -->
         <div class="col">
             <div class="card product-card">
                 <span class="badge badge-sale position-absolute m-2">-50%</span>
                 <img src="uploads/products/nike.jpeg" class="card-img-top" alt="">
                 <div class="card-body">
                     <h6 class="card-title mb-1">Men's Running Shoes</h6>
                     <div><span class="price">₹2,499</span> <span class="old ms-2">₹4,999</span></div>
                 </div>
             </div>
         </div>
         <!-- Repeat 3–7 more -->
         <div class="col">
             <div class="card product-card">
                 <span class="badge badge-sale position-absolute m-2">-55%</span>
                 <img src="uploads/products/hoddy.jpeg" class="card-img-top" alt="">
                 <div class="card-body">
                     <h6 class="card-title mb-1">Women's Hoddy </h6>
                     <div><span class="price">₹1,499</span> <span class="old ms-2">₹2,999</span></div>
                 </div>
             </div>
         </div>

         <div class="col">
             <div class="card product-card">
                 <span class="badge badge-sale position-absolute m-2">-50%</span>
                 <img src="uploads/products/ki.jpeg" class="card-img-top" alt="">
                 <div class="card-body">
                     <h6 class="card-title mb-1">Kids Girl Frock Wear</h6>
                     <div><span class="price">₹2,499</span> <span class="old ms-2">₹3,999</span></div>
                 </div>
             </div>
         </div>

         <div class="col">
             <div class="card product-card">
                 <span class="badge badge-sale position-absolute m-2">-70%</span>
                 <img src="uploads/products/genz.jpeg" class="card-img-top" alt="">
                 <div class="card-body">
                     <h6 class="card-title mb-1">Genz Oversize Tshirt</h6>
                     <div><span class="price">₹1,499</span> <span class="old ms-2">2999</span></div>
                 </div>
             </div>
         </div>
     </div>
 </section>

 <!-- 5) Trending Now / Popular Picks (horizontal product strip) -->
 <section class="container mb-5">
     <div class="d-flex justify-content-between align-items-center">
         <h2 class="section-title mb-3">Trending Now</h2>
         <a href="trending.php" class="btn btn-outline-dark btn-sm">View All</a>
     </div>

     <div class="strip pb-2">
         <!-- Repeat product mini-cards -->
         <div class="card product-card">
             <img src="uploads/products/tshirt.jpeg" class="card-img-top" alt="">
             <div class="card-body p-2">
                 <div class="small text-truncate">Printed Cotton T-Shirt</div>
                 <div class="small"><span class="price">₹699</span> <span class="old ms-1">₹999</span></div>
             </div>
         </div>

         <div class="card product-card">
             <img src="uploads/products/1755433440_men.jpg" class="card-img-top" alt="">
             <div class="card-body p-2">
                 <div class="small text-truncate">Slim Fit Jeans</div>
                 <div class="small"><span class="price">₹1,499</span> <span class="old ms-1">₹2,299</span></div>
             </div>
         </div>
         <!-- Add 10–15 items as needed -->
         <div class="card product-card">
             <img src="uploads/products/1755433440_men.jpg" class="card-img-top" alt="">
             <div class="card-body p-2">
                 <div class="small text-truncate">Slim Fit Jeans</div>
                 <div class="small"><span class="price">₹1,499</span> <span class="old ms-1">₹2,299</span></div>
             </div>
         </div>

         <div class="card product-card">
             <img src="uploads/products/1755433440_men.jpg" class="card-img-top" alt="">
             <div class="card-body p-2">
                 <div class="small text-truncate">Slim Fit Jeans</div>
                 <div class="small"><span class="price">₹1,499</span> <span class="old ms-1">₹2,299</span></div>
             </div>
         </div>

         <div class="card product-card">
             <img src="uploads/products/1755433440_men.jpg" class="card-img-top" alt="">
             <div class="card-body p-2">
                 <div class="small text-truncate">Slim Fit Jeans</div>
                 <div class="small"><span class="price">₹1,499</span> <span class="old ms-1">₹2,299</span></div>
             </div>
         </div>

         
     </div>
 </section>

 <!-- 6) New Arrivals (grid) -->
 <section class="container mb-5">
     <div class="d-flex justify-content-between align-items-center">
         <h2 class="section-title mb-3">New Arrivals</h2>
         <a href="new.php" class="btn btn-outline-dark btn-sm">View All</a>
     </div>

     <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5">
         <!-- Repeat product card -->
         <div class="col">
             <div class="card product-card">
                 <img src="uploads/products/1756187952_a.jpg" class="card-img-top" alt="">
                 <div class="card-body">
                     <h6 class="card-title text-truncate">Linen Casual Shirt</h6>
                     <div class="d-flex justify-content-between align-items-center">
                         <div class="price">₹1,199</div>
                         <button class="btn btn-sm btn-outline-dark"><i class="bi bi-bag"></i></button>
                     </div>
                 </div>
             </div>
         </div>
         <!-- … -->
         <div class="col">
             <div class="card product-card">
                 <img src="uploads/products/1756187952_a.jpg" class="card-img-top" alt="">
                 <div class="card-body">
                     <h6 class="card-title text-truncate">Linen Casual Shirt</h6>
                     <div class="d-flex justify-content-between align-items-center">
                         <div class="price">₹1,199</div>
                         <button class="btn btn-sm btn-outline-dark"><i class="bi bi-bag"></i></button>
                     </div>
                 </div>
             </div>
         </div>


     </div>
 </section>

 <!-- 7) Shop by Occasion / Theme (banner grid) -->
 <section class="container mb-5">
     <h2 class="section-title mb-3">Shop by Occasion</h2>
     <div class="row g-3">
         <div class="col-12 col-md-6">
             <a class="banner d-block" href="collection.php?c=festive">
                 <img src="assets/banners/fes.png" alt="no image">
                 <div class="overlay"></div>
                 <div class="content mt-5">
                     <h3 class="fw-bold">Festive Collection</h3>
                     <p >Ethnic wear for celebrations</p>
                     <span class="btn btn-info rounded-pill px-3">Explore</span>
                 </div>
             </a>
         </div>
         <div class="col-12 col-md-6">
             <a class="banner d-block" href="collection.php?c=workwear">
                 <img src="assets/banners/workwear.png" alt="no" class="object-fit-cover" height="">
                 <div class="overlay"></div>
                 <div class="content mt-5">
                     <h3 class="fw-bold">Workwear Essentials</h3>
                     <p>Smart & comfortable fits</p>
                     <span class="btn btn-light rounded-pill px-3">Shop Now</span>
                 </div>
             </a>
         </div>
     </div>
 </section>

 <!-- 8) Top Categories / Essentials (quick tiles) -->
 <section class="container mb-5">
     <h2 class="section-title mb-3">Top Essentials</h2>
     <div class="row g-3 row-cols-2 row-cols-md-4 row-cols-xl-6">
         <div class="col">
             <a href="search.php?q=tshirts" class="tile d-block">
                 <img src="assets/essentials/tshirt.jpg" alt="">
                 <div class="caption">
                     <h6 class="mb-0">T-Shirts</h6>
                 </div>
             </a>
         </div>
         <div class="col">
             <a href="search.php?q=jeans" class="tile d-block">
                 <img src="assets/essentials/jeans.jpg" alt="">
                 <div class="caption">
                     <h6 class="mb-0">Jeans</h6>
                 </div>
             </a>
         </div>
         <div class="col">
             <a href="search.php?q=shirts" class="tile d-block">
                 <img src="assets/essentials/shirt.jpg" alt="">
                 <div class="caption">
                     <h6 class="mb-0">Shirts</h6>
                 </div>
             </a>
         </div>
         <div class="col">
             <a href="search.php?q=sneakers" class="tile d-block">
                 <img src="assets/essentials/sneakers.jpg" alt="">
                 <div class="caption">
                     <h6 class="mb-0">Sneakers</h6>
                 </div>
             </a>
         </div>
     </div>
 </section>

 <!-- 9) Exclusive / Premium Collections (dark banner) -->
 <section class="container mb-5">
     <div class="banner">
         <img src="assets/banners/premium.jpg" alt="">
         <div class="overlay"></div>
         <div class="content">
             <h2 class="fw-bold display-6">Exclusive • Premium Edit</h2>
             <p class="lead">Curated luxury fashion & accessories</p>
             <a href="premium.php" class="btn btn-info px-4 rounded-pill">Discover Now</a>
         </div>
     </div>
 </section>


 <!-- 10) Recommended for You (placeholder grid) -->
 <section class="container mb-5">
     <div class="d-flex justify-content-between align-items-center">
         <h2 class="section-title mb-3">Recommended for You</h2>
         <a href="recommended.php" class="btn btn-outline-dark btn-sm">Refresh</a>
     </div>

     <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-lg-5">
         <!-- Dynamically fill based on user/session; static examples: -->
         <div class="col">
             <div class="card product-card">
                 <img src="assets/products/rec1.jpg" class="card-img-top" alt="">
                 <div class="card-body">
                     <h6 class="card-title text-truncate">Athleisure Hoodie</h6>
                     <div class="d-flex justify-content-between align-items-center">
                         <div class="price">₹1,699</div>
                         <button class="btn btn-sm btn-outline-dark"><i class="bi bi-heart"></i></button>
                     </div>
                 </div>
             </div>
         </div>
         <!-- … -->
         <div class="col">
             <div class="card product-card">
                 <img src="assets/products/rec1.jpg" class="card-img-top" alt="">
                 <div class="card-body">
                     <h6 class="card-title text-truncate">Athleisure Hoodie</h6>
                     <div class="d-flex justify-content-between align-items-center">
                         <div class="price">₹1,699</div>
                         <button class="btn btn-sm btn-outline-dark"><i class="bi bi-heart"></i></button>
                     </div>
                 </div>
             </div>
         </div>

         <div class="col">
             <div class="card product-card">
                 <img src="assets/products/rec1.jpg" class="card-img-top" alt="">
                 <div class="card-body">
                     <h6 class="card-title text-truncate">Athleisure Hoodie</h6>
                     <div class="d-flex justify-content-between align-items-center">
                         <div class="price">₹1,699</div>
                         <button class="btn btn-sm btn-outline-dark"><i class="bi bi-heart"></i></button>
                     </div>
                 </div>
             </div>
         </div>

         <div class="col">
             <div class="card product-card">
                 <img src="assets/products/rec1.jpg" class="card-img-top" alt="">
                 <div class="card-body">
                     <h6 class="card-title text-truncate">Athleisure Hoodie</h6>
                     <div class="d-flex justify-content-between align-items-center">
                         <div class="price">₹1,699</div>
                         <button class="btn btn-sm btn-outline-dark"><i class="bi bi-heart"></i></button>
                     </div>
                 </div>
             </div>
         </div>

         <div class="col">
             <div class="card product-card">
                 <img src="assets/products/rec1.jpg" class="card-img-top" alt="">
                 <div class="card-body">
                     <h6 class="card-title text-truncate">Athleisure Hoodie</h6>
                     <div class="d-flex justify-content-between align-items-center">
                         <div class="price">₹1,699</div>
                         <button class="btn btn-sm btn-outline-dark"><i class="bi bi-heart"></i></button>
                     </div>
                 </div>
             </div>
         </div>

     </div>
 </section>


 <!-- 11) Big Sale Banner (CTA) -->
 <section class="container mb-5">
     <div class="banner">
         <img src="assets/banners/big-sale.jpg" alt="">
         <div class="overlay"></div>
         <div class="content">
             <h2 class="fw-bold display-5">Mega Weekend Sale</h2>
             <p class="lead mb-3">Up to 70% Off • Extra 10% with Cards</p>
             <a href="sale.php" class="btn btn-light px-4 rounded-pill">Grab Deals</a>
         </div>
     </div>
 </section>



 <?php include 'includes/footer.php'; ?>