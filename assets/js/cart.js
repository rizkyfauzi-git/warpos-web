class PosApp {
  constructor() {
    this.products = [];
    this.init();
  }

  async init() {
    await this.loadProducts();
    this.renderProducts();
  }

  async loadProducts() {
    const res = await fetch("api.php?action=get_products");
    this.products = await res.json();
  }

  renderProducts() {
    const grid = document.getElementById("product-grid");
    if (!grid) return;
    grid.innerHTML = "";

    this.products.forEach((product) => {
      const card = document.createElement("div");
      card.className =
        "bg-white p-2 rounded-xl shadow text-center cursor-pointer border-transparent flex flex-col aspect-square justify-center contain-inline-size min-w-0 transition-all product-card";

      // Check setting for icon
      const showIcons =
        JSON.parse(localStorage.getItem("general_settings"))?.showIcons !==
        false;
      const imageHtml = showIcons
        ? `<div class="product-image">${this.getProductIcon(product)}</div>`
        : "";

      card.innerHTML = `
                ${imageHtml}
                <div class="product-name">${product.name}</div>
                <div class="product-price">Rp ${parseInt(product.price).toLocaleString()}</div>
            `;
      card.onclick = () => this.addToCart(product);
      grid.appendChild(card);
    });
  }

  getProductIcon(product) {
    if (product.icon) return product.icon;

    const name = product.name.toLowerCase();

    // Emoji Mapping
    if (name.includes("nasi")) return "🍚";
    if (name.includes("ayam")) return "🍗";
    if (name.includes("telur")) return "🍳";
    if (name.includes("ikan")) return "🐟";
    if (name.includes("sayur")) return "🥬";
    if (name.includes("pedas") || name.includes("sambal")) return "🌶️";
    if (name.includes("mie") || name.includes("bakso")) return "🍜";
    if (name.includes("curry") || name.includes("gulai")) return "🍛";
    if (name.includes("daging") || name.includes("sapi")) return "🥩";
    if (name.includes("udang")) return "🍤";

    // Drink keywords
    if (name.includes("es") || name.includes("teh") || name.includes("jeruk")) {
      if (name.includes("jeruk")) return "🍊";
      if (name.includes("kelapa")) return "🥥";
      return "🍹";
    }
    if (name.includes("kopi")) return "☕";
    if (name.includes("susu")) return "🥛";
    if (name.includes("jus")) return "🥤";

    // Category fallbacks
    const cat = product.category;
    if (cat === "Pokok") return "🍚";
    if (cat === "Lauk") return "🍱";
    if (cat === "Sayur") return "🍲";
    if (cat === "Minuman") return "🍹";

    return "🍱";
  }
}

const app = new PosApp();
window.app = app;
