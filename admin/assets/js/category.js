$(document).ready(function () {
  // Add category / insert form data
  $("#categoryForm").on("submit", function (e) {
    e.preventDefault(); // ✅ Correct case

    let formdata = new FormData(this);

    $.ajax({
      url: "../api/category/add-category.php",
      type: "POST",
      data: formdata,
      contentType: false,
      processData: false,
      dataType: "json", // <-- Add this
      success: function (response) {
        alert(response.message);
        $("#categoryForm")[0].reset();
        document.getElementById("imagePreview").innerHTML = "";
      },
      error: function (xhr) {
        alert("Category not added successfully");
      },
    });
  });

  // Check agar categBtn exist karta hai to hi call ho   show data into table
  if ($("#categBtn").length) {
    $.ajax({
      url: "../api/category/fetch-categories.php",
      type: "GET",
      success: function (response) {
        $("#categBtn").html(response);
      },
      error: function () {
        alert("Failed to load categories");
      },
    });
  }

  // ✅ EDIT BUTTON CLICK

 
    let id = $("input[name=id]").val();
    $.ajax({
      url: "../api/category/fetch-single.php",
      type: "GET",
      data: { id: id },
      dataType: "json",

      
      success: function (response) {
        if (response.status === "true") {
            let data = response.data;  // yaha extract karo
    
            $("#categ_id").val(data.category_id);    
            $("#category_name").val(data.category_name);
            $("#slug").val(data.slug);
            $("#meta_title").val(data.meta_title);
            $("#status").val(data.status);
    
             
            $("#form-title").text("UPDATE CATEGORY");
            $(".btn-submit").text("Update");
        } else {
            alert(response.message);
        }
    },

      error: function () {
        //alert("cannot fetch record");
      }  
    });


    $(document).on("click", "#updateBtn", function (e) {
      e.preventDefault();
    
      let formData = $("#categoryForm").serialize(); // Simple serialize
    
      $.ajax({
        url: "../api/category/update-category.php", // ✅ Path check karo
        type: "POST",
        data: formData,
        dataType: "json", // server json return kar raha hai
        success: function (data) {
          console.log(data);
    
          if (data.status === "success") {
            alert(data.message);
            window.location.href = "fetch_category.php"; // ya table reload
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



// DELETE
$(document).on("click", ".delBtn", function () {
  let id = $(this).data("id");

  if (confirm("Are you sure you want to delete this category?")) {
      $.ajax({
          url: "../api/category/delete_category.php",
          type: "POST",
          data: { category_id: id },
          dataType: "json",
          success: function (res) {
              if (res.status === "success") {
                  alert(res.message);
                  window.location.reload(); // ya table ko reload kar lo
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
