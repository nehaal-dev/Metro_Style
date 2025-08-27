<?php
  // category ID get karo
  if(!isset($_GET['id'])){
      die("Category ID required");
  }
  $id = $_GET['id'];
?>


<?php include('includes/header.php'); ?>

<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4 animate__animated animate__fadeIn">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0 " id="form-title">
                <i class="fas fa-layer-group"></i> Add New Category
            </h4>
                        
            <a href="fetch_category.php" class="btn btn-light btn-sm" id="">
                <i class="fas fa-list" ></i> View All
            </a>
             
        </div>
        <div class="card-body p-4">

            <!-- Category Form -->
            <form id="categoryForm" class="needs-validation" novalidate enctype="multipart/form-data">

            <!-- <input type="hidden" id="categ_id" name="categ_id"> -->
            <input type="hidden" name="id"  id="categ_id" value="<?php echo $id; ?>">

                <!-- Category Name -->
                <div class="mb-3">
                    <label for="category_name" class="form-label fw-bold">Category Name</label>
                    <input type="text" name="category_name" id="category_name" class="form-control form-control-lg" placeholder="e.g. Men, Women, Kids" required>
                    <div class="invalid-feedback">Please enter a category name.</div>
                </div>

                <!-- Slug -->
                <div class="mb-3">
                    <label for="slug" class="form-label fw-bold">Slug (SEO Friendly URL)</label>
                    <input type="text" name="slug" id="slug" class="form-control form-control-lg" readonly required>
                    <div class="invalid-feedback">Slug is required.</div>
                </div>

                <!-- Category Image -->
                <!-- <div class="mb-3">
                    <label for="category_image" class="form-label fw-bold">Category Image</label>
                    <input type="file" name="category_image" id="category_image" class="form-control" accept="image/png, image/jpeg">
                    <small class="text-muted">Optional - PNG/JPG up to 2MB</small>
                    <div id="imagePreview" class="mt-2"></div>
                </div> -->

                <!-- Meta Title -->
                <div class="mb-3">
                    <label for="meta_title" class="form-label fw-bold">Meta Title</label>
                    <input type="text" name="meta_title" id="meta_title" class="form-control" maxlength="150">
                    <div class="form-text">SEO title for category (max 150 characters)</div>
                </div>

                <!-- Meta Description -->
                <div class="mb-3">
                    <label for="meta_description" class="form-label fw-bold">Meta Description</label>
                    <textarea name="meta_description" id="meta_description" class="form-control" rows="3" maxlength="255"></textarea>
                    <div class="form-text">SEO description for category (max 255 characters)</div>
                </div>

                <!-- Status -->
                <div class="mb-3">
                    <label for="status" class="form-label fw-bold">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="">-- Select Status --</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                    <div class="invalid-feedback">Please select a status.</div>
                </div>

                <!-- Submit -->
                <div class="text-end">
                    <button type="submit" class="btn btn-success btn-lg px-5  btn-submit" id="updateBtn">
                        <i class="fas fa-save"></i> Save Category
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- Scripts -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="assets/js/category.js"></script>

<script>
    let metaTitleEdited = false;
    let metaDescEdited = false;

    document.getElementById('category_name').addEventListener('keyup', function() {
        let name = this.value.trim();
        let slug = name.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        document.getElementById('slug').value = slug;

        if (!metaTitleEdited) {
            document.getElementById('meta_title').value = `${name} | MyShop`;
        }
        if (!metaDescEdited) {
            document.getElementById('meta_description').value = `Buy the best ${name} at MyShop. Great quality, discounts & fast delivery.`;
        }
    });

    document.getElementById('meta_title').addEventListener('input', () => metaTitleEdited = true);
    document.getElementById('meta_description').addEventListener('input', () => metaDescEdited = true);

    document.getElementById('category_image').addEventListener('change', function() {
        const file = this.files[0];
        const previewDiv = document.getElementById('imagePreview');
        previewDiv.innerHTML = '';

        if (file) {
            if (!['image/jpeg', 'image/png'].includes(file.type)) {
                alert('Only JPG and PNG formats are allowed.');
                this.value = '';
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                alert('Image size must be less than 2MB.');
                this.value = '';
                return;
            }
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.classList.add('img-thumbnail');
            img.style.maxWidth = '150px';
            previewDiv.appendChild(img);
        }
    });

    // Bootstrap validation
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