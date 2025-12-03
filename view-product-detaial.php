    <?php include "header.php"; ?>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<nav class="navbar bg-light py-3 mt-3 shadow-lg">
  <div class="container-fluid d-flex flex-wrap align-items-center justify-content-between">
    
    <!-- Location Section -->
    <div class="d-flex align-items-center mb-2 mb-lg-0 col-12 col-lg-auto">
      <i class="fas fa-map-marker-alt me-2 text-danger"></i>
      <span class="location-text small">123 Innovation Drive, Tech Valley, California 94025</span>
    </div>

    <!-- Logo Section -->
    <div class="d-flex align-items-center justify-content-center mb-2 mb-lg-0 col-12 col-lg-auto">
      <div class="logo-img bg-white text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 80px; height: 80px;"><img src="images/img/logo.jpg" alt="logo" style="width: 80px; height: 80px;"></div>
      <div class="company-name fw-bold fs-5">My Qick Creation</div>
    </div>

    <!-- Contact Section -->
    <div class="d-flex flex-column flex-lg-row align-items-center gap-2 col-12 col-lg-auto">
      <a href="tel:+11234567890" class="text-decoration-none d-flex align-items-center">
        <i class="fas fa-phone-alt me-2 text-success"></i>
        <span class="contact-text small">+91 8979680301</span>
      </a>
      <a href="mailto:example@gmail.com" class="text-decoration-none d-flex align-items-center">
        <i class="fas fa-envelope me-2 text-primary"></i>
        <span class="contact-text small">example@gmail.com</span>
      </a>
    </div>

    <!-- Mobile Menu Button -->
    <!-- <div class="d-lg-none col-12 text-end mt-2">
      <button class="btn btn-outline-secondary" id="mobile-menu-btn">
        <i class="fas fa-bars"></i>
      </button>
    </div> -->
    
  </div>
</nav>
<div class="container py-5">
  <div class="row g-5">
    
    <!-- Left: Cart Items -->
    <div class="col-12 col-lg-12">
      <div class="table-responsive">
        <table class="table align-middle">
          <thead class="border-bottom " style="font-size:30px;">
            <tr>
              <th scope="col">PRODUCT</th>
              <th scope="col">NAME</th>
              <th scope="col">PRICE</th>
              <th scope="col">QUANTITY</th>
              <th scope="col">SUBTOTAL</th>
            </tr>
          </thead>
          <tbody id="cart-items" style="font-size:20px;  ">
            <tr data-price="17.9">
              <td class="d-flex align-items-center gap-3">
                <img src="https://storage.googleapis.com/a1aa/image/90c1e7f6-3c8e-4b56-b172-d5b8a5adec72.jpg" class="img-thumbnail" style="width:150px; height: 150px;" alt="Men Watch">
              </td>
              <td><span>Men Bag</span></td>
              <td>$17.90</td>
              <td>
                <div class="d-inline-flex border">
                  <button class="btn btn-light btn-decrease border-end">−</button>
                  <div class="px-3 py-2 fw-bold quantity">1</div>
                  <button class="btn btn-light btn-increase">+</button>
                </div>
              </td>
              <td class="fw-bold subtotal">$17.90</td>
            </tr>
            <tr data-price="17.9">
              <td class="d-flex align-items-center gap-3">
                <img src="https://storage.googleapis.com/a1aa/image/dbfe4e75-6a3e-4290-68e2-297f8023e8f5.jpg" class="img-thumbnail" style="width:150px; height: 150px;" alt="Men Watch">
              </td>
              <td><span>Men Watch</span></td>
              <td>$17.90</td>
              <td>
                <div class="d-inline-flex border">
                  <button class="btn btn-light btn-decrease border-end">−</button>
                  <div class="px-3 py-2 fw-bold quantity">1</div>
                  <button class="btn btn-light btn-increase">+</button>
                </div>
              </td>
              <td class="fw-bold subtotal">$17.90</td>
            </tr>
            <tr data-price="17.9">
              <td class="d-flex align-items-center gap-3">
                <img src="https://storage.googleapis.com/a1aa/image/9383ee62-e9aa-486b-908a-a89bd9e4255c.jpg" class="img-thumbnail" style="width:150px; height:150px;" alt="Men Black Gentle Belt">
              </td>
              <td><span>Men Black Gentle Belt</span></td>
              <td>$17.90</td>
              <td>
                <div class="d-inline-flex border">
                  <button class="btn btn-light btn-decrease border-end">−</button>
                  <div class="px-3 py-2 fw-bold quantity">1</div>
                  <button class="btn btn-light btn-increase">+</button>
                </div>
              </td>
              <td class="fw-bold subtotal">$17.90</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Order Now Button -->
      <div class="mt-4 d-flex justify-content-end">
        <button type="button" class="btn btn-secondary w-20 w-sm-50" id="update-cart">ORDER NOW</button>
      </div>
    </div>  
  </div>
</div>

<script>
  function updateSubtotal(row) {
    const price = parseFloat(row.dataset.price);
    const quantityEl = row.querySelector(".quantity");
    let quantity = parseInt(quantityEl.textContent);
    if (quantity < 1) quantity = 1;
    quantityEl.textContent = quantity;
    const subtotalEl = row.querySelector(".subtotal");
    const subtotal = (price * quantity).toFixed(2);
    subtotalEl.textContent = `$${subtotal}`;
    return parseFloat(subtotal);
  }

  function updateTotals() {
    const rows = document.querySelectorAll("#cart-items tr");
    let subtotal = 0;
    rows.forEach((row) => {
      subtotal += updateSubtotal(row);
    });
    document.getElementById("subtotal-amount").textContent =`$${subtotal.toFixed(2)}`;

    const shippingInput = document.querySelector('input[name="shipping"]:checked');
    const shippingCost = shippingInput ? parseFloat(shippingInput.value) : 0;

    const total = subtotal + shippingCost;
    document.getElementById("total-amount").textContent = `$${total.toFixed(2)}`;
  }

  document.querySelectorAll(".btn-increase").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const quantityEl = e.target.parentElement.querySelector(".quantity");
      let quantity = parseInt(quantityEl.textContent);
      quantity++;
      quantityEl.textContent = quantity;
      updateTotals();
    });
  });

  document.querySelectorAll(".btn-decrease").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const quantityEl = e.target.parentElement.querySelector(".quantity");
      let quantity = parseInt(quantityEl.textContent);
      if (quantity > 1) {
        quantity--;
        quantityEl.textContent = quantity;
        updateTotals();
      }
    });
  });

  document.getElementById("update-cart").addEventListener("click", () => {
    updateTotals();
  });

  document.getElementById("update-totals").addEventListener("click", () => {
    updateTotals();
  });

  document.querySelectorAll('input[name="shipping"]').forEach((input) => {
    input.addEventListener("change", () => {
      updateTotals();
    });


  });

  // Initialize on load
  updateTotals();
</script>

<?php include "footer.php"; ?>

