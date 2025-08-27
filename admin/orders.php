<?php include('includes/header.php'); ?>
<div class="container mt-4">
  <h3>All Orders</h3>
  <table class="table table-bordered" id="orderTable">
    <thead>
      <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Email</th>
        <th>Total</th>
        <th>Status</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody id="orderBody"></tbody>
  </table>
</div>

<script>
$(document).ready(function() {
  loadOrders();

  function loadOrders() {
    $.get('../api/orders/fetch-orders.php', function(res) {
      let html = '';
      res.forEach(order => {
        html += `<tr>
          <td>${order.id}</td>
          <td>${order.customer_name}</td>
          <td>${order.customer_email}</td>
          <td>₹${order.total_amount}</td>
          <td>
            <select class="form-select form-select-sm statusSelect" data-id="${order.id}">
              ${['Pending','Processing','Shipped','Delivered','Cancelled'].map(status => 
                `<option value="${status}" ${status === order.status ? 'selected' : ''}>${status}</option>`
              ).join('')}
            </select>
          </td>
          <td>${order.created_at}</td>
        </tr>`;
      });
      $('#orderBody').html(html);
    }, 'json');
  }

  $(document).on('change', '.statusSelect', function() {
    let id = $(this).data('id');
    let status = $(this).val();
    $.post('../api/orders/update-status.php', { id, status }, function(res) {
      alert(res.message);
      loadOrders();
    }, 'json');
  });
});
</script>
<?php include('includes/footer.php'); ?>