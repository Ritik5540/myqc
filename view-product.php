 <?php include "header.php"; ?>


<!-- Begin Page Content -->
<section class="user-panel-body py-5">
  <div class="container">
    <div class="row">
      <!-- Left Sidebar -->
      <div class="col-xl-3 col-sm-4">
        <div class="user-panel-body-left">
          <div class="bg-white rounded p-4 mb-4 text-center shadow-sm">
            <img class="mb-3 mt-2 user-info-img" alt="User " src="images/img/logo.jpg">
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
            <a href="view-product.php"><i class="icofont-sale-discount"></i>View-Product</a> <!-- Changed from View-Product to Edit-Product -->
            <a href="index.php"><i class="icofont-building"></i> Logout</a>
          </div>
        </div>
      </div>

      <!-- Product Table -->
      <div class="col-xl-9 col-sm-8">
        <div class="table-responsive">
          <table class="table table-bordered align-middle">
            <thead class="table-light">
              <tr>
                <th scope="col">Product Photo</th>
                <th scope="col">Product Name</th>
                <th scope="col">Market Price</th>
                <th scope="col">Selling Price</th>
                <th scope="col">SKU Code</th>
                <th scope="col">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><img src="https://storage.googleapis.com/a1aa/image/f038a643-4728-420b-d742-6894e730bbe2.jpg" alt="Blue Backpack" class="img-fluid" width="64"></td>
                <td>Blue Backpack</td>
                <td>$25.00</td>
                <td>$17.90</td>
                <td>SKU12345</td>
                <td><a href="view-product-detaial.php" class="btn btn-warning btn-sm">View-Product</a></td>
              </tr>
              <tr>
                <td><img src="https://storage.googleapis.com/a1aa/image/a6882ce0-4c59-4e18-643f-ff8e4038637f.jpg" alt="Portable Speaker" class="img-fluid" width="64"></td>
                <td>Portable Speaker</td>
                <td>$30.00</td>
                <td>$17.90</td>
                <td>SKU67890</td>
                <td><a href="view-product-detaial.php" class="btn btn-warning btn-sm">View-Product</a></td>
              </tr>
              <tr>
                <td><img src="https://storage.googleapis.com/a1aa/image/9cc5e1c4-1243-49e5-cf4f-1cd23eaf9d41.jpg" alt="Black Gentle Belt" class="img-fluid" width="64"></td>
                <td>Black Gentle Belt</td>
                <td>$22.00</td>
                <td>$17.90</td>
                <td>SKU11223</td>
                <td><a href="view-product-detaial.php" class="btn btn-warning btn-sm">View-Product</a></td>
              </tr>
              <tr>
                <td><img src="https://storage.googleapis.com/a1aa/image/da795edd-49f3-4f6c-2f1d-3610f2823f48.jpg" alt="Red Sports Shoes" class="img-fluid" width="64"></td>
                <td>Red Sports Shoes</td>
                <td>$45.00</td>
                <td>$39.99</td>
                <td>SKU33445</td>
                <td><a href="view-product-detaial.php" class="btn btn-warning btn-sm">View-Product</a></td>
              </tr>
              <tr>
                <td><img src="https://storage.googleapis.com/a1aa/image/9373a07f-9b58-4d9b-c963-0d9e57c66e9e.jpg" alt="Ceramic Coffee Mug" class="img-fluid" width="64"></td>
                <td>Ceramic Coffee Mug</td>
                <td>$12.00</td>
                <td>$9.99</td>
                <td>SKU55667</td>
                <td><a href="view-product-detaial.php" class="btn btn-warning btn-sm">View-Product</a></td>
              </tr>
              <tr>
                <td><img src="https://storage.googleapis.com/a1aa/image/88e629e7-5374-4c70-e4da-7380f09bcdea.jpg" alt="Wireless Headphones" class="img-fluid" width="64"></td>
                <td>Wireless Headphones</td>
                <td>$60.00</td>
                <td>$49.99</td>
                <td>SKU77889</td>
                <td><a href="view-product-detaial.php" class="btn btn-warning btn-sm">View-Product</a></td>
              </tr>
              <tr>  
                <td><img src="https://storage.googleapis.com/a1aa/image/0d651cac-17b3-491a-7446-b895e1c4cd21.jpg" alt="Sunglasses" class="img-fluid" width="64"></td>
                <td>Sunglasses</td>
                <td>$35.00</td>
                <td>$29.99</td>
                <td>SKU99112</td>
                <td><a href="view-product-detaial.php" class="btn btn-warning btn-sm">View-Product</a></td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="mt-4 d-flex justify-content-end">
        <a href="order.php"><button type="button" class="btn btn-secondary w-20 w-sm-50" id="update-cart">ORDER NOW</button></a>
      </div>
      </div>
    </div>
  </div>
</section>


<?php include "footer.php"; ?>
