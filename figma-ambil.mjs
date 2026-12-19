// Mengambil satu frame Figma: gambar PNG, data desain, dan aset foto.
// Jalankan: node --env-file=.env figma-ambil.mjs   (Node.js 20.6 ke atas)
import { mkdir, writeFile, readFile, access } from "node:fs/promises";

const FILE_KEY = "ByhDSgR3jgWtWN0Km5ZRZm";
const NODE_ID = process.argv[2] ?? "359:134";
const OUT = process.argv[3] ?? `figma-desain/${NODE_ID.replace(":", "-")}`;
const TOKEN = process.env.FIGMA_TOKEN;

if (!TOKEN) {
  console.error("FIGMA_TOKEN belum ada. Buat file .env berisi: FIGMA_TOKEN=token_anda");
  process.exit(1);
}

async function api(path) {
  const res = await fetch("https://api.figma.com/v1" + path, { headers: { "X-Figma-Token": TOKEN } });
  if (!res.ok) {
    const retryAfter = res.headers.get("retry-after") ?? "(tidak ada)";
    const detail = (await res.text()).slice(0, 300);
    if (res.status === 429) {
      throw new Error(`Figma 429 (rate limit). Retry-After: ${retryAfter}. ${detail}`);
    }
    if (res.status === 403) {
      throw new Error(`Figma 403 (ditolak). Retry-After: ${retryAfter}. ${detail}`);
    }
    throw new Error(`Figma menolak (${res.status}). Retry-After: ${retryAfter}. ${detail}`);
  }
  return res.json();
}

const ada = (p) => access(p).then(() => true, () => false);

async function unduh(url, tujuan) {
  const res = await fetch(url);
  if (!res.ok) throw new Error(`Gagal mengunduh ${tujuan} (${res.status})`);
  await writeFile(tujuan, Buffer.from(await res.arrayBuffer()));
}

const hex = (c) =>
  "#" + [c.r, c.g, c.b].map((v) => Math.round(v * 255).toString(16).padStart(2, "0")).join("");

const warna = new Set();
const font = new Set();
const gambar = new Set();

// Meringkas data Figma supaya muat dibaca AI
function ringkas(n, induk) {
  if (n.visible === false) return null;
  const o = { nama: n.name, tipe: n.type };
  const b = n.absoluteBoundingBox;
  if (b) {
    o.x = Math.round(b.x - (induk?.x ?? b.x));
    o.y = Math.round(b.y - (induk?.y ?? b.y));
    o.lebar = Math.round(b.width);
    o.tinggi = Math.round(b.height);
  }
  for (const f of n.fills ?? []) {
    if (f.visible === false) continue;
    if (f.type === "SOLID") {
      const h = hex(f.color);
      warna.add(h);
      o.warna = h;
      const alpha = (f.opacity ?? 1) * (f.color.a ?? 1);
      if (alpha < 1) o.transparansi = Number(alpha.toFixed(2));
    }
    if (f.type === "IMAGE") {
      gambar.add(f.imageRef);
      o.gambar = `aset/${f.imageRef}`;
    }
  }
  if (n.type === "TEXT") {
    const s = n.style ?? {};
    o.teks = n.characters;
    o.font = `${s.fontFamily} ${s.fontWeight} ${s.fontSize}px / ${Math.round(s.lineHeightPx ?? 0)}px`;
    o.rata = s.textAlignHorizontal;
    font.add(`${s.fontFamily} ${s.fontWeight}`);
  }
  for (const k of ["layoutMode", "itemSpacing", "paddingTop", "paddingRight", "paddingBottom",
    "paddingLeft", "primaryAxisAlignItems", "counterAxisAlignItems", "cornerRadius", "strokeWeight"]) {
    if (n[k] !== undefined && n[k] !== 0 && n[k] !== "NONE") o[k] = n[k];
  }
  const garis = (n.strokes ?? []).find((s) => s.type === "SOLID" && s.visible !== false);
  if (garis) o.warnaGaris = hex(garis.color);
  else delete o.strokeWeight;
  if (n.children) o.isi = n.children.map((c) => ringkas(c, b)).filter(Boolean);
  return o;
}

await mkdir(`${OUT}/aset`, { recursive: true });

// Data yang sudah tersimpan dipakai ulang agar hemat kuota
let data;
if (await ada(`${OUT}/data-mentah.json`)) {
  data = JSON.parse(await readFile(`${OUT}/data-mentah.json`, "utf8"));
} else {
  data = await api(`/files/${FILE_KEY}/nodes?ids=${NODE_ID}`);
  await writeFile(`${OUT}/data-mentah.json`, JSON.stringify(data));
}

const node = data.nodes?.[NODE_ID]?.document;
if (!node) throw new Error(`Frame ${NODE_ID} tidak ditemukan.`);

const pohon = ringkas(node);
await writeFile(`${OUT}/ringkasan.json`,
  JSON.stringify({ warna: [...warna], font: [...font], desain: pohon }, null, 1));
console.log("Selesai: ringkasan.json");

if (!(await ada(`${OUT}/desain.png`))) {
  const r = await api(`/images/${FILE_KEY}?ids=${NODE_ID}&format=png&scale=2`);
  if (!r.images?.[NODE_ID]) throw new Error("Figma tidak menghasilkan gambar untuk frame ini.");
  await unduh(r.images[NODE_ID], `${OUT}/desain.png`);
}
console.log("Selesai: desain.png");

if (gambar.size && process.env.FIGMA_AMBIL_ASET === "1") {
  const r = await api(`/files/${FILE_KEY}/images`);
  for (const ref of gambar) {
    const url = r.meta?.images?.[ref];
    if (!url) continue;
    const res = await fetch(url);
    if (!res.ok) { console.warn("Lewati aset", ref); continue; }
    const jenis = res.headers.get("content-type") ?? "";
    const ext = jenis.includes("jpeg") ? "jpg" : jenis.includes("svg") ? "svg" : jenis.includes("gif") ? "gif" : "png";
    await writeFile(`${OUT}/aset/${ref}.${ext}`, Buffer.from(await res.arrayBuffer()));
  }
  console.log(`Selesai: ${gambar.size} aset foto`);
}
