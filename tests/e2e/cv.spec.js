const { test, expect } = require("@playwright/test");

test("cv-descargable responde en local y conserva el nombre aprobado", async ({ page, request }) => {
  const response = await request.get("/CV/CV_Antonio_Zurano.pdf");
  expect(response.ok()).toBeTruthy();
  const body = await response.body();
  expect(body.subarray(0, 4).toString()).toBe("%PDF");

  await page.goto("/index.html");
  const homeDownload = page.getByRole("link", { name: "Descargar CV" }).first();
  await expect(homeDownload).toHaveAttribute("href", "CV/CV_Antonio_Zurano.pdf");
  await expect(homeDownload).toHaveAttribute("download", "CV_Antonio_Zurano.pdf");

  await page.goto("/curriculum.html");
  const cvDownload = page.getByRole("link", { name: "Descargar CV completo" }).first();
  await expect(cvDownload).toHaveAttribute("href", "CV/CV_Antonio_Zurano.pdf");
  await expect(cvDownload).toHaveAttribute("download", "CV_Antonio_Zurano_Desarrollador_Python_FullStack.pdf");
});
