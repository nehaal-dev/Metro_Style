<?php
// session_start();
// include('../api/admin/auth_check.php');
include('auth-check.php');
?>


<?php include('includes/header.php'); ?>

<div class="container my-5">
  <div class="card shadow-lg border-0 rounded-4 animate__animated animate__fadeIn">
    <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
      <h4 class="mb-0 " id="form-title">
        <i class="fas fa-layer-group"></i> Add Sub Category
      </h4>

      <a href="fetch_subCateg.php" class="btn btn-light btn-sm" id="">
        <i class="fas fa-list"></i> View All
      </a>

    </div>
    <div class="card-body p-4">

     
      <form id="subcategoryForm" class="needs-validation" novalidate >
        <input type="hidden" name="subcategory_id" id="subcategory_id" />

       
        <div class="form-group mb-3">
          <label for="category_id">Select Category</label>
          <select name="category_id"  id="category_id" class="form-control" required>
            <option value="">Loading categories...</option>
          </select>
        </div>

        <div class="form-group">
          <label>Subcategory Name</label>
          <input type="text" name="subcategory_name" id="subcategory_name" class="form-control" required />
        </div>

        <div class="form-group">
          <label>Slug</label>
          <input type="text" name="slug" id="slug" class="form-control" required />
        </div>

        <div class="form-group">
          <label>Meta Title</label>
          <input type="text" name="meta_title" id="meta_title" class="form-control" />
        </div>

        <div class="form-group">
          <label>Meta Description</label>
          <textarea name="meta_description" id="meta_description" class="form-control"></textarea>
        </div>


        <div class="form-group">
          <label>Sub-Category Image</label>
          <input type="file" name="subCateg_img" id="subCateg_img" class="form-control" />
        </div>

        <div class="form-group">
          <label>Offer</label>
          <input type="text" name="offer_text" id="offer_text" class="form-control" />
        </div>
        

        <div class="form-group">
          <label>Status</label>
          <select name="status" id="status" class="form-control">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>

        <button type="submit" id="saveSubcategoryBtn" class="btn btn-warning">Save</button>
      </form>


    </div>
  </div>
</div>



<!-- Scripts -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="assets/js/sub-category.js"></script>

<script>
  let metaTitleEdited = false;
  let metaDescEdited = false;

  // 🔹 Slug + Meta Auto Generate
  document.getElementById('subcategory_name').addEventListener('keyup', function() {
    let name = this.value.trim();

    // Slug generate
    let slug = name.toLowerCase()
      .replace(/[^a-z0-9\s-]/g, '')
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-');

    document.getElementById('slug').value = slug;

    // Meta title auto-fill (jab tak user khud edit na kare)
    if (!metaTitleEdited) {
      document.getElementById('meta_title').value = `${name} | MyShop`;
    }

    // Meta description auto-fill (jab tak user khud edit na kare)
    if (!metaDescEdited) {
      document.getElementById('meta_description').value = `Explore the best ${name} in our store. Quality, offers & fast delivery.`;
    }
  });

  // Agar user manually meta title/desc edit kare to auto-fill band ho jaye
  document.getElementById('meta_title').addEventListener('input', () => metaTitleEdited = true);
  document.getElementById('meta_description').addEventListener('input', () => metaDescEdited = true);

  // 🔹 Bootstrap form validation
  (() => {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  })();
</script>

<?php include('includes/footer.php'); ?>