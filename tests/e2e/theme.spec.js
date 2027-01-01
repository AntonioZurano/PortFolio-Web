const { test, expect } = require("@playwright/test");

test("tema-inicial-sistema sigue la preferencia sin almacenamiento previo", async ({ browser }) => {
  for (const colorScheme of ["light", "dark"]) {
    const context = await browser.newContext({ colorScheme });
    const page = await context.newPage();
    await page.goto("/index.html");
    await expect(page.locator("html")).toHaveAttribute("data-theme", colorScheme);
    expect(await page.evaluate(() => localStorage.getItem("antonio-portfolio-theme"))).toBeNull();
    await context.close();
  }
});

test("tema-persistente se mantiene al recargar y al navegar", async ({ page }) => {
  await page.emulateMedia({ colorScheme: "light" });
  await page.goto("/index.html");
  await expect(page.locator("html")).toHaveAttribute("data-theme", "light");

  await page.getByRole("button", { name: "Activar tema oscuro" }).click();
  await expect(page.locator("html")).toHaveAttribute("data-theme", "dark");
  expect(await page.evaluate(() => localStorage.getItem("antonio-portfolio-theme"))).toBe("dark");

  await page.reload();
  await expect(page.locator("html")).toHaveAttribute("data-theme", "dark");

  await page.getByRole("navigation", { name: "Principal" }).getByRole("link", { name: "Sobre mí" }).click();
  await expect(page).toHaveURL(/sobre-mi\.html$/);
  await expect(page.locator("html")).toHaveAttribute("data-theme", "dark");
});
