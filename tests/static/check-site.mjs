import { readFileSync, existsSync } from "node:fs";
import { dirname, resolve } from "node:path";
import { fileURLToPath } from "node:url";

const root = resolve(dirname(fileURLToPath(import.meta.url)), "../..");
const errors = [];

function read(relativePath) {
  return readFileSync(resolve(root, relativePath), "utf8");
}

function fail(message) {
  errors.push(message);
}

function attr(html, pattern) {
  const match = html.match(pattern);
  return match ? match[1].trim() : null;
}

function localTarget(pagePath, reference) {
  const clean = reference.split("#")[0].split("?")[0];
  if (!clean) {
    return null;
  }
  if (clean.startsWith("/")) {
    return resolve(root, `.${clean}`);
  }
  return resolve(root, dirname(pagePath), clean);
}

const publicPages = [
  "index.html",
  "sobre-mi.html",
  "curriculum.html",
  "portafolio.html",
  "contacto.html",
  "gracias.html",
  "blog.html",
];

const indexable = {
  "index.html": "https://dev.antoniozurano.com/",
  "sobre-mi.html": "https://dev.antoniozurano.com/sobre-mi.html",
  "curriculum.html": "https://dev.antoniozurano.com/curriculum.html",
  "portafolio.html": "https://dev.antoniozurano.com/portafolio.html",
  "contacto.html": "https://dev.antoniozurano.com/contacto.html",
};

for (const page of publicPages) {
  const html = read(page);
  const references = [...html.matchAll(/\b(?:href|src)=["']([^"']+)["']/g)].map((match) => match[1]);
  for (const reference of references) {
    if (/^(https?:|mailto:|tel:|data:|#)/.test(reference)) {
      continue;
    }
    const target = localTarget(page, reference);
    if (target && !existsSync(target)) {
      fail(`${page} referencia un recurso local inexistente: ${reference}`);
    }
  }

  if (/href=["']#["']/.test(html)) {
    fail(`${page} contiene un enlace href="#"`);
  }
  if (/CV Antonio Zurano_1\.pdf|CV_Antonio_Zurano_2\.pdf/.test(html)) {
    fail(`${page} referencia un PDF histórico retirado`);
  }
}

for (const [page, canonical] of Object.entries(indexable)) {
  const html = read(page);
  const title = attr(html, /<title>([^<]+)<\/title>/);
  const description = attr(html, /<meta\s+name="description"\s+content="([^"]+)"/s)
    || attr(html, /<meta\s+name="description"\s*\n\s*content="([^"]+)"/);
  const robots = attr(html, /<meta\s+name="robots"\s+content="([^"]+)"/);
  const canonicalHref = attr(html, /<link\s+rel="canonical"\s+href="([^"]+)"/);
  const ogImage = attr(html, /<meta\s+property="og:image"\s+content="([^"]+)"/);
  const ogWidth = attr(html, /<meta\s+property="og:image:width"\s+content="([^"]+)"/);
  const ogHeight = attr(html, /<meta\s+property="og:image:height"\s+content="([^"]+)"/);
  const twitterImage = attr(html, /<meta\s+name="twitter:image"\s+content="([^"]+)"/);
  const twitterCard = attr(html, /<meta\s+name="twitter:card"\s+content="([^"]+)"/);

  if (!title) fail(`${page} no tiene title`);
  if (!description) fail(`${page} no tiene description`);
  if (robots !== "index, follow") fail(`${page} no declara index, follow`);
  if (canonicalHref !== canonical) fail(`${page} tiene canonical inesperado: ${canonicalHref}`);
  if (ogImage !== "https://dev.antoniozurano.com/assets/img/og-image.jpg") fail(`${page} no usa la imagen social definitiva`);
  if (ogWidth !== "1200" || ogHeight !== "630") fail(`${page} no declara la imagen social de 1200 × 630`);
  if (twitterImage !== "https://dev.antoniozurano.com/assets/img/og-image.jpg") fail(`${page} no usa la imagen de Twitter definitiva`);
  if (twitterCard !== "summary_large_image") fail(`${page} no declara twitter:card summary_large_image`);
}

for (const page of ["gracias.html", "blog.html"]) {
  const html = read(page);
  const robots = attr(html, /<meta\s+name="robots"\s+content="([^"]+)"/);
  if (robots !== "noindex, follow") fail(`${page} debe declarar noindex, follow`);
}

const indexHtml = read("index.html");
const jsonLdBlocks = [...indexHtml.matchAll(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/g)];
if (jsonLdBlocks.length !== 1) fail("Inicio debe tener un único bloque JSON-LD");
if (!jsonLdBlocks[0][1].includes("https://dev.antoniozurano.com/assets/img/og-image.jpg")) {
  fail("El JSON-LD de Inicio no usa la imagen social definitiva");
}
for (const page of publicPages.filter((page) => page !== "index.html")) {
  if (read(page).includes("application/ld+json")) {
    fail(`${page} no debe duplicar JSON-LD`);
  }
}

