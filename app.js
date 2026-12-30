const GAS_WEB_APP_URL = "https://script.google.com/macros/s/AKfycbzV0PDxn5et2qP7N6aXWmQprmra40mjdHxX5VL8EcyyiZtLoEWFj5HeshV6H5ddcYvu/exec";

const App = {
  formatRp(num) {
    return "Rp " + Number(num || 0).toLocaleString("id-ID");
  },

  async get(params = {}) {
    const url = new URL(GAS_WEB_APP_URL);
    Object.keys(params).forEach(k => url.searchParams.append(k, params[k]));
    const res = await fetch(url.toString());
    return res.json();
  },

  async post(payload = {}) {
    const res = await fetch(GAS_WEB_APP_URL, {
      method: "POST",
      headers: { "Content-Type": "text/plain;charset=utf-8" },
      body: JSON.stringify(payload)
    });
    return res.json();
  },

  getCart() {
    return JSON.parse(localStorage.getItem("da_cart") || "[]");
  },
  saveCart(cart) {
    localStorage.setItem("da_cart", JSON.stringify(cart));
    this.updateCartBadge();
  },
  addToCart(product, qty = 1) {
    const cart = this.getCart();
    const idx = cart.findIndex(item => item.id === product.id);
    if (idx > -1) {
      cart[idx].qty += qty;
    } else {
      cart.push({
        id: product.id,
        title: product.title,
        price: Number(product.price),
        weight_g: Number(product.weight_g || 300),
        cover_url: product.cover_url,
        type: product.type,
        qty: qty
      });
    }
    this.saveCart(cart);
  },
  updateCartBadge() {
    const total = this.getCart().reduce((s, i) => s + i.qty, 0);
    document.querySelectorAll("[data-cart-count]").forEach(el => {
      el.textContent = total;
    });
  },

  getUser() {
    return JSON.parse(localStorage.getItem("da_user") || "null");
  },
  setUser(user) {
    if (user) localStorage.setItem("da_user", JSON.stringify(user));
    else localStorage.removeItem("da_user");
  },

  statusBadge(status) {
    if (status === "Menunggu Pembayaran") return `<span class="badge badge-wait">${status}</span>`;
    if (status === "Diproses") return `<span class="badge badge-proc">${status}</span>`;
    return `<span class="badge badge-ready">${status}</span>`;
  }
};

document.addEventListener("DOMContentLoaded", () => App.updateCartBadge());
