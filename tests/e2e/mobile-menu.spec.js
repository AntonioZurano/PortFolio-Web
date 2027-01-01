const { test, expect } = require("@playwright/test");

test.describe("menu-movil-teclado", () => {
  test.use({ viewport: { width: 390, height: 844 } });

  test("abre con teclado, cierra con Escape y devuelve el foco", async ({ page }) => {
    await page.goto("/index.html");
    const toggle = page.getByRole("button", { name: "Abrir menú" });
    await toggle.focus();
    await page.keyboard.press("Enter");

    await expect(page.getByRole("button", { name: "Cerrar menú" })).toHaveAttribute("aria-expanded", "true");
    await expect(page.getByRole("navigation", { name: "Principal" }).getByRole("link", { name: "Inicio" })).toBeFocused();

    await page.keyboard.press("Escape");
    await expect(page.getByRole("button", { name: "Abrir menú" })).toHaveAttribute("aria-expanded", "false");
    await expect(page.getByRole("button", { name: "Abrir menú" })).toBeFocused();
    await expect(page.locator("#menu-principal")).toBeHidden();
  });

  test("cierra el menú cuando el foco sale y no crea un ciclo de Tab", async ({ page }) => {
    await page.goto("/index.html");
    await page.getByRole("button", { name: "Abrir menú" }).click();
    const github = page.locator('#menu-principal a[href="https://github.com/AntonioZurano"]');
    await github.focus();
    await page.keyboard.press("Tab");

    await expect(page.locator("#menu-principal")).toBeHidden();
    await expect(page.getByRole("button", { name: "Abrir menú" })).toHaveAttribute("aria-expanded", "false");
    await expect(page.getByRole("link", { name: "Ver proyectos" })).toBeFocused();

    await page.getByRole("button", { name: "Abrir menú" }).click();
    await expect(page.locator('#menu-principal a[href="index.html"]')).toBeFocused();
    await page.keyboard.press("Shift+Tab");
    await expect(page.getByRole("button", { name: "Cerrar menú" })).toBeFocused();
    await expect(page.locator("#menu-principal")).toBeVisible();
  });
});
