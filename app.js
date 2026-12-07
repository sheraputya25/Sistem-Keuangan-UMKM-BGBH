document.addEventListener("DOMContentLoaded", () => {
  const body = document.body;
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

  /* ---------- Menu mobile ---------- */
  $$("[data-open-menu]").forEach(b => b.addEventListener("click", () => body.classList.add("menu-open")));
  $$("[data-close-menu]").forEach(b => b.addEventListener("click", () => body.classList.remove("menu-open")));
  document.addEventListener("keydown", e => { if (e.key === "Escape") body.classList.remove("menu-open"); });

  /* ---------- Toast ---------- */
  const toastEl = $("#toast");
  let toastTimer;
  function toast(msg) {
    if (!toastEl) return alert(msg);
    toastEl.textContent = msg;
    toastEl.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove("show"), 2600);
  }

  /* ---------- Format rupiah ---------- */
  const fmt = n => "Rp " + (Number(n) || 0).toLocaleString("id-ID");
  const digits = s => (s || "").replace(/\D/g, "");

  $$("[data-money]").forEach(inp => {
    inp.addEventListener("input", () => {
      const d = digits(inp.value);
      inp.value = d ? Number(d).toLocaleString("id-ID") : "";
    });
  });

  /* ---------- Cari & filter tabel ---------- */
  const search = $("[data-filter]");
  const cat = $("[data-filter-cat]");
  const from = $("[data-filter-date]");
  const countEl = $("[data-count]");
  const rows = () => $$("[data-filter-row]");

  function applyFilter() {
    const q = search ? search.value.trim().toLowerCase() : "";
    const c = cat ? cat.value : "";
    const d = from ? from.value : "";
    let shown = 0;
    rows().forEach(r => {
      let ok = !q || r.innerText.toLowerCase().includes(q);
      if (ok && c) ok = r.dataset.cat === c;
      if (ok && d) ok = (r.dataset.date || "") >= d;
      r.hidden = !ok;
      const det = r.nextElementSibling;
      if (det && det.classList.contains("detail-row")) det.hidden = !ok || r.dataset.open !== "1";
      if (ok) shown++;
    });
    const empty = $("[data-empty]");
    if (empty) empty.hidden = shown !== 0;
    if (countEl) countEl.textContent = "Menampilkan " + shown + " dari " + rows().length + " data";
  }
  [search, cat, from].forEach(el => el && el.addEventListener("input", applyFilter));
  if (search || cat || from) applyFilter();

  /* ---------- Hapus data (ke database) ---------- */
  const base = body.dataset.base || "";
  document.addEventListener("click", async e => {
    const del = e.target.closest("[data-delete]");
    if (!del) return;
    const label = del.dataset.label || "data ini";
    if (!confirm("Hapus " + label + "?\nTindakan ini tidak dapat dibatalkan.")) return;
    try {
      const res = await fetch(base + "hapus.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({ jenis: del.dataset.jenis, id: del.dataset.id })
      });
      const j = await res.json();
      if (j.ok) location.reload(); else toast(j.msg || "Gagal menghapus data.");
    } catch (err) { toast("Gagal menghapus data."); }
  });

  if (window.__flash) toast(window.__flash);

  /* ---------- Urutan produk via drag and drop ---------- */
  const productSort = $("[data-product-sort]");
  if (productSort) {
    let draggedRow = null;
    let orderBeforeDrag = [];
    let orderChanged = false;
    const productRows = () => $$("tr[data-product-id]", productSort);
    const searchProducts = $("[data-filter]");
    const categoryProducts = $("[data-filter-cat]");

    productSort.addEventListener("dragstart", e => {
      const handle = e.target.closest(".drag-handle");
      if (!handle) return;
      if ((searchProducts && searchProducts.value.trim()) || (categoryProducts && categoryProducts.value)) {
        e.preventDefault();
        toast("Hapus pencarian dan filter kategori sebelum mengubah urutan.");
        return;
      }
      draggedRow = handle.closest("tr");
      orderBeforeDrag = productRows().map(row => row.dataset.productId);
      orderChanged = false;
      e.dataTransfer.effectAllowed = "move";
      e.dataTransfer.setData("text/plain", draggedRow.dataset.productId);
      draggedRow.classList.add("is-dragging");
    });
    productSort.addEventListener("dragover", e => {
      if (!draggedRow) return;
      const target = e.target.closest("tr[data-product-id]");
      if (!target || target === draggedRow) return;
      e.preventDefault();
      const rect = target.getBoundingClientRect();
      const after = e.clientY > rect.top + rect.height / 2;
      productSort.insertBefore(draggedRow, after ? target.nextSibling : target);
      orderChanged = true;
    });
    productSort.addEventListener("drop", e => {
      if (draggedRow) e.preventDefault();
    });
    productSort.addEventListener("dragend", async () => {
      if (!draggedRow) return;
      draggedRow.classList.remove("is-dragging");
      draggedRow = null;
      if (!orderChanged) return;

      const currentOrder = productRows().map(row => row.dataset.productId);
      try {
        const res = await fetch("data-produk.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: new URLSearchParams({ aksi: "urutkan", urutan: JSON.stringify(currentOrder) })
        });
        const result = await res.json();
        if (!res.ok || !result.ok) throw new Error(result.msg || "Urutan produk gagal disimpan.");
        toast("Urutan produk berhasil disimpan.");
      } catch (err) {
        const emptyRow = $("[data-empty]", productSort);
        orderBeforeDrag.forEach(id => {
          const row = productRows().find(item => item.dataset.productId === id);
          if (row) productSort.insertBefore(row, emptyRow || null);
        });
        toast(err.message || "Urutan produk gagal disimpan.");
      }
    });
  }

  /* ---------- Dialog (tambah cepat) ---------- */
  $$("[data-open-dialog]").forEach(btn => btn.addEventListener("click", () => {
    const dlg = document.getElementById(btn.dataset.openDialog);
    if (dlg && dlg.showModal) {
      if (dlg.id === "dlg-produk") {
        const form = $("form", dlg);
        form.reset();
        form.elements.id.value = "";
        $("[data-product-dialog-title]", dlg).textContent = "Tambah Produk";
        $("[data-product-submit]", dlg).textContent = "Simpan Produk";
        if (imagePreview) imagePreview.hidden = true;
      }
      dlg.showModal();
    }
  }));
  document.addEventListener("click", e => {
    const edit = e.target.closest("[data-edit-product]");
    if (!edit) return;
    const dlg = $("#dlg-produk");
    if (!dlg || !dlg.showModal) return;
    const form = $("form", dlg);
    form.elements.id.value = edit.dataset.id;
    form.elements.nama.value = edit.dataset.nama;
    form.elements.kategori.value = edit.dataset.kategori;
    form.elements.harga.value = Number(edit.dataset.harga).toLocaleString("id-ID");
    if (imageInput) imageInput.value = "";
    if (imagePreview) {
      imagePreview.src = edit.dataset.gambar || "logo bgbh.jpeg";
      imagePreview.hidden = false;
    }
    $("[data-product-dialog-title]", dlg).textContent = "Edit Produk";
    $("[data-product-submit]", dlg).textContent = "Simpan Perubahan";
    dlg.showModal();
  });
  $$("dialog").forEach(dlg => {
    $$("[data-close-dialog]", dlg).forEach(b => b.addEventListener("click", () => dlg.close()));
    dlg.addEventListener("click", e => { if (e.target === dlg) dlg.close(); });
  });

  const imageInput = $("#gambar-produk");
  const imagePreview = $("#preview-gambar-produk");
  if (imageInput && imagePreview) {
    let previewUrl = null;
    imageInput.addEventListener("change", () => {
      if (previewUrl) URL.revokeObjectURL(previewUrl);
      previewUrl = imageInput.files[0] ? URL.createObjectURL(imageInput.files[0]) : null;
      imagePreview.src = previewUrl || "";
      imagePreview.hidden = !previewUrl;
    });
  }

  /* ---------- Penjualan: hitung total otomatis ---------- */
  const prod = $("[data-sale-product]");
  const qty = $("[data-sale-qty]");
  const totalEl = $("[data-sale-total]");
  function calcSale() {
    if (!prod || !qty || !totalEl) return;
    const price = Number(prod.selectedOptions[0]?.dataset.price || 0);
    totalEl.textContent = fmt(price * (Number(qty.value) || 0));
  }
  [prod, qty].forEach(el => el && el.addEventListener("input", calcSale));
  calcSale();

  /* ---------- Detail transaksi (buka/tutup baris) ---------- */
  document.addEventListener("click", e => {
    const t = e.target.closest("[data-toggle-detail]");
    if (!t) return;
    const tr = t.closest("tr");
    const det = tr.nextElementSibling;
    const open = tr.dataset.open === "1";
    tr.dataset.open = open ? "0" : "1";
    t.setAttribute("aria-expanded", open ? "false" : "true");
    if (det) det.hidden = open;
  });

  /* ---------- Kasir: transaksi dengan banyak produk ---------- */
  const kasir = $("#kasir");
  if (kasir && window.PRODUK) {
    const cart = new Map(); // kode -> qty
    const list = $("#cart-list"), totalEl2 = $("#cart-total"), countEl2 = $("#cart-count");
    const saveBtn = $("#btn-simpan"), payWrap = $("#pay-cash"), payIn = $("#uang"), change = $("#kembalian");
    const method = $("#metode"), fab = $("#cart-fab-text");
    const byKode = Object.fromEntries(window.PRODUK.map(p => [p.kode, p]));
    const total = () => [...cart].reduce((a, [k, q]) => a + byKode[k].harga * q, 0);

    function render() {
      list.innerHTML = "";
      cart.forEach((q, k) => {
        const p = byKode[k];
        const li = document.createElement("li");
        li.className = "cart-item";
        li.innerHTML =
          '<div class="ci-main"><div class="ci-name"></div><div class="ci-price"></div></div>' +
          '<div class="stepper"><button type="button" data-dec aria-label="Kurangi">−</button>' +
          '<input type="number" min="1" aria-label="Jumlah"><button type="button" data-inc aria-label="Tambah">+</button></div>' +
          '<div class="ci-sub"></div><button type="button" class="ci-x" data-rm aria-label="Hapus item">×</button>';
        $(".ci-name", li).textContent = p.nama;
        $(".ci-price", li).textContent = fmt(p.harga);
        $("input", li).value = q;
        $(".ci-sub", li).textContent = fmt(p.harga * q);
        li.dataset.kode = k;
        list.appendChild(li);
      });
      const n = [...cart.values()].reduce((a, b) => a + b, 0);
      $("#cart-empty").hidden = cart.size > 0;
      totalEl2.textContent = fmt(total());
      countEl2.textContent = n + " item";
      if (fab) fab.textContent = n ? n + " item · " + fmt(total()) : "Keranjang kosong";
      saveBtn.disabled = cart.size === 0;
      calcChange();
      $$(".tile").forEach(t => {
        const q = cart.get(t.dataset.kode) || 0;
        t.classList.toggle("in-cart", q > 0);
        $(".tile-qty", t).textContent = q ? "×" + q : "";
      });
    }
    function calcChange() {
      const paid = Number(digits(payIn.value)), due = total();
      const diff = paid - due;
      change.textContent = fmt(Math.max(diff, 0));
      change.parentElement.classList.toggle("short", paid > 0 && diff < 0);
      $("#kurang").textContent = paid > 0 && diff < 0 ? "Kurang " + fmt(-diff) : "";
    }

    $$(".tile").forEach(t => t.addEventListener("click", () => {
      cart.set(t.dataset.kode, (cart.get(t.dataset.kode) || 0) + 1);
      render();
    }));
    list.addEventListener("click", e => {
      const li = e.target.closest(".cart-item"); if (!li) return;
      const k = li.dataset.kode, q = cart.get(k);
      if (e.target.closest("[data-inc]")) cart.set(k, q + 1);
      else if (e.target.closest("[data-dec]")) { if (q > 1) cart.set(k, q - 1); else cart.delete(k); }
      else if (e.target.closest("[data-rm]")) cart.delete(k);
      else return;
      render();
    });
    list.addEventListener("change", e => {
      const li = e.target.closest(".cart-item"); if (!li) return;
      const v = Math.floor(Number(e.target.value));
      if (v >= 1) cart.set(li.dataset.kode, v); else cart.delete(li.dataset.kode);
      render();
    });
    payIn.addEventListener("input", calcChange);
    method.addEventListener("change", () => {
      payWrap.hidden = method.value !== "Tunai";
    });
    $("#btn-kosong").addEventListener("click", () => { if (cart.size && confirm("Kosongkan semua item?")) { cart.clear(); render(); } });

    // filter produk
    const ps = $("#p-search"); let pc = "";
    function filterTiles() {
      const q = ps.value.trim().toLowerCase();
      let n = 0;
      $$(".tile").forEach(t => {
        const ok = (!q || t.dataset.nama.includes(q)) && (!pc || t.dataset.cat === pc);
        t.hidden = !ok; if (ok) n++;
      });
      $("#tile-empty").hidden = n !== 0;
    }
    ps.addEventListener("input", filterTiles);
    $$(".pill").forEach(b => b.addEventListener("click", () => {
      pc = b.dataset.cat; $$(".pill").forEach(x => x.classList.toggle("on", x === b)); filterTiles();
    }));

    $("#form-jual").addEventListener("submit", e => {
      if (!cart.size) { e.preventDefault(); return toast("Pilih minimal satu produk."); }
      if (method.value === "Tunai" && Number(digits(payIn.value)) < total()) {
        e.preventDefault(); payIn.focus(); return toast("Uang diterima kurang dari total.");
      }
      $("#items-json").value = JSON.stringify([...cart].map(([k, q]) => [k, q]));
      saveBtn.disabled = true;   // data dikirim ke server (harga dihitung ulang di sana)
    });
    render();
  }
});