const robots = read("robots.txt");
if (!/Allow:\s*\//.test(robots)) fail("robots.txt no permite el rastreo");
if (/Disallow:\s*\/(CV|assets)/.test(robots)) fail("robots.txt bloquea recursos necesarios");
if (!robots.includes("Sitemap: https://dev.antoniozurano.com/sitemap.xml")) fail("robots.txt no declara el sitemap");

const sitemap = read("sitemap.xml");
const locations = [...sitemap.matchAll(/<loc>([^<]+)<\/loc>/g)].map((match) => match[1]);
const expectedLocations = Object.values(indexable);
if (JSON.stringify(locations) !== JSON.stringify(expectedLocations)) {
  fail(`sitemap.xml no contiene solo las URL canónicas: ${locations.join(", ")}`);
}
if (/gracias\.html|blog\.html/.test(sitemap)) fail("sitemap.xml incluye una página no indexable");

const image = readFileSync(resolve(root, "assets/img/og-image.jpg"));
if (image[0] !== 0xff || image[1] !== 0xd8) fail("La imagen social no es un JPEG");
let offset = 2;
let width = 0;
let height = 0;
while (offset < image.length) {
  if (image[offset] !== 0xff) break;
  const marker = image[offset + 1];
  const size = image.readUInt16BE(offset + 2);
  if (marker === 0xc0 || marker === 0xc2) {
    height = image.readUInt16BE(offset + 5);
    width = image.readUInt16BE(offset + 7);
    break;
  }
  offset += 2 + size;
}
if (width !== 1200 || height !== 630) fail(`La imagen social mide ${width} × ${height}`);

const publishedText = [
  ...publicPages,
  "robots.txt",
  "sitemap.xml",
  "manifest.json",
].map((file) => read(file)).join("\n");
if (/CV Antonio Zurano_1\.pdf|CV_Antonio_Zurano_2\.pdf/.test(publishedText)) {
  fail("Un recurso publicado referencia un PDF histórico retirado");
}
if (!existsSync(resolve(root, "CV/CV_Antonio_Zurano.pdf"))) fail("Falta CV/CV_Antonio_Zurano.pdf");
if (!existsSync(resolve(root, "CV/CV_Antonio_Zurano_Desarrollador_Python_FullStack.pdf"))) {
  fail("Falta CV/CV_Antonio_Zurano_Desarrollador_Python_FullStack.pdf");
}

const contactHtml = read("contacto.html");
if (/formsubmit\.co/i.test(contactHtml)) fail("contacto.html todavía envía a formsubmit.co");
if (!/<form\b[^>]*method="post"[^>]*action="contact\/send\.php"/i.test(contactHtml)
  && !/<form\b[^>]*action="contact\/send\.php"[^>]*method="post"/i.test(contactHtml)) {
  fail("contacto.html no envía el formulario al endpoint propio");
}
for (const field of ["name", "email", "subject", "message"]) {
  if (!contactHtml.includes(`name="${field}"`)) fail(`contacto.html no incluye el campo ${field}`);
}
if (!contactHtml.includes('name="website"')) fail("contacto.html no incluye el campo trampa");
if (!contactHtml.includes(">Enviar mensaje</button>")) fail("contacto.html no muestra el botón Enviar mensaje");
if (!contactHtml.includes('href="mailto:azurano@outlook.es"')) fail("contacto.html no enlaza el correo profesional");
if (/smtp_password|PORTFOLIO_CONTACT_CONFIG/i.test(contactHtml)) fail("contacto.html expone configuración privada");
if (!existsSync(resolve(root, "contact/send.php"))) fail("Falta contact/send.php");
if (!existsSync(resolve(root, "vendor/autoload.php"))) fail("Falta vendor/autoload.php");
if (!existsSync(resolve(root, "contact/lib/.htaccess"))) fail("Falta la denegación de contact/lib");
if (!existsSync(resolve(root, "vendor/.htaccess"))) fail("Falta la denegación de vendor");
if (!existsSync(resolve(root, "tests/.htaccess"))) fail("Falta la denegación de tests");
if (!read("tests/contact/write-config.php").includes("cli_only.php")) fail("write-config.php debe limitarse a CLI");
if (!read("tests/contact/run.php").includes("cli_only.php")) fail("run.php debe limitarse a CLI");
if (!read("contact/lib/rate_limit.php").includes("HTTP_CF_CONNECTING_IP")) fail("El límite de frecuencia debe revisar la cabecera de Cloudflare");
if (read("contact/lib/rate_limit.php").includes("hash('sha256', $ip)")) fail("El límite no debe seguir usando solo REMOTE_ADDR");
if (existsSync(resolve(root, "contact-config.php"))) fail("Hay una configuración privada dentro del repositorio");
const sendPhp = read("contact/send.php");
if (!sendPhp.includes("CONTACT_RECIPIENT") && !read("contact/lib/bootstrap.php").includes("azurano@outlook.es")) {
  fail("El endpoint no fija el destinatario principal");
}
if (/formsubmit\.co|gmail\.com/i.test(sendPhp)) fail("El endpoint referencia un servicio de correo no permitido");

if (errors.length) {
  console.error(errors.join("\n"));
  process.exit(1);
}

console.log("Comprobación estática correcta.");
