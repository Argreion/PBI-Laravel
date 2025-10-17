// Toggle menu navigasi
const toggleBtn = document.querySelector(".menu-toggle");
const navLinks = document.querySelector(".nav-links");

toggleBtn.addEventListener("click", () => {
  navLinks.classList.toggle("show");
});

// Validasi form kontak
const form = document.getElementById("contactForm");
const msg = document.getElementById("formMsg");

form.addEventListener("submit", (e) => {
  e.preventDefault();
  const name = document.getElementById("name").value.trim();
  const email = document.getElementById("email").value.trim();
  const message = document.getElementById("message").value.trim();

  if (!name || !email || !message) {
    msg.textContent = "⚠️ Semua field harus diisi!";
    msg.style.color = "red";
  } else if (!/\S+@\S+\.\S+/.test(email)) {
    msg.textContent = "⚠️ Email tidak valid!";
    msg.style.color = "red";
  } else {
    msg.textContent = "✅ Pesan berhasil dikirim!";
    msg.style.color = "lightgreen";
    form.reset();
  }
});

// Animasi scroll (reveal effect)
const reveals = document.querySelectorAll(".reveal");

window.addEventListener("scroll", () => {
  for (let i = 0; i < reveals.length; i++) {
    const windowHeight = window.innerHeight;
    const elementTop = reveals[i].getBoundingClientRect().top;
    const elementVisible = 100;

    if (elementTop < windowHeight - elementVisible) {
      reveals[i].classList.add("active");
    } else {
      reveals[i].classList.remove("active");
    }
  }
});





