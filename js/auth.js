// Kirish va ro'yxatdan o'tish sahifalari.
const loginForm = document.getElementById("loginForma");
const registerForm = document.getElementById("registerForma");
const errorBox = document.getElementById("xato");

// Parolni ko'rsatish / yashirish
document.querySelectorAll(".parol-korish").forEach(btn => btn.addEventListener("click", () => {
  const input = btn.parentElement.querySelector("input");
  const show = input.type === "password";
  input.type = show ? "text" : "password";
  btn.firstElementChild.className = "bi " + (show ? "bi-eye-slash" : "bi-eye");
}));

async function send(form, action) {
  const data = new FormData(form);
  data.append("action", action);
  errorBox.classList.add("d-none");
  const button = form.querySelector('[type="submit"]');
  button.disabled = true;
  try {
    const res = await api("auth.php", data);
    location.href = res.redirect;
  } catch (err) {
    showErrors(form, err.errors);
    errorBox.textContent = err.message;
    errorBox.classList.remove("d-none");
    button.disabled = false;
  }
}

if (loginForm) {
  loginForm.addEventListener("submit", e => { e.preventDefault(); send(loginForm, "login"); });
}

if (registerForm) {
  // AJAX: login va email bandligini yozish paytida tekshirish
  registerForm.querySelectorAll(".tekshir").forEach(input => {
    let timer;
    input.addEventListener("input", () => {
      clearTimeout(timer);
      input.classList.remove("is-valid", "is-invalid");
      timer = setTimeout(async () => {
        const value = input.value.trim();
        if (!value) return;
        const res = await api("auth.php?" + new URLSearchParams({ action: "check", field: input.name, value }));
        if (value !== input.value.trim()) return;
        setFieldError(input, res.error);
        input.classList.toggle("is-valid", !res.error);
      }, 400);
    });
  });

  // Parol kuchi ko'rsatkichi
  const password = registerForm.elements.password;
  password.addEventListener("input", () => {
    const v = password.value;
    const score = [v.length >= 8, /[a-z]/.test(v) && /[A-Z]/.test(v), /\d/.test(v), /[^A-Za-z0-9]/.test(v)]
      .filter(Boolean).length;
    const levels = [["", ""], ["Kuchsiz", "bg-danger"], ["O'rtacha", "bg-warning"], ["Yaxshi", "bg-info"], ["Kuchli", "bg-success"]];
    const bar = document.getElementById("parolKuchi");
    bar.style.width = (v ? score * 25 : 0) + "%";
    bar.className = "progress-bar " + levels[score][1];
    document.getElementById("parolMatni").textContent = v ? "Parol: " + levels[score][0] : "Kamida 8 belgi, harf va raqam.";
  });

  registerForm.addEventListener("submit", e => {
    e.preventDefault();
    const f = registerForm.elements;
    const errors = {
      full_name: rules.name(f.full_name.value),
      username: rules.username(f.username.value),
      email: rules.email(f.email.value),
      phone: rules.phone(f.phone.value),
      password: rules.password(f.password.value),
      password2: f.password.value === f.password2.value ? "" : "Parollar bir xil emas.",
    };
    showErrors(registerForm, errors);
    if (!Object.values(errors).some(Boolean)) send(registerForm, "register");
  });
}
