const { test, expect } = require("@playwright/test");
const { blockFormSubmit } = require("./helpers");

test.describe("contacto-formulario", () => {
  test.beforeEach(async ({ page }) => {
    await blockFormSubmit(page);
  });

  test("asocia etiquetas y no envía un formulario vacío o con correo inválido", async ({ page }) => {
    const formSubmitRequests = [];
    page.on("request", (request) => {
      if (/formsubmit\.co/i.test(request.url())) {
        formSubmitRequests.push(request.url());
      }
    });

    await page.goto("/contacto.html");

    const fields = [
      ["Nombre", "contact-name"],
      ["Correo electrónico", "contact-email"],
      ["Asunto", "contact-subject"],
      ["Mensaje", "contact-message"],
    ];

    for (const [label, id] of fields) {
      await expect(page.getByLabel(label)).toHaveAttribute("id", id);
      await expect(page.locator(`#${id}`)).toHaveAttribute("required", "");
    }

    await expect(page.locator("#contact-name")).toHaveAttribute("type", "text");
    await expect(page.locator("#contact-email")).toHaveAttribute("type", "email");
    await expect(page.locator("form.contact__form")).toHaveAttribute(
      "action",
      "https://formsubmit.co/azubla75@gmail.com",
    );

    await page.getByRole("button", { name: "Enviar mensaje" }).click();
    await expect(page).toHaveURL(/contacto\.html$/);
    expect(await page.locator("#contact-name").evaluate((field) => field.validity.valueMissing)).toBe(true);

    await page.locator("#contact-name").fill("Nombre de prueba");
    await page.locator("#contact-email").fill("correo-invalido");
    await page.locator("#contact-subject").fill("Asunto de prueba");
    await page.locator("#contact-message").fill("Mensaje de prueba");
    await page.getByRole("button", { name: "Enviar mensaje" }).click();
    await expect(page).toHaveURL(/contacto\.html$/);
    expect(await page.locator("#contact-email").evaluate((field) => field.validity.typeMismatch)).toBe(true);
    expect(formSubmitRequests).toEqual([]);
  });
});
