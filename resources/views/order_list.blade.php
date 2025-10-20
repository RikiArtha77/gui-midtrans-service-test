<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Daftar Order</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h1>📋 Daftar Order</h1>
    <table class="table table-striped mt-4">
      <thead><tr><th>Kode</th><th>Produk</th><th>Jumlah</th><th>Status</th></tr></thead>
      <tbody id="orders"></tbody>
    </table>
  </div>

  <script src="/js/api.js"></script>
  <script>
    async function loadOrders() {
      const res = await apiGet(API_ORDER, "/orders");
      if (res.success && res.data.length) {
        const tbody = document.getElementById("orders");
        tbody.innerHTML = res.data.map(o => `
          <tr>
            <td>${o.order_code}</td>
            <td>${o.product_name}</td>
            <td>Rp${o.amount}</td>
            <td>${o.status}</td>
          </tr>`).join("");
      }
    }
    loadOrders();
  </script>
</body>
</html>
