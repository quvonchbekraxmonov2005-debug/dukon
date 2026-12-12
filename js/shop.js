// Bosh sahifa: katalog, savatcha, buyurtma.
const list = document.getElementById("mahsulotRoyxati");
const filter = { search: "", category: "", sort: "popular", discount: "" };
let requestNumber = 0;

/* ---------- AJAX: mahsulotlarni filtrlash, qidirish, saralash ---------- */
async function loadProducts() {
  const current = ++requestNumber;
  list.classList.add("yuklanmoqda");
  try {
    const data = await api("products.php?" + new URLSearchParams(filter));
    if (current !== requestNumber) return; // eskirgan javobni tashlab yuborish
    list.innerHTML = data.html;            // HTML serverda e() bilan zararsizlantirilgan
    document.getElementById("topildi").textContent = data.count;
    list.querySelectorAll("img[data-zaxira]").forEach(img => {
      if (img.complete && img.naturalWidth === 0) useFallback(img);
    });
    paintFavorites();
  } catch (err) {
    toast(err.message, "danger");
  } finally {
    list.classList.remove("yuklanmoqda");
  }
}

// Jonli qidiruv (yozish to'xtagach 300 ms kutiladi)
let timer;
document.getElementById("qidiruv").addEventListener("input", e => {
  clearTimeout(timer);
  timer = setTimeout(() => { filter.search = e.target.value.trim(); loadProducts(); }, 300);
});

function chooseCategory(slug) {
  filter.category = slug;
  document.querySelectorAll(".kategoriya-btn").forEach(b => {
    const active = b.dataset.category === slug;
    b.classList.toggle("btn-primary", active);
    b.classList.toggle("btn-outline-primary", !active);
  });
  loadProducts();
}
document.querySelectorAll(".kategoriya-btn, .kategoriya-link").forEach(el =>
  el.addEventListener("click", () => chooseCategory(el.dataset.category)));

document.querySelectorAll(".saralash").forEach(el => el.addEventListener("click", () => {
  filter.sort = el.dataset.sort;
  document.getElementById("saralashNomi").innerHTML =
    '<i class="bi bi-funnel me-1"></i> Saralash: ' + escapeHtml(el.textContent);
  loadProducts();
}));

document.getElementById("chegirma").addEventListener("change", e => {
  filter.discount = e.target.checked ? "1" : "";
  loadProducts();
});

/* ---------- Sevimlilar (localStorage) ---------- */
let favorites = [];
try { favorites = JSON.parse(localStorage.getItem("td_sevimli")) || []; } catch (e) { favorites = []; }
const onlyFavorites = document.getElementById("faqatSevimli");

function paintFavorites() {
  let visible = 0;
  list.querySelectorAll(".sevimli-btn").forEach(btn => {
    const liked = favorites.includes(btn.dataset.id);
    btn.firstElementChild.className = "bi " + (liked ? "bi-heart-fill text-danger" : "bi-heart");
    const column = btn.closest(".col-12");
    const hide = onlyFavorites.checked && !liked;
    column.classList.toggle("d-none", hide);
    if (!hide) visible++;
  });
  document.getElementById("sevimliSoni").textContent = favorites.length;
  document.getElementById("boshXabar").classList.toggle("d-none", visible > 0);
}
onlyFavorites.addEventListener("change", paintFavorites);

/* ---------- Savatcha (AJAX) ---------- */
const cartBody = document.getElementById("savatTarkibi");

function paintCart(cart) {
  document.getElementById("savatchasoni").textContent = cart.count;
  document.getElementById("savatJami").textContent = money(cart.total);
  cartBody.innerHTML = cart.items.length ? cart.items.map(i => `
    <div class="d-flex justify-content-between align-items-center border-bottom py-2 gap-2">
      <div class="flex-grow-1">
        <div class="fw-semibold">${escapeHtml(i.name)}</div>
        <small class="text-muted">${money(i.price)} × ${i.qty} = ${money(i.sum)}</small>
      </div>
      <div class="btn-group btn-group-sm">
        <button type="button" class="btn btn-outline-secondary" data-act="set" data-id="${i.id}" data-qty="${i.qty - 1}">−</button>
        <span class="btn btn-outline-secondary disabled">${i.qty}</span>
        <button type="button" class="btn btn-outline-secondary" data-act="set" data-id="${i.id}" data-qty="${i.qty + 1}">+</button>
      </div>
      <button type="button" class="btn btn-sm btn-outline-danger" data-act="remove" data-id="${i.id}" aria-label="O'chirish"><i class="bi bi-trash"></i></button>
    </div>`).join("") : '<p class="text-muted text-center mt-4">Savatcha bo\'sh.</p>';

  // Buyurtma formasida "savatcha" variantini ko'rsatish
  const option = document.getElementById("savatOption");
  const select = document.getElementById("qurilmaSelect");
  const wasHidden = option.hidden;
  option.hidden = option.disabled = cart.count === 0;
  option.textContent = `Savatchadagi mahsulotlar (${cart.count} ta, ${money(cart.total)})`;
  if (cart.count && wasHidden) select.value = "cart";
  if (!cart.count && select.value === "cart") select.selectedIndex = 1;
}

