<?php 
  include "includes/head.inc.php";
  include "includes/nav.inc.php";
?>

  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">
        <div class="page-content">
      <div class="position-relative overflow-hidden">
            <div class="d-flex min-vh-100" lc-helper="video-bg">
              <video style="z-index:1;object-fit: cover; object-position: 50% 50%;" class="position-absolute w-100 min-vh-100" autoplay="" preload="" muted="" loop="" playsinline="">
                <!-- adjust object-position to tweak cropping on mobile -->
                <source src="assets/videos/beach.mp4" type="video/mp4">
              </video>
              <div style="z-index:2" class="align-self-center text-center text-light col-md-8 offset-md-2">
                <div class="lc-block mb-4">
                  <div editable="rich">
                    <h1 class="display-1 fw-bolder">Stand Alone Utilities</h1>
                  </div>
                </div>

                <div class="lc-block">
                  <div editable="rich">
                    <p class="lead">Created to support the existing systems in terms of custom reports.</p>
                  </div>
                </div>

              </div>
            </div>
          </div>
           </div>
          </div>
    </div>
  </div>
  
  <!-- <footer>
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <p>Copyright © 2023</p>
        </div>
      </div>
    </div>
  </footer> -->

  
<?php include "includes/footer.inc.php" ?>
