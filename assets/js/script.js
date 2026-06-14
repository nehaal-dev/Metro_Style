$(document).ready(function(){

    $.ajax({
        url: base_url + "/api/cart/fetch-cart.php",
        type: "GET",
        dataType: "json",
        success: function(res){
            $("#cart-count").text(res.count);
        }
    });

});