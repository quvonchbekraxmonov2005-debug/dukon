// Shaxsiy kabinet.
const STATUS = { yangi: ["Yangi", "primary"], jarayonda: ["Jarayonda", "warning"], yetkazildi: ["Yetkazildi", "success"], bekor: ["Bekor qilingan", "secondary"] };
const tbody = document.getElementById("buyurtmalarim");

async function loadOrders() {
  try {
    const { orders } = await api("profile.php");
    tbody.innerHTML = orders.length ? orders.map(o => `
      <tr>
        <td>${Number(o.id)}</td>
        <td>${escapeHtml(o.items)}</td>
        <td class="text-nowrap">${money(o.total)}</td>
        <td><span class="badge text-bg-${STATUS[o.status][1]}">${STATUS[o.status][0]}</span></td>
        <td class="text-nowrap">${escapeHtml(o.created_at.slice(0, 16))}</td>
        <td>${o.status === "yangi" ? `<button type="button" class="btn btn-sm btn-outline-danger" data-id="${Number(o.id)}">Bekor qilish</button>` : ""}</td>
      </tr>`).join("") : '<tr><td colspan="6" class="text-muted text-center">Hali buyurtma yo\'q.</td></tr>';
  } catch (err) {
    toast(err.message, "danger");
  }
}

tbody.addEventListener("click", async e => {
  const btn = e.target.closest("button[data-id]");
  if (!btn || !confirm("Buyurtma bekor qilinsinmi?")) return;
  try {
    toast((await api("profile.php", { action: "cancel", id: btn.dataset.id })).message);
    loadOrders();
  } catch (err) {
    toast(err.message, "danger");
  }
});

document.getElementById("profilForma").addEventListener("submit", async e => {
  e.preventDefault();
  const form = e.target;
  const data = new FormData(form);
  data.append("action", "update");
  try {
    const res = await api("profile.php", data);
    showErrors(form);
    document.getElementById("ismSarlavha").textContent = res.full_name;
    form.elements.password.value = "";
    toast(res.message);
  } catch (err) {
    showErrors(form, err.errors);
    toast(err.message, "danger");
  }
});

loadOrders();
