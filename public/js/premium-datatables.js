const datatableForms = [...document.querySelectorAll("[data-datatable-controls]")];

const setTableLoading = (form) => {
  const manager = form?.closest(".cms-product-manager");
  const tableWrap = manager?.querySelector("[data-datatable-wrap]");
  const loading = tableWrap?.querySelector("[data-datatable-loading]");

  if (!tableWrap || !loading) return;
  tableWrap.setAttribute("aria-busy", "true");
  loading.hidden = false;
};

datatableForms.forEach((form) => {
  let searchTimer;
  const search = form.querySelector('input[name="q"]');

  search?.addEventListener("input", () => {
    window.clearTimeout(searchTimer);
    searchTimer = window.setTimeout(() => form.requestSubmit(), 350);
  });

  form.querySelectorAll("select").forEach((select) => {
    select.addEventListener("change", () => form.requestSubmit());
  });

  form.addEventListener("submit", () => {
    window.clearTimeout(searchTimer);
    setTableLoading(form);
  });
});

document.addEventListener("click", (event) => {
  const navigation = event.target.closest(
    ".cms-datatable-sort, .cms-datatable-pagination a",
  );
  if (!navigation) return;

  const manager = navigation.closest(".cms-product-manager");
  const tableWrap = manager?.querySelector("[data-datatable-wrap]");
  const loading = tableWrap?.querySelector("[data-datatable-loading]");

  if (!tableWrap || !loading) return;
  tableWrap.setAttribute("aria-busy", "true");
  loading.hidden = false;
});
