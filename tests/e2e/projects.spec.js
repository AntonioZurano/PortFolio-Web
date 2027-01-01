const { test, expect } = require("@playwright/test");

test("proyectos-enlaces-permitidos se comprueban por href sin visitar sitios externos", async ({ page }) => {
  await page.goto("/portafolio.html");

  await expect(page.locator("#cashflow-control a")).toHaveAttribute(
    "href",
    "https://github.com/AntonioZurano/cashflow-control-case-study",
  );
  await expect(page.locator("#rentflow-control a")).toHaveCount(0);
  await expect(page.locator("#retailflow-backend a")).toHaveCount(0);
  await expect(page.locator("#separador-nominas a")).toHaveAttribute(
    "href",
    "https://github.com/AntonioZurano/SeparadorNominas",
  );

  const publicSites = [
    "https://trofeoszurano.com/",
    "https://garbicontraincendios.es/",
    "https://correduriatomasperiago.com/",
    "https://carri.es/",
    "https://zuranoyblazquez.com/",
    "https://github.com/AntonioZurano/zuranoyblazquez-case-study",
  ];

  for (const href of publicSites) {
    await expect(page.locator(`a[href="${href}"]`)).toHaveCount(1);
  }
});
