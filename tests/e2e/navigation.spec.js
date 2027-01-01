const { test, expect } = require("@playwright/test");
const { blockFormSubmit } = require("./helpers");

const pages = [
  { name: "Inicio", path: "/index.html", heading: "Antonio Zurano Blázquez" },
  { name: "Sobre mí", path: "/sobre-mi.html", heading: "Sobre mí" },
  { name: "Currículum", path: "/curriculum.html", heading: "Currículum" },
  { name: "Proyectos", path: "/portafolio.html", heading: "Proyectos" },
  { name: "Contacto", path: "/contacto.html", heading: "Contacto" },
];

test.describe("navegacion-escritorio", () => {
  test.use({ viewport: { width: 1440, height: 900 } });

  test("recorre las páginas principales y marca la página actual", async ({ page }) => {
    await blockFormSubmit(page);
    await page.goto("/index.html");

    const nav = page.getByRole("navigation", { name: "Principal" });
    await expect(nav.getByRole("link", { name: "Blog" })).toHaveCount(0);

    for (const item of pages) {
      await nav.getByRole("link", { name: item.name, exact: true }).click();
      await expect(page).toHaveURL(new RegExp(`${item.path.replace(".", "\\.")}$`));
      await expect(page.getByRole("heading", { level: 1 })).toContainText(item.heading);
      await expect(nav.locator('[aria-current="page"]')).toHaveText(item.name);
    }
  });
});
