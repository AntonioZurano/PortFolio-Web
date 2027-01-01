const { test, expect } = require("@playwright/test");

test("agradecimiento se abre de forma directa y vuelve a Inicio", async ({ page }) => {
  await page.goto("/gracias.html");
  await expect(page.getByRole("heading", { level: 1 })).toHaveText("Mensaje enviado");
  await expect(page.getByText("Gracias por tu mensaje. Te responderé en cuanto pueda.")).toBeVisible();
  await page.getByRole("link", { name: "Volver al inicio" }).click();
  await expect(page).toHaveURL(/index\.html$/);
  await expect(page.getByRole("heading", { level: 1 })).toContainText("Antonio Zurano Blázquez");
});
