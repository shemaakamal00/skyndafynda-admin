document.addEventListener("DOMContentLoaded", () => {
  // Kryssrutan i tabellhuvudet markerar eller avmarkerar alla plagg
  const selectAll = document.querySelector("#sf-select-all");

  if (selectAll) {
    selectAll.addEventListener("change", () => {
      document.querySelectorAll(".sf-product-checkbox").forEach((checkbox) => {
        checkbox.checked = selectAll.checked;
      });
    });
  }

  // Knappen "Sänk pris" kan bara klickas en gång
  document.querySelectorAll(".sf-confirm").forEach((form) => {
    form.addEventListener("submit", () => {
      const button = form.querySelector("button[type='submit']");
      button.disabled = true;
      button.textContent = "Sänker priser…";
    });
  });
});

