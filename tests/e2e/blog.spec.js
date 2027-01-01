const { test, expect } = require("@playwright/test");

test.describe("blog-minimo", () => {
  test.use({ viewport: { width: 390, height: 844 } });

  test("conserva la corrección mínima y la fecha del cuarto artículo", async ({ page }) => {
    await page.goto("/blog.html");
    await expect(page.locator('meta[name="robots"]')).toHaveAttribute("content", "noindex, follow");
    await expect(page.getByRole("link", { name: "Saltar al contenido" })).toHaveAttribute("href", "#contenido");
    await expect(page.locator("main#contenido")).toHaveCount(1);

    const article = page.locator("article").filter({ hasText: "Cómo maquetar una web" });
    await expect(article.locator("time")).toHaveAttribute("datetime", "2024-06-01");
    await expect(article.locator("time")).toHaveText("01/06/2024");

    const toggle = page.getByRole("button", { name: "Abrir menú" });
    await expect(toggle).toHaveAttribute("aria-expanded", "false");
    await expect(toggle.locator(".menu-toggle__icon--open")).toBeVisible();
    await expect(toggle.locator(".menu-toggle__icon--close")).toBeHidden();

    await toggle.click();
    const closeToggle = page.getByRole("button", { name: "Cerrar menú" });
    await expect(closeToggle).toHaveAttribute("aria-expanded", "true");
    await expect(closeToggle.locator(".menu-toggle__icon--open")).toBeHidden();
    await expect(closeToggle.locator(".menu-toggle__icon--close")).toBeVisible();

    await page.keyboard.press("Escape");
    await expect(page.getByRole("button", { name: "Abrir menú" })).toHaveAttribute("aria-expanded", "false");
    await expect(page.getByRole("button", { name: "Abrir menú" })).toBeFocused();
  });
});
