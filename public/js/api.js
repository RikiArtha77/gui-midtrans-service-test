const API_ORDER = "http://127.0.0.1:5000/api";
const API_PAYMENT = "http://127.0.0.1:5001/api";
const API_REFUND = "http://127.0.0.1:5002/api";
const API_STATUS = "http://127.0.0.1:5003/api";

async function apiPost(base, path, data) {
  try {
    const res = await fetch(`${base}${path}`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify(data),
    });
    return await res.json();
  } catch (err) {
    console.error("API POST error:", err);
    return { success: false, message: "Failed to connect to API" };
  }
}

async function apiGet(base, path) {
  try {
    const res = await fetch(`${base}${path}`, {
      method: "GET",
      headers: { Accept: "application/json" },
    });
    return await res.json();
  } catch (err) {
    console.error("API GET error:", err);
    return { success: false, message: "Failed to connect to API" };
  }
}

async function createOrder(data) {
  return await apiPost(API_ORDER, "/orders", data);
}

async function getOrder(id) {
  return await apiGet(API_ORDER, `/orders/${id}`);
}

async function createPayment(data) {
  return await apiPost(API_PAYMENT, "/payments", data);
}

async function createRefund(data) {
  return await apiPost(API_REFUND, "/refunds", data);
}

async function getOrderStatus(orderId) {
  return await apiGet(API_STATUS, `/status/${orderId}`);
}
