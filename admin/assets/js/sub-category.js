$(document).ready(function () {

// 1️⃣ Load categories on page load in select option from category table   in add sub category form
$.ajax({
  url: '../api/sub-category/getCategories.php',
  type: 'GET',
  dataType: 'json',
  success: function(categories){
      let select = $('#category_id');
      select.html(' <option value="">Loading categories...</option>');
      $.each(categories, function(index, cat){
          select.append('<option value="'+cat.category_id+'">'+cat.category_name+'</option>');
      });
  },
  error: function(){
      alert('Failed to load categories');
  }
});

    // Add Subcategory / insert form data
$("#subcategoryForm").on("submit", function (e) {
  e.preventDefault(); // ✅ Prevent page reload

  let formdata = new FormData(this);

  $.ajax({
    url: "../api/sub-category/add-subCateg.php", // ✅ API endpoint
    type: "POST",
    data: formdata,
    contentType: false,
    processData: false,
    dataType: "json", 
    success: function (response) {
      alert(response.message);

      // ✅ Correct reset
      $("#subcategoryForm")[0].reset();

      // ✅ Reset auto-fill tracking (optional)
      metaTitleEdited = false;
      metaDescEdited = false;
    },
    error: function (xhr) {
      console.log(xhr.responseText);
      alert("Subcategory not added successfully!");
    },
  });
});


//display data into table
    // Check agar   subcategBtn exist karta hai to hi call ho   show data into table
   
if ($("#subCategBtn").length) {
  $.ajax({
    url: "../api/sub-category/fetch-subCateg.php",
    type: "GET",
    success: function (response) {
      $("#subCategBtn").html(response); // ✅ fix id case
    },
    error: function () {
      alert("Failed to load subcategories");
    },
  });
}
  
    // ✅ EDIT BUTTON CLICK
  
  // ✅ Page load par fetch existing subcategory data
let id = $("input[name=subcategory_id]").val();

if (id) {
  $.ajax({
    url: "../api/sub-category/fetch-single.php",
    type: "GET",
    data: { id: id },
    dataType: "json",
    success: function (response) {
      if (response.status === "true") {
        let data = response.data;
        $("#category_id").val(data.category_id);
        $("#subcategory_name").val(data.subcategory_name);
        $("#slug").val(data.slug);
        $("#meta_title").val(data.meta_title);
        $("#meta_description").val(data.meta_description);
        $("#status").val(data.status);

        $("#form-title").text("Update Sub Category");
        $("#saveSubcategoryBtn").text("Update");
      } else {
        alert(response.message);
      }
    },
    error: function () {
      alert("Cannot fetch record");
    },
  });
}

// ✅ Update on form submit
$("#subcategoryForm").on("submit", function (e) {
  e.preventDefault();

  let formData = $(this).serialize();

  $.ajax({
    url: "../api/sub-category/update-subCateg.php",
    type: "POST",
    data: formData,
    dataType: "json",
    success: function (data) {
      if (data.status === "success") {
        alert(data.message);
        window.location.href = "fetch_subCateg.php"; // redirect after update
      } else {
        alert(data.message);
      }
    },
    error: function (xhr) {
      console.log(xhr.responseText);
      alert("Update request failed!");
    },
  });
});
  
  
// JS (AJAX)
$(document).on("click", ".delBtn", function () {
  let id = $(this).data("id");   // 👈 yaha bhi galti thi, data-id hai to .data("id") likho

  if (confirm("Are you sure you want to delete this subcategory?")) {
      $.ajax({
          url: "../api/sub-category/delete-subCateg.php",
          type: "POST",
          data: { subcategory_id: id },  // 👈 yaha category_id ki jagah subcategory_id bhejna h
          dataType: "json",
          success: function (res) {
              if (res.status === "success") {
                  alert(res.message);
                  window.location.reload();
              } else {
                  alert(res.message);
              }
          },
          error: function (xhr) {
              console.log(xhr.responseText);
              alert("Delete request failed!");
          }
      });
  }
});
  
    
  });
  