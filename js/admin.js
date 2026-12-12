// Admin panel: barcha amallar AJAX orqali.
const productForm = document.getElementById("mahsulotForma");
const productModal = new bootstrap.Modal("#mahsulotModal");
const productBody = document.getElementById("mahsulotJadval");
const orderBody = document.getElementById("buyurtmaJadval");
const userBody = document.getElementById("userJadval");
const statusFilter = document.getElementById("holatFiltr");
let products = [];

const emptyRow = (cols) => `<tr><td colspan="${cols}" class="text-center text-muted">Ma'lumot yo'q.</td></tr>`;

async function loadStats() {
  const { stats, top } = await api("admin.php?action=stats");
  const cards = [["Mahsulotlar", stats.products, "bi-box-seam"], ["Buyurtmalar", stats.orders, "bi-receipt"],
                 ["Tushum", money(stats.revenue), "bi-cash-stack"], ["Foydalanuvchilar", stats.users, "bi-people"]];
  document.getElementById("statistika").innerHTML = cards.map(([name, value, icon]) => `
    <div class="col-6 col-lg-3"><div class="card shadow-sm border-0"><div class="card-body">
      <div class="text-muted"><i class="bi ${icon} me-1"></i>${name}</div>
      <div class="fs-4 fw-bold">${escapeHtml(value)}</div>
    </div></div></div>`).join("");
  document.getElementById("topSotuv").textContent = top.length
    ? "Eng ko'p sotilgan: " + top.map(t => `${t.name} (${t.qty} ta)`).join(", ") : "";
}

async function loadProducts() {
  const search = document.getElementById("adminQidiruv").value.trim();
  const { rows } = await api("admin.php?" + new URLSearchParams({ action: "products", search }));
  products = rows;
  productBody.innerHTML = rows.map(p => `
    <tr>
      <td>${Number(p.id)}</td><td>${escapeHtml(p.name)}</td><td>${escapeHtml(p.category)}</td>
      <td class="text-nowrap">${money(p.price)}</td><td>${Number(p.stock)}</td>
      <td class="text-end text-nowrap">
        <button type="button" class="btn btn-sm btn-outline-primary" data-edit="${Number(p.id)}" aria-label="Tahrirlash"><i class="bi bi-pencil"></i></button>
        <button type="button" class="btn btn-sm btn-outline-danger" data-delete="${Number(p.id)}" aria-label="O'chirish"><i class="bi bi-trash"></i></button>
      </td>
    </tr>`).join("") || emptyRow(6);
}

async function loadOrders() {
  const { rows } = await api("admin.php?" + new URLSearchParams({ action: "orders", status: statusFilter.value }));
  const statuses = ["yangi", "jarayonda", "yetkazildi", "bekor"];
  orderBody.innerHTML = rows.map(o => `
    <tr>
      <td>${Number(o.id)}</td>
      <td>${escapeHtml(o.customer_name)}<br><small class="text-muted">${escapeHtml(o.phone)}</small><br><small>${escapeHtml(o.note)}</small></td>
      <td>${escapeHtml(o.items)}</td>
      <td class="text-nowrap">${money(o.total)}</td>
      <td><select class="form-select form-select-sm holat" data-id="${Number(o.id)}" style="min-width:130px">
        ${statuses.map(s => `<option value="${s}" ${s === o.status ? "selected" : ""}>${s}</option>`).join("")}
      </select></td>
      <td><button type="button" class="btn btn-sm btn-outline-danger" data-delete="${Number(o.id)}" aria-label="O'chirish"><i class="bi bi-trash"></i></button></td>
    </tr>`).join("") || emptyRow(6);
}

async function loadUsers() {
  const { rows } = await api("admin.php?action=users");
  userBody.innerHTML = rows.map(u => `
    <tr>
      <td>${Number(u.id)}</td><td>${escapeHtml(u.full_name)}</td><td>${escapeHtml(u.username)}</td>
      <td>${escapeHtml(u.email)}</td><td>${escapeHtml(u.role)}</td><td>${Number(u.orders)}</td>
      <td>${u.role === "admin" ? "" : `<button type="button" class="btn btn-sm btn-outline-danger" data-delete="${Number(u.id)}" aria-label="O'chirish"><i class="bi bi-trash"></i></button>`}</td>
    </tr>`).join("");
}

function refresh() {
  Promise.all([loadStats(), loadProducts(), loadOrders(), loadUsers()])
    .catch(err => toast(err.message, "danger"));
}

/** O'zgartiruvchi amalni yuborib, jadvallarni yangilash. */
async function act(data) {
  try {
    toast((await api("admin.php", data)).message);
  } catch (err) {
    toast(err.message, "danger");
  }
  refresh();
}

document.getElementById("yangiMahsulot").addEventListener("click", () => {
  productForm.reset();
  productForm.elements.id.value = "";
  showErrors(productForm);
  document.getElementById("modalSarlavha").textContent = "Yangi mahsulot";
  productModal.show();
});

productBody.addEventListener("click", e => {
  const edit = e.target.closest("[data-edit]");
  const del = e.target.closest("[data-delete]");
  if (edit) {
    const p = products.find(x => String(x.id) === edit.dataset.edit);
    productForm.reset();
    showErrors(productForm);
    ["id", "name", "category_id", "specs", "description", "price", "old_price", "warranty_months", "stock"]
      .forEach(field => productForm.elements[field].value = p[field] ?? "");
    document.getElementById("modalSarlavha").textContent = "Mahsulotni tahrirlash";
    productModal.show();
  }
  if (del && confirm("Mahsulot o'chirilsinmi?")) act({ action: "product_delete", id: del.dataset.delete });
});

productForm.addEventListener("submit", async e => {
  e.preventDefault();
  const data = new FormData(productForm);
  data.append("action", "product_save");
  try {
    const res = await api("admin.php", data);
    productModal.hide();
    toast(res.message);
    refresh();
  } catch (err) {
    showErrors(productForm, err.errors);
    toast(err.message, "danger");
  }
});

orderBody.addEventListener("change", e => {
  if (e.target.matches(".holat")) act({ action: "order_status", id: e.target.dataset.id, status: e.target.value });
});
orderBody.addEventListener("click", e => {
  const del = e.target.closest("[data-delete]");
  if (del && confirm("Buyurtma o'chirilsinmi?")) act({ action: "order_delete", id: del.dataset.delete });
});
userBody.addEventListener("click", e => {
  const del = e.target.closest("[data-delete]");
  if (del && confirm("Foydalanuvchi o'chirilsinmi?")) act({ action: "user_delete", id: del.dataset.delete });
});

statusFilter.addEventListener("change", () => loadOrders().catch(err => toast(err.message, "danger")));
let searchTimer;
document.getElementById("adminQidiruv").addEventListener("input", () => {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => loadProducts().catch(err => toast(err.message, "danger")), 300);
});

refresh();
