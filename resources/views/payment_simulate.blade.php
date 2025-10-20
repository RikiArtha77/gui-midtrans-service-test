<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Simulasi Pembayaran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h1>💳 Simulasi Pembayaran</h1>

    <form id="paymentForm" class="card p-4 shadow-sm mt-4">
      <div class="mb-3">
        <label class="form-label">Kode Order</label>
        <input type="text" id="order_code" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Jumlah Bayar</label>
        <input type="number" id="amount" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-success">Bayar Sekarang</button>
    </form>

    <div id="result" class="mt-4"></div>
  </div>

  <script src="/js/api.js"></script>
  <script>
    document.getElementById("paymentForm").addEventListener("submit", async (e) => {
      e.preventDefault();

      const data = {
        order_code: document.getElementById("order_code").value,
        amount: document.getElementById("amount").value
      };

      const res = await apiPost(API_PAYMENT, "/payment", data);
      if (res.success) {
        document.getElementById("result").innerHTML = `<div class="alert alert-success">✅ Pembayaran berhasil!</div>`;
      } else {
        document.getElementById("result").innerHTML = `<div class="alert alert-danger">❌ ${res.message}</div>`;
      }
    });
  </script>
</body>
</html>
