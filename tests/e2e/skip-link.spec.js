const { test, expect } = require("@playwright/test");

test("salto-contenido lleva el foco al contenido principal", async ({ page }) => {
  await page.goto("/index.html");
  await page.keyboard.press("Tab");
  const skip = page.getByRole("link", { name: "Saltar al contenido" });
  await expect(skip).toBeFocused();
  await page.keyboard.press("Enter");
  await expect(page).toHaveURL(/#contenido$/);
  await expect(page.locator("main#contenido")).toBeVisible();
});
