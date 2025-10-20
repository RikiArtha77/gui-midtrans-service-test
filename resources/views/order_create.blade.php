<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Buat Order</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h1>🧾 Buat Order Baru</h1>

    <form id="orderForm" class="card p-4 shadow-sm mt-4">
      <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" id="product_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Jumlah (Rp)</label>
        <input type="number" id="amount" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary">Buat Order</button>
    </form>

    <div id="result" class="mt-4"></div>
  </div>

  <script src="/js/api.js"></script>
  <script>
    const form = document.getElementById("orderForm");
    form.addEventListener("submit", async (e) => {
      e.preventDefault();

      const data = {
        product_name: document.getElementById("product_name").value,
        amount: document.getElementById("amount").value
      };

      const res = await apiPost(API_ORDER, "/order", data);
      if (res.success) {
        document.getElementById("result").innerHTML = `
          <div class="alert alert-success">
            ✅ Order dibuat: <b>${res.data.order_code}</b><br>
            Jumlah: Rp${res.data.amount}
          </div>`;
      } else {
        document.getElementById("result").innerHTML = `<div class="alert alert-danger">❌ ${res.message}</div>`;
      }
    });
  </script>
</body>
</html>
