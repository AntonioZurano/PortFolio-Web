const { test, expect } = require("@playwright/test");

test("portada-anclas abre la sección y las fichas de proyecto", async ({ page }) => {
  await page.goto("/index.html");
  await page.getByRole("link", { name: "Ver proyectos" }).click();
  await expect(page).toHaveURL(/#proyectos$/);
  await expect(page.locator("#proyectos")).toBeVisible();

  const homeLinks = [
    ["Ver ficha de RentFlow Control", "rentflow-control"],
    ["Ver ficha de CashFlow Control", "cashflow-control"],
    ["Ver ficha de RetailFlow Backend", "retailflow-backend"],
  ];

  for (const [name, id] of homeLinks) {
    await page.goto("/index.html");
    await page.getByRole("link", { name }).click();
    await expect(page).toHaveURL(new RegExp(`portafolio\\.html#${id}$`));
    await expect(page.locator(`#${id}`)).toBeVisible();
  }

  const cvLinks = [
    ["Ver ficha de RetailFlow Backend", "retailflow-backend"],
    ["Ver ficha de RentFlow Control", "rentflow-control"],
    ["Ver ficha de CashFlow Control", "cashflow-control"],
  ];

  for (const [name, id] of cvLinks) {
    await page.goto("/curriculum.html");
    await page.getByRole("link", { name }).click();
    await expect(page).toHaveURL(new RegExp(`portafolio\\.html#${id}$`));
    await expect(page.locator(`#${id}`)).toBeVisible();
  }
});
