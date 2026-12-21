// Week 13: Fetch API + JWT + CRUD untuk produk Apotek Sehat.
const API_BASE = `${window.location.origin}/api`;
const $ = (id) => document.getElementById(id);
let apiToken = localStorage.getItem("apotek_jwt") || "";
let productsCache = [];

function setStatus(message, isError = false) {
    const el = $("api-status");
    if (el) { el.textContent = message; el.style.color = isError ? "#c0392b" : "#087f5b"; }
}
function authHeaders(extra = {}) {
    return { ...extra, ...(apiToken ? { Authorization: `Bearer ${apiToken}` } : {}) };
}
async function apiRequest(path, options = {}) {
    const response = await fetch(`${API_BASE}${path}`, {
        ...options,
        headers: authHeaders(options.headers || {})
    });
    const body = await response.json().catch(() => ({}));
    if (!response.ok) throw new Error(body.message || `HTTP ${response.status}`);
    return body;
}
function clearForm() {
    $("api-product-id").value = "";
    $("api-product-form").reset();
    $("api-form-title").textContent = "Tambah Produk melalui API";
    $("api-save-btn").textContent = "Simpan Produk";
    $("api-image").required = true;
}
function renderProducts(products) {
    const list = $("api-list");
    list.innerHTML = "";
    if (!products.length) { list.textContent = "Belum ada produk."; return; }
    products.forEach(product => {
        const card = document.createElement("article");
        card.className = "api-card";
        const imageWrap = document.createElement("div");
        imageWrap.className = "product-image";
        if (product.image_url) {
            const img = document.createElement("img");
            img.src = product.image_url;
            img.alt = product.name;
            img.className = "uploaded-thumb";
            imageWrap.appendChild(img);
        } else imageWrap.textContent = "💊";
        const title = document.createElement("h3"); title.textContent = product.name;
        const category = document.createElement("small"); category.textContent = product.category;
        const desc = document.createElement("p"); desc.textContent = product.description || "";
        const price = document.createElement("strong");
        price.textContent = `Rp ${Number(product.price).toLocaleString("id-ID")}`;
        const actions = document.createElement("div"); actions.className = "product-actions";
        const edit = document.createElement("button"); edit.type = "button"; edit.className = "cart-button"; edit.textContent = "Edit";
        edit.addEventListener("click", () => beginEdit(product));
        const del = document.createElement("button"); del.type = "button"; del.className = "delete-button"; del.textContent = "Hapus";
        del.addEventListener("click", () => deleteProduct(product.id));
        actions.append(edit, del);
        card.append(imageWrap, category, title, desc, price, actions);
        list.appendChild(card);
    });
}
async function loadProducts() {
    if (!apiToken) { setStatus("Silakan login terlebih dahulu.", true); return; }
    setStatus("Mengambil data...");
    try {
        const result = await apiRequest("/programs");
        productsCache = result.data || [];
        renderProducts(productsCache);
        setStatus(`${productsCache.length} produk berhasil dimuat dari API.`);
        $("api-error").classList.add("hidden");
    } catch (error) {
        setStatus(error.message, true);
        $("api-error").classList.remove("hidden");
        $("api-error-message").textContent = error.message;
    }
}
$("api-login-form")?.addEventListener("submit", async event => {
    event.preventDefault();
    $("auth-status").textContent = "Sedang login...";
    try {
        const response = await fetch(`${API_BASE}/login`, {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify({ email: $("api-email").value, password: $("api-password").value })
        });
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || "Login gagal.");
        apiToken = data.access_token;
        localStorage.setItem("apotek_jwt", apiToken);
        $("auth-status").textContent = "Login berhasil. JWT tersimpan di browser.";
        await loadProducts();
    } catch (error) { $("auth-status").textContent = error.message; }
});
$("api-load-btn")?.addEventListener("click", loadProducts);
$("api-product-form")?.addEventListener("submit", async event => {
    event.preventDefault();
    if (!apiToken) { setStatus("Login terlebih dahulu.", true); return; }
    const id = $("api-product-id").value;
    const form = new FormData();
    form.append("name", $("api-name").value);
    form.append("category", $("api-category").value);
    form.append("price", $("api-price").value);
    form.append("description", $("api-description").value);
    if ($("api-image").files[0]) form.append("image", $("api-image").files[0]);
    if (id) form.append("_method", "PUT");
    try {
        const result = await apiRequest(id ? `/programs/${id}` : "/programs", { method: "POST", body: form });
        setStatus(result.message);
        clearForm();
        await loadProducts();
    } catch (error) { setStatus(error.message, true); }
});
function beginEdit(product) {
    $("api-product-id").value = product.id;
    $("api-name").value = product.name;
    $("api-category").value = product.category;
    $("api-price").value = product.price;
    $("api-description").value = product.description || "";
    $("api-image").required = false;
    $("api-form-title").textContent = `Edit Produk #${product.id}`;
    $("api-save-btn").textContent = "Simpan Perubahan";
    $("api-form-title").scrollIntoView({ behavior: "smooth", block: "center" });
}
async function deleteProduct(id) {
    if (!confirm("Yakin ingin menghapus produk ini?")) return;
    try {
        const result = await apiRequest(`/programs/${id}`, { method: "DELETE" });
        setStatus(result.message);
        await loadProducts();
    } catch (error) { setStatus(error.message, true); }
}
$("api-cancel-edit")?.addEventListener("click", clearForm);
if (apiToken) {
    $("auth-status").textContent = "Token JWT ditemukan di browser. Memuat data...";
    loadProducts();
}
