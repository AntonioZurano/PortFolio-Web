const { test, expect } = require("@playwright/test");
const { blockFormSubmit } = require("./helpers");

test.describe("contacto-formulario-propio", () => {
  test.beforeEach(async ({ page }) => {
    await blockFormSubmit(page);
  });

  test("muestra el formulario, el correo alternativo y no usa FormSubmit", async ({ page }) => {
    const formSubmitRequests = [];
    page.on("request", (request) => {
      if (/formsubmit\.co/i.test(request.url())) {
        formSubmitRequests.push(request.url());
      }
    });

    await page.goto("/contacto.html");

    await expect(page.getByRole("heading", { level: 1 })).toHaveText("Contacto");
    await expect(page.getByLabel("Nombre")).toBeVisible();
    await expect(page.getByLabel("Correo electrónico")).toBeVisible();
    await expect(page.getByLabel("Asunto")).toBeVisible();
    await expect(page.getByLabel("Mensaje")).toBeVisible();
    await expect(page.getByRole("button", { name: "Enviar mensaje" })).toBeVisible();
    await expect(page.locator(".contact__facts").getByRole("link", { name: "azurano@outlook.es" })).toHaveAttribute(
      "href",
      "mailto:azurano@outlook.es",
    );
    await expect(page.locator(".contact__notice").getByRole("link", { name: "azurano@outlook.es" })).toHaveAttribute(
      "href",
      "mailto:azurano@outlook.es",
    );
    expect(await page.content()).not.toMatch(/formsubmit\.co/i);
    expect(formSubmitRequests).toEqual([]);
  });

  test("un envío válido llega a la página de agradecimiento sin llamar a FormSubmit", async ({ page }) => {
    const formSubmitRequests = [];
    page.on("request", (request) => {
      if (/formsubmit\.co/i.test(request.url())) {
        formSubmitRequests.push(request.url());
      }
    });

    await page.goto("/contacto.html");
    await page.getByLabel("Nombre").fill("Visitante de prueba");
    await page.getByLabel("Correo electrónico").fill("visitante@example.com");
    await page.getByLabel("Asunto").fill("Consulta de prueba");
    await page.getByLabel("Mensaje").fill("Mensaje de prueba local.");
    await page.getByRole("button", { name: "Enviar mensaje" }).click();

    await expect(page).toHaveURL(/gracias\.html$/);
    await expect(page.getByRole("heading", { level: 1 })).toHaveText("Mensaje enviado");
    expect(formSubmitRequests).toEqual([]);
  });
});
