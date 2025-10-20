<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Refund Order</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h1 class="mb-4">💸 Refund Order</h1>

    <form id="refundForm" class="card p-4 shadow-sm">
      <div class="mb-3">
        <label class="form-label">Order ID</label>
        <input type="text" id="order_id" class="form-control" required placeholder="ORD-XXXXXXX">
      </div>
      <div class="mb-3">
        <label class="form-label">Refund Amount (Rp)</label>
        <input type="number" id="amount" class="form-control" required min="100">
      </div>
      <button type="submit" class="btn btn-danger">Proses Refund</button>
    </form>

    <div id="result" class="mt-4"></div>
  </div>

  <script src="/js/api.js"></script>
  <script>
    const refundForm = document.getElementById("refundForm");
    refundForm.addEventListener("submit", async (e) => {
      e.preventDefault();

      const data = {
        order_id: document.getElementById("order_id").value,
        amount: document.getElementById("amount").value,
      };

      const res = await apiPost("entity", "refunds", data);

      if (res.success) {
        document.getElementById("result").innerHTML = `
          <div class="alert alert-success">
            ✅ Refund berhasil untuk <b>${res.order_id}</b> sebesar Rp${res.amount}<br>
            Status: <b>${res.status}</b>
          </div>`;
      } else {
        document.getElementById("result").innerHTML =
          `<div class="alert alert-danger">❌ Refund gagal: ${res.message || "Unknown error"}</div>`;
      }
    });
  </script>
</body>
</html>
