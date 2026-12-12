// Barcha sahifalar uchun umumiy funksiyalar.
const BASE = document.body.dataset.base || "";
const CSRF = document.querySelector('meta[name="csrf"]').content;

/** AJAX so'rov. data berilsa POST, aks holda GET. */
async function api(path, data) {
  const options = { headers: { "X-Requested-With": "XMLHttpRequest" } };
  if (data) {
    options.method = "POST";
    options.headers["X-CSRF-Token"] = CSRF;
    options.body = data instanceof FormData ? data : new URLSearchParams(data);
  }
  let response, json;
  try {
    response = await fetch(BASE + "api/" + path, options);
    json = await response.json();
  } catch (e) {
    throw { message: "Server bilan aloqa yo'q.", errors: {} };
  }
  if (!json.ok) throw json;
  return json;
}

function escapeHtml(value) {
  const map = { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" };
  return String(value ?? "").replace(/[&<>"']/g, c => map[c]);
}

function money(sum) {
  return Number(sum).toLocaleString("ru-RU").replace(/\s/g, " ") + " so'm";
}

/** Ekran burchagidagi xabar. */
function toast(message, type = "success") {
  const el = document.createElement("div");
  el.className = `toast align-items-center text-bg-${type} border-0`;
  el.innerHTML = '<div class="d-flex"><div class="toast-body"></div>' +
    '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>';
  el.querySelector(".toast-body").textContent = message;
  document.getElementById("toastJoyi").append(el);
  el.addEventListener("hidden.bs.toast", () => el.remove());
  new bootstrap.Toast(el, { delay: 3500 }).show();
}

/** Forma maydonlari ostida xatolarni ko'rsatish. */
function showErrors(form, errors = {}) {
  [...form.elements].forEach(input => {
    if (!input.name) return;
    input.classList.remove("is-invalid");
    if (errors[input.name]) setFieldError(input, errors[input.name]);
  });
}

function setFieldError(input, message) {
  input.classList.toggle("is-invalid", Boolean(message));
  const box = input.parentElement.querySelector(".invalid-feedback");
  if (box) box.textContent = message || "";
}

document.addEventListener("input", e => e.target.classList.remove("is-invalid"));

/* Brauzerda (klient tomonda) tekshirish. Server ham albatta qayta tekshiradi. */
const rules = {
  name: v => /^[\p{L} .'‘’ʻʼ`-]{2,80}$/u.test(v.trim()) ? "" : "Ism 2-80 ta harfdan iborat bo'lsin.",
  phone: v => /^998\d{9}$/.test(v.replace(/\D/g, "")) ? "" : "Telefon +998 XX XXX XX XX ko'rinishida bo'lsin.",
  username: v => /^[A-Za-z0-9_]{3,30}$/.test(v) ? "" : "3-30 ta lotin harfi, raqam yoki _",
  email: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? "" : "Email noto'g'ri.",
  password: v => v.length >= 8 && /[A-Za-z]/.test(v) && /\d/.test(v) ? "" : "Kamida 8 belgi, harf va raqam.",
};

// 1) Tungi / kunduzgi rejim (kukida saqlanadi)
document.getElementById("mavzuBtn").addEventListener("click", event => {
  const root = document.documentElement;
  const theme = root.dataset.bsTheme === "dark" ? "light" : "dark";
  root.dataset.bsTheme = theme;
  document.cookie = `td_theme=${theme}; path=/; max-age=31536000; SameSite=Lax`;
  event.currentTarget.firstElementChild.className = "bi " + (theme === "dark" ? "bi-sun" : "bi-moon-stars");
});

// 2) Yuqoriga chiqish tugmasi
const upButton = document.getElementById("yuqoriga");
window.addEventListener("scroll", () => upButton.classList.toggle("korinadi", window.scrollY > 500));
upButton.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));

// 3) Telefon raqamini yozish paytida formatlash
document.querySelectorAll("[data-telefon]").forEach(input => {
  input.addEventListener("input", () => {
    let d = input.value.replace(/\D/g, "");
    if (!d) { input.value = ""; return; }
    if (!"998".startsWith(d.slice(0, 3))) d = "998" + d;
    d = d.slice(0, 12);
    input.value = "+" + [d.slice(0, 3), d.slice(3, 5), d.slice(5, 8), d.slice(8, 10), d.slice(10, 12)]
      .filter(Boolean).join(" ");
  });
});

// Rasm topilmasa zaxira rasm qo'yiladi
function useFallback(img) {
  if (!img.dataset.zaxira) return;
  img.src = img.dataset.zaxira;
  delete img.dataset.zaxira;
}
document.addEventListener("error", e => { if (e.target.tagName === "IMG") useFallback(e.target); }, true);
document.querySelectorAll("img[data-zaxira]").forEach(img => {
  if (img.complete && img.naturalWidth === 0) useFallback(img);
});

// Bootstrap tooltip va popover
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => new bootstrap.Popover(el));
