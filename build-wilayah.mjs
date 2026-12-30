import fs from "fs";

const sql = fs.readFileSync("wilayah.sql", "utf8");
const regex = /\('([\d.]+)'\s*,\s*'((?:[^'\\]|\\.)*)'\)/g;

const provinces = [];
const cities = {};
const districts = {};

let match;
while ((match = regex.exec(sql)) !== null) {
  const dottedCode = match[1].trim();
  const name = match[2].replace(/\\'/g, "'").trim();
  const parts = dottedCode.split(".");

  if (parts.length === 1) {
    provinces.push({ code: dottedCode, name });
  } else if (parts.length === 2) {
    const provCode = parts[0];
    cities[provCode] = cities[provCode] || [];
    cities[provCode].push({ code: dottedCode, name });
  } else if (parts.length === 3) {
    const cityCode = `${parts[0]}.${parts[1]}`;
    districts[cityCode] = districts[cityCode] || [];
    districts[cityCode].push({
      code: dottedCode,
      id: dottedCode.replace(/\./g, ""), // misal 16.73.01 -> 167301
      name
    });
  }
}

fs.writeFileSync("wilayah.json", JSON.stringify({ provinces, cities, districts }));
console.log(`Selesai: ${provinces.length} provinsi dimuat ke wilayah.json`);
