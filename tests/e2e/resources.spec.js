const { test, expect } = require("@playwright/test");
const { blockFormSubmit, watchPageErrors, expectNoHorizontalOverflow, loadLocalImages } = require("./helpers");

const pages = [
  "/index.html",
  "/sobre-mi.html",
  "/curriculum.html",
  "/portafolio.html",
  "/contacto.html",
  "/gracias.html",
  "/blog.html",
];

test.describe("regresion-recursos", () => {
  for (const path of pages) {
    test(`${path} carga recursos locales sin error de JavaScript a 390 y 1440`, async ({ page }) => {
      await blockFormSubmit(page);
      const errors = watchPageErrors(page);

      for (const width of [390, 1440]) {
        await page.setViewportSize({ width, height: width < 800 ? 844 : 900 });
        await page.goto(path);
        await loadLocalImages(page);
        const broken = await page.$$eval("img", (images) =>
          images.filter((img) => img.naturalWidth === 0).map((img) => img.getAttribute("src")),
        );
        expect(broken, `${path} a ${width}px`).toEqual([]);
        expect(await expectNoHorizontalOverflow(page), `${path} a ${width}px`).toBeLessThanOrEqual(1);
      }

      expect(errors).toEqual([]);
    });
  }

  for (const theme of ["light", "dark"]) {
    for (const width of [360, 1920]) {
      test(`Inicio y Contacto no desbordan a ${width}px en tema ${theme}`, async ({ page }) => {
        await blockFormSubmit(page);
        await page.emulateMedia({ colorScheme: theme });
        await page.setViewportSize({ width, height: width < 800 ? 844 : 1080 });

        for (const path of ["/index.html", "/contacto.html"]) {
          await page.goto(path);
          await expect(page.locator("html")).toHaveAttribute("data-theme", theme);
          expect(await expectNoHorizontalOverflow(page), `${path} ${width} ${theme}`).toBeLessThanOrEqual(1);
        }
      });
    }
  }
});
