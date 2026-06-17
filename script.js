// Language toggle functionality
const langToggle = document.getElementById("lang-toggle");

langToggle.addEventListener("click", () => {
  const isEnglish = langToggle.textContent === "नेपाली";
  document.querySelectorAll("[data-en]").forEach(el => {
    el.textContent = isEnglish ? el.getAttribute("data-np") : el.getAttribute("data-en");
  });
  langToggle.textContent = isEnglish ? "English" : "नेपाली";
});
