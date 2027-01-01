async function blockFormSubmit(page) {
  await page.route(/https?:\/\/([^/]*\.)?formsubmit\.co\//i, (route) => route.abort());
}

function watchPageErrors(page) {
  const errors = [];
  page.on("pageerror", (error) => {
    errors.push(error.message);
  });
  return errors;
}

async function expectNoHorizontalOverflow(page) {
  const overflow = await page.evaluate(() => {
    const root = document.documentElement;
    return Math.max(root.scrollWidth, document.body.scrollWidth) - root.clientWidth;
  });
  return overflow;
}

async function loadLocalImages(page) {
  await page.evaluate(() => {
    document.querySelectorAll("img").forEach((img) => {
      img.loading = "eager";
    });
  });
  await page.waitForFunction(() => [...document.images].every((img) => img.complete));
}

module.exports = {
  blockFormSubmit,
  watchPageErrors,
  expectNoHorizontalOverflow,
  loadLocalImages,
};
