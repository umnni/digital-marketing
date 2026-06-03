AOS.init({
  duration: 1000,
  once: false,
  offset: 80
});

const menuBtn = document.getElementById("menuBtn");
const mobileMenu = document.getElementById("mobileMenu");
const mobileLinks = document.querySelectorAll(".mobile-link");

menuBtn.addEventListener("click", () => {
  mobileMenu.classList.toggle("hidden");

  const icon = menuBtn.querySelector("i");

  if (mobileMenu.classList.contains("hidden")) {
    icon.className = "bi bi-list";
  } else {
    icon.className = "bi bi-x-lg";
  }
});

mobileLinks.forEach((link) => {
  link.addEventListener("click", () => {
    mobileMenu.classList.add("hidden");
    menuBtn.querySelector("i").className = "bi bi-list";
  });
});

function validateForm(name, email, phone, message) {
  const phoneRegex = /^[0-9]{10}$/;
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  if (name.length < 3 || /[^a-zA-Z\s]/.test(name)) {
    return "Enter a valid name.";
  }

  if (!emailRegex.test(email)) {
    return "Enter a valid email.";
  }

  if (!phoneRegex.test(phone)) {
    return "Enter a valid 10-digit phone number.";
  }

  if (message.length < 1 || message.length > 250) {
    return "Message must be 1–250 characters.";
  }

  return "";
}

const heroForm = document.getElementById("heroform");

if (heroForm) {
  heroForm.addEventListener("submit", function (e) {
    const error = validateForm(
      document.getElementById("heroName").value.trim(),
      document.getElementById("heroEmail").value.trim(),
      document.getElementById("heroPhone").value.trim(),
      document.getElementById("heroMessage").value.trim()
    );

    const msgBox = document.getElementById("heroFormMsg");

    if (error) {
      e.preventDefault();
      msgBox.style.color = "red";
      msgBox.textContent = error;
    }
  });
}

const contactForm = document.getElementById("contactform");

if (contactForm) {
  contactForm.addEventListener("submit", function (e) {
    const error = validateForm(
      document.getElementById("contactName").value.trim(),
      document.getElementById("contactEmail").value.trim(),
      document.getElementById("contactPhone").value.trim(),
      document.getElementById("contactMessage").value.trim()
    );

    const msgBox = document.getElementById("formMsg");

    if (error) {
      e.preventDefault();
      msgBox.style.color = "red";
      msgBox.textContent = error;
    }
  });
}