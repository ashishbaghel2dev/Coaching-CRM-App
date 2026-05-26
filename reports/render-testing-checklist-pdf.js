import path from 'path';
import { fileURLToPath } from 'url';
import puppeteer from 'puppeteer';

(async () => {
  const __dirname = path.dirname(fileURLToPath(import.meta.url));
  const htmlPath = path.resolve(__dirname, 'coaching-app-testing-checklist.html');
  const pdfPath = path.resolve(__dirname, 'coaching-app-full-testing-checklist.pdf');

  const browser = await puppeteer.launch({
    headless: 'new',
    args: ['--no-sandbox', '--disable-setuid-sandbox']
  });

  const page = await browser.newPage();
  await page.goto(`file://${htmlPath}`, { waitUntil: 'networkidle0' });
  await page.pdf({
    path: pdfPath,
    format: 'A4',
    printBackground: true,
    preferCSSPageSize: true
  });

  await browser.close();
  console.log(pdfPath);
})();
