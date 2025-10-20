<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cek Status Order</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h1>📦 Cek Status Order</h1>

    <form id="statusForm" class="card p-4 shadow-sm mt-4">
      <div class="mb-3">
        <label class="form-label">Kode Order</label>
        <input type="text" id="order_code" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary">Cek Status</button>
    </form>

    <div id="result" class="mt-4"></div>
  </div>

  <script src="/js/api.js"></script>
  <script>
    const form = document.getElementById("statusForm");
    form.addEventListener("submit", async (e) => {
      e.preventDefault();

      const data = { order_code: document.getElementById("order_code").value };
      const res = await apiPost(API_STATUS, "/status", data);

      const resultDiv = document.getElementById("result");
      if (res.success) {
        resultDiv.innerHTML = `
          <div class="alert alert-info">
            <b>Kode Order:</b> ${res.data.order_code}<br>
            <b>Status:</b> ${res.data.status}<br>
            <b>Terakhir Diperbarui:</b> ${res.data.updated_at}
          </div>`;
      } else {
        resultDiv.innerHTML = `
          <div class="alert alert-danger">
            ❌ ${res.message}
          </div>`;
      }
    });
  </script>
</body>
</html>
