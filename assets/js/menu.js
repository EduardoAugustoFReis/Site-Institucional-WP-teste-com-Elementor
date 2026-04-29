const toggle = document.querySelector(".menu-toggle");
const nav = document.querySelector(".header-nav");

// cria overlay dinamicamente
const overlay = document.createElement("div");
overlay.classList.add("menu-overlay");
document.body.appendChild(overlay);

function openMenu() {
  nav.classList.add("active");
  toggle.classList.add("active");
  overlay.classList.add("active");
  document.body.style.overflow = "hidden";
}

function closeMenu() {
  nav.classList.remove("active");
  toggle.classList.remove("active");
  overlay.classList.remove("active");
  document.body.style.overflow = "";
}

if (toggle && nav) {
  toggle.addEventListener("click", () => {
    if (nav.classList.contains("active")) {
      closeMenu();
    } else {
      openMenu();
    }
  });

  // fecha ao clicar no overlay
  overlay.addEventListener("click", closeMenu);

  // fecha ao clicar em link
  nav.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", closeMenu);
  });
}
