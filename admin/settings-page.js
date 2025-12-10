document.addEventListener("DOMContentLoaded", () => {
  function updatePreview(targetId, url) {
    const preview = document.querySelector(`[data-preview="${targetId}"]`);
    if (!preview) return;
    if (url) {
      preview.innerHTML = `<img src="${url}" alt="Bild" />`;
    } else {
      preview.innerHTML = `<div class="mrp-img-placeholder">Ingen bild vald</div>`;
    }
  }

  function addRow(listId) {
    const list = document.getElementById(listId);
    if (!list) return;
    const idx = list.children.length;
    const tpl = list.dataset.template.replace(/__INDEX__/g, idx);
    list.insertAdjacentHTML("beforeend", tpl);
    bindMediaButtons(list);
  }

  function bindMediaButtons(root = document) {
    root.querySelectorAll(".mrp-media").forEach((btn) => {
      if (btn.dataset.bound) return;
      btn.dataset.bound = "1";
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        const targetId = btn.dataset.target;
        const input = document.getElementById(targetId);
        if (!input) return;
        const frame = wp.media({
          title: "Välj eller ladda upp bild",
          button: { text: "Använd bild" },
          multiple: false,
        });
        frame.on("select", () => {
          const attachment = frame.state().get("selection").first().toJSON();
          const url = attachment.url || "";
          input.value = url;
          updatePreview(targetId, url);
        });
        frame.open();
      });
    });

    root.querySelectorAll(".mrp-media-clear").forEach((btn) => {
      if (btn.dataset.bound) return;
      btn.dataset.bound = "1";
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        const targetId = btn.dataset.target;
        const input = document.getElementById(targetId);
        if (input) input.value = "";
        updatePreview(targetId, "");
      });
    });
  }

  document.querySelectorAll("[data-add-row]").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      addRow(btn.dataset.addRow);
    });
  });

  document.addEventListener("click", (e) => {
    if (e.target.matches(".remove-row")) {
      e.preventDefault();
      const row = e.target.closest(".mrp-row");
      if (row) row.remove();
    }
  });

  bindMediaButtons(document);
});
