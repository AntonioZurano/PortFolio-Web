const { test, expect } = require("@playwright/test");
const { blockFormSubmit } = require("./helpers");

const notice =
  "El formulario de contacto no está disponible temporalmente. Puedes escribirme directamente por correo electrónico.";

test.describe("contacto-correo-temporal", () => {
  test.beforeEach(async ({ page }) => {
    await blockFormSubmit(page);
  });

  test("muestra el aviso temporal y el enlace de correo, sin formulario de envío", async ({ page }) => {
    const formSubmitRequests = [];
    page.on("request", (request) => {
      if (/formsubmit\.co/i.test(request.url())) {
        formSubmitRequests.push(request.url());
      }
    });

    await page.goto("/contacto.html");

    await expect(page.getByText(notice)).toBeVisible();
    await expect(page.getByText("Lorca, Murcia")).toBeVisible();
    await expect(page.getByRole("link", { name: "+34 617 414 350" })).toHaveAttribute("href", "tel:+34617414350");
    await expect(page.locator(".contact__facts").getByRole("link", { name: "azurano@outlook.es" })).toHaveAttribute(
      "href",
      "mailto:azurano@outlook.es",
    );

    const mailAction = page.getByRole("link", { name: "Escribir por correo" });
    await expect(mailAction).toBeVisible();
    await expect(mailAction).toHaveAttribute("href", "mailto:azurano@outlook.es");

    await expect(page.locator("form")).toHaveCount(0);
    await expect(page.getByRole("button", { name: "Enviar mensaje" })).toHaveCount(0);
    await expect(page.locator("input, textarea, select")).toHaveCount(0);
    expect(await page.content()).not.toMatch(/formsubmit\.co/i);
    expect(formSubmitRequests).toEqual([]);
  });

  test("el enlace de correo recibe el foco por teclado y no abre la página de agradecimiento", async ({ page }) => {
    const formSubmitRequests = [];
    page.on("request", (request) => {
      if (/formsubmit\.co/i.test(request.url())) {
        formSubmitRequests.push(request.url());
      }
    });

    await page.goto("/contacto.html");
    const mailAction = page.getByRole("link", { name: "Escribir por correo" });
    await mailAction.focus();
    await expect(mailAction).toBeFocused();
    await expect(mailAction).toHaveAttribute("href", "mailto:azurano@outlook.es");
    await expect(page).toHaveURL(/contacto\.html$/);
    await expect(page.getByRole("heading", { level: 1 })).toHaveText("Contacto");
    expect(formSubmitRequests).toEqual([]);
  });
});
