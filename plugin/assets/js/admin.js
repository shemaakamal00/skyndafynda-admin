// Kryssrutan i tabellhuvudet som markerar eller avmarkerar alla plagg
document.addEventListener("DOMContentLoaded", () => {
  const selectAll = document.querySelector("#sf-select-all");

  if (!selectAll) {
    return;
  }

  selectAll.addEventListener("change", () => {
    document.querySelectorAll(".sf-product-checkbox").forEach((checkbox) => {
      checkbox.checked = selectAll.checked;
    });
  });
});