async function changeCart(data) {
  try {
    paintCart(await api("cart.php", data));
    if (data.action === "add") toast("Savatchaga qo'shildi.");
  } catch (err) {
    toast(err.message, "danger");
  }
}

cartBody.addEventListener("click", e => {
  const btn = e.target.closest("[data-act]");
  if (btn) changeCart({ action: btn.dataset.act, product_id: btn.dataset.id, qty: btn.dataset.qty || 0 });
});

document.getElementById("rasmiylashtirish").addEventListener("click", () => {
  bootstrap.Offcanvas.getOrCreateInstance("#savatcha").hide();
  document.getElementById("aloqa").scrollIntoView();
});

/* ---------- AJAX: tezkor ko'rish ---------- */
async function quickView(id) {
  try {
    const { product: p } = await api("products.php?action=show&id=" + encodeURIComponent(id));
    document.getElementById("korishNomi").textContent = p.name;
    document.getElementById("korishTana").innerHTML = `
      <div class="text-center mb-3"><img src="${escapeHtml(p.image_url)}" data-zaxira="${escapeHtml(p.placeholder)}" alt="" style="max-height:200px" class="img-fluid"></div>
      <p>${escapeHtml(p.description)}</p>
      <ul>
        <li>Kategoriya: ${escapeHtml(p.category)}</li>
        <li>Xususiyat: ${escapeHtml(p.specs)}</li>
        <li>Kafolat: ${Number(p.warranty_months)} oy</li>
        <li>Omborda: ${Number(p.stock)} ta</li>
      </ul>
      <div class="fs-4 fw-bold text-primary">${escapeHtml(p.price_text)}</div>`;
    bootstrap.Modal.getOrCreateInstance("#korishModal").show();
  } catch (err) {
    toast(err.message, "danger");
  }
}

// Kartalar AJAX bilan almashgani uchun hodisa ro'yxat ustida ushlanadi
list.addEventListener("click", e => {
  const add = e.target.closest(".savatcha-btn");
  const view = e.target.closest(".korish-btn");
  const heart = e.target.closest(".sevimli-btn");
  if (add) changeCart({ action: "add", product_id: add.dataset.id });
  if (view) quickView(view.dataset.id);
  if (heart) {
    const id = heart.dataset.id;
    favorites = favorites.includes(id) ? favorites.filter(x => x !== id) : [...favorites, id];
    try { localStorage.setItem("td_sevimli", JSON.stringify(favorites)); } catch (err) { /* xotira yopiq */ }
    paintFavorites();
  }
});

/* ---------- Buyurtma formasi ---------- */
const orderForm = document.getElementById("buyurtmaForma");
const note = document.getElementById("izohTextarea");

// Belgilar hisoblagichi
note.addEventListener("input", () => document.getElementById("belgiSoni").textContent = note.value.length);

// Maydondan chiqqanda darhol tekshirish
["name", "phone"].forEach(field => {
  const input = orderForm.elements[field];
  input.addEventListener("blur", () => setFieldError(input, rules[field](input.value)));
});

orderForm.addEventListener("submit", async e => {
  e.preventDefault();
  const errors = {
    name: rules.name(orderForm.elements.name.value),
    phone: rules.phone(orderForm.elements.phone.value),
  };
  showErrors(orderForm, errors);
  if (errors.name || errors.phone) return;

  const button = orderForm.querySelector('[type="submit"]');
  button.disabled = true;
  try {
    const data = await api("order.php", new FormData(orderForm));
    toast(data.message);
    note.value = "";
    document.getElementById("belgiSoni").textContent = "0";
    paintCart(data.cart);
    loadProducts(); // ombordagi qoldiq yangilandi
  } catch (err) {
    showErrors(orderForm, err.errors);
    toast(err.message, "danger");
  } finally {
    button.disabled = false;
  }
});

// Sahifa ochilganda
const startCategory = new URLSearchParams(location.search).get("category");
if (startCategory) chooseCategory(startCategory);
paintFavorites();
api("cart.php").then(paintCart).catch(err => toast(err.message, "danger"));
