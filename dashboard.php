 <?php include "header.php"; ?>

<!-- Begin Page Content -->
<section class="user-panel-body py-5">
  <div class="container">
    <div class="row">
      <!-- Left Sidebar -->
      <div class="col-xl-3 col-sm-4">
        <div class="user-panel-body-left">
          <div class="bg-white rounded p-4 mb-4 text-center shadow-sm">
            <img class="mb-3 mt-2 user-info-img" alt="User" src="images/img/logo.jpg">
            <h6 class="text-black mb-2 text-gray-900">Amit Singh</h6>
            <p class="m-0"><a href="#" class="text-muted">[email&#160;protected]</a></p>
            <p class="mb-3">+91 8979680391</p>
            <a href="index.php">
              <button type="button" class="btn btn-primary btn-block">
                <i class="icofont-logout"></i> Logout
              </button>
            </a>
            <p class="mb-0 mt-3"><a href="#">Edit Profile</a></p>
          </div>

          <div class="user-panel-sidebar-link mb-4 bg-white rounded shadow-sm overflow-hidden">
            <a href="dashboard.php"><i class="icofont-ticket"></i> My-Profile</a>
            <a href="add-product.php"><i class="icofont-fire"></i> Add-Product</a>
            <a href="view-product.php"><i class="icofont-sale-discount"></i> View-Product</a>
            <a href="index.php"><i class="icofont-building"></i> Logout</a>
          </div>
        </div>
      </div>

      <!-- Right Main Content -->
      <div class="col-xl-9 col-sm-8">
        <div class="card shadow border-0 rounded-4 p-4">
          <h1 class="text-center mb-4 text-dark">My-Profile</h1>
          <form id="companyForm">
            <div class="mb-3">
              <label for="companyName" class="form-label">Company Name *</label>
              <input type="text" class="form-control" id="companyName" required>
              <div class="invalid-feedback">Please enter your company name</div>
            </div>

            <div class="mb-3">
              <label for="companyAddress" class="form-label">Company Address *</label>
              <textarea class="form-control" id="companyAddress" rows="3" required></textarea>
              <div class="invalid-feedback">Please enter your company address</div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="companyPhone" class="form-label">Phone Number *</label>
                <input type="tel" class="form-control" id="companyPhone" required>
                <div class="invalid-feedback">Please enter a valid phone number</div>
              </div>
              <div class="col-md-6 mb-3">
                <label for="companyEmail" class="form-label">Email Address *</label>
                <input type="email" class="form-control" id="companyEmail" required>
                <div class="invalid-feedback">Please enter a valid email address</div>
              </div>
            </div>

            <div class="mb-3">
              <label for="googleLocation" class="form-label">Google Location</label>
              <input type="text" class="form-control" id="googleLocation" placeholder="Search for your location">
              <div class="border rounded p-3 text-center my-2 bg-light">
                <i class="fas fa-map-marker-alt fs-3 text-primary d-block mb-2"></i>
                <p class="mb-2">Select your location</p>
                <button type="button" class="btn btn-outline-primary btn-sm" id="openMap">
                  <i class="fas fa-map me-1"></i> Open Map
                </button>
              </div>
            </div>

            <div class="mb-3">
              <label for="websiteUrl" class="form-label">Website URL</label>
              <input type="url" class="form-control" id="websiteUrl" placeholder="https://">
              <div class="invalid-feedback">Please enter a valid URL (https://)</div>
            </div>

            <div class="mb-3">
              <label for="socialMedia" class="form-label">Social Media Links</label>
              <input type="text" class="form-control" id="socialMedia" placeholder="Facebook, Instagram, LinkedIn, etc.">
              <div class="d-flex gap-3 mt-2 fs-5" style="gap:15px;">
                <a href="#" class="text-decoration-none text-primary"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-decoration-none text-danger"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-decoration-none text-info"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="text-decoration-none text-primary"><i class="fab fa-twitter"></i></a>
              </div>
            </div>

            <div class="mb-4">
              <label for="gstNumber" class="form-label">GST Number</label>
              <input type="text" class="form-control" id="gstNumber"
                pattern="[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}">
              <div class="invalid-feedback">Please enter a valid GST number (e.g. 22AAAAA0000A1Z5)</div>
            </div>

            <div class="text-center">
              <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-building me-2"></i>Submit
              </button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include "footer.php"; ?>
