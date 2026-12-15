(function () {
  const filter = document.getElementById("asp-rules-filter");
  if (!filter) {
    return;
  }

  filter.addEventListener("input", function () {
    const q = filter.value.toLowerCase();
    document.querySelectorAll(".asp-rule[data-label]").forEach(function (row) {
      const label = row.getAttribute("data-label") || "";
      row.hidden = Boolean(q) && label.indexOf(q) === -1;
    });
    document.querySelectorAll(".asp-section").forEach(function (section) {
      const rows = section.querySelectorAll(".asp-rule[data-label]");
      if (!rows.length) {
        return;
      }
      let visible = 0;
      rows.forEach(function (row) {
        if (!row.hidden) {
          visible += 1;
        }
      });
      section.hidden = visible === 0;
    });
  });
})();
