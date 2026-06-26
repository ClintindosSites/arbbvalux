document.getElementById("lang-top").addEventListener("change", function () {
  const lang = this.value;
  window.location.href = "/" + lang + "/";
});

document.getElementById("lang-side").addEventListener("change", function () {
  const lang = this.value;
  window.location.href = "/" + lang + "/";
});

const menuBtn = document.getElementById("menu-btn");
const sideMenu = document.getElementById("side-menu");
const closeBtn = document.getElementById("close-btn");
const overlay = document.getElementById("overlay");

menuBtn.addEventListener("click", () => {
  sideMenu.classList.add("active");
  overlay.classList.add("active");
});
closeBtn.addEventListener("click", () => {
  sideMenu.classList.remove("active");
  overlay.classList.remove("active");
});
overlay.addEventListener("click", () => {
  sideMenu.classList.remove("active");
  overlay.classList.remove("active");
});

// Sincroniza idiomas
const topLang = document.getElementById("lang-top");
const sideLang = document.getElementById("lang-side");
topLang.addEventListener("change", () => {
  sideLang.value = topLang.value;
});
sideLang.addEventListener("change", () => {
  topLang.value = sideLang.value;
});

document.querySelectorAll(".faq-question").forEach((button) => {
  button.addEventListener("click", () => {
    const item = button.parentElement;

    // Fechar outros itens
    document.querySelectorAll(".faq-item").forEach((el) => {
      if (el !== item) {
        el.classList.remove("active");
      }
    });

    // Alternar ativo
    item.classList.toggle("active");
  });
});
