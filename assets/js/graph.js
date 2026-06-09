// Render graf SVG dari data PHP
function renderGraph(containerId, data, pathIds) {
  const { rooms, edges } = data;
  pathIds = pathIds || [];

  // Hitung bounding box dari posisi ruangan
  const PAD = 60;
  let maxX = 0, maxY = 0;
  rooms.forEach(r => {
    if (r.pos_x > maxX) maxX = r.pos_x;
    if (r.pos_y > maxY) maxY = r.pos_y;
  });
  const W = maxX + PAD * 2;
  const H = maxY + PAD + 40; // ruang ekstra untuk label atas

  const svgNS = "http://www.w3.org/2000/svg";
  const svg = document.createElementNS(svgNS, "svg");
  svg.setAttribute("width", "100%");
  svg.setAttribute("viewBox", `0 0 ${W} ${H}`);
  svg.setAttribute("style", `min-height:${Math.min(H, 520)}px`);

  const pathSet = new Set();
  for (let i = 0; i < pathIds.length - 1; i++) {
    const a = Math.min(pathIds[i], pathIds[i + 1]);
    const b = Math.max(pathIds[i], pathIds[i + 1]);
    pathSet.add(a + "-" + b);
  }

  const byId = {};
  rooms.forEach(r => byId[r.id] = r);

  // Definisi arrow marker untuk garis rute (opsional hiasan)
  const defs = document.createElementNS(svgNS, "defs");
  svg.appendChild(defs);

  // ── Gambar edges ──
  edges.forEach(e => {
    const a = byId[e.dari_id], b = byId[e.ke_id];
    if (!a || !b) return;

    const ka = Math.min(e.dari_id, e.ke_id);
    const kb = Math.max(e.dari_id, e.ke_id);
    const inPath = pathSet.has(ka + "-" + kb);

    // Geser label sedikit agar tidak menimpa garis
    const dx = b.pos_x - a.pos_x;
    const dy = b.pos_y - a.pos_y;
    const len = Math.sqrt(dx * dx + dy * dy) || 1;
    // Titik di 1/2 panjang, geser tegak lurus 10px
    const mx = (a.pos_x + b.pos_x) / 2 - (dy / len) * 10;
    const my = (a.pos_y + b.pos_y) / 2 + (dx / len) * 10;

    const line = document.createElementNS(svgNS, "line");
    line.setAttribute("x1", a.pos_x);
    line.setAttribute("y1", a.pos_y);
    line.setAttribute("x2", b.pos_x);
    line.setAttribute("y2", b.pos_y);
    line.setAttribute("stroke", inPath ? "#2563eb" : "#cbd5e1");
    line.setAttribute("stroke-width", inPath ? 4 : 2);
    if (inPath) line.setAttribute("stroke-linecap", "round");
    svg.appendChild(line);

    // Label jarak: background putih + teks
    const labelW = 32, labelH = 18;
    const bg = document.createElementNS(svgNS, "rect");
    bg.setAttribute("x", mx - labelW / 2);
    bg.setAttribute("y", my - labelH / 2);
    bg.setAttribute("width", labelW);
    bg.setAttribute("height", labelH);
    bg.setAttribute("rx", 4);
    bg.setAttribute("fill", inPath ? "#dbeafe" : "#fff");
    bg.setAttribute("stroke", inPath ? "#93c5fd" : "#e2e8f0");
    svg.appendChild(bg);

    const t = document.createElementNS(svgNS, "text");
    t.setAttribute("x", mx);
    t.setAttribute("y", my + 4.5);
    t.setAttribute("text-anchor", "middle");
    t.setAttribute("font-size", "11");
    t.setAttribute("font-family", "sans-serif");
    t.setAttribute("fill", inPath ? "#1d4ed8" : "#475569");
    t.setAttribute("font-weight", inPath ? "700" : "400");
    t.textContent = e.jarak + "m";
    svg.appendChild(t);
  });

  // ── Gambar nodes ──
  const R = 22;
  rooms.forEach(r => {
    const inPath = pathIds.includes(r.id) || pathIds.includes(parseInt(r.id));
    const isStart = pathIds.length > 0 && (pathIds[0] == r.id);
    const isEnd   = pathIds.length > 0 && (pathIds[pathIds.length - 1] == r.id);

    // Lingkaran node
    const c = document.createElementNS(svgNS, "circle");
    c.setAttribute("cx", r.pos_x);
    c.setAttribute("cy", r.pos_y);
    c.setAttribute("r", R);
    c.setAttribute("fill", isStart ? "#16a34a" : isEnd ? "#dc2626" : inPath ? "#2563eb" : "#fff");
    c.setAttribute("stroke", isStart ? "#15803d" : isEnd ? "#b91c1c" : "#2563eb");
    c.setAttribute("stroke-width", inPath ? 3 : 2);
    svg.appendChild(c);

    // Inisial di dalam lingkaran
    const initial = document.createElementNS(svgNS, "text");
    initial.setAttribute("x", r.pos_x);
    initial.setAttribute("y", r.pos_y + 5);
    initial.setAttribute("text-anchor", "middle");
    initial.setAttribute("font-size", "12");
    initial.setAttribute("font-weight", "700");
    initial.setAttribute("font-family", "sans-serif");
    initial.setAttribute("fill", inPath ? "#fff" : "#2563eb");
    initial.textContent = r.id;
    svg.appendChild(initial);

    // Label nama di atas lingkaran (background putih agar tidak bentrok dengan edge)
    const label = r.nama;
    const lblW = Math.max(label.length * 7, 60);
    const lblH = 18;

    const lbg = document.createElementNS(svgNS, "rect");
    lbg.setAttribute("x", r.pos_x - lblW / 2);
    lbg.setAttribute("y", r.pos_y - R - lblH - 4);
    lbg.setAttribute("width", lblW);
    lbg.setAttribute("height", lblH);
    lbg.setAttribute("rx", 4);
    lbg.setAttribute("fill", inPath ? "#eff6ff" : "#fff");
    lbg.setAttribute("stroke", inPath ? "#93c5fd" : "#e2e8f0");
    svg.appendChild(lbg);

    const tl = document.createElementNS(svgNS, "text");
    tl.setAttribute("x", r.pos_x);
    tl.setAttribute("y", r.pos_y - R - 4 - 2);
    tl.setAttribute("text-anchor", "middle");
    tl.setAttribute("font-size", "11");
    tl.setAttribute("font-weight", "600");
    tl.setAttribute("font-family", "sans-serif");
    tl.setAttribute("fill", inPath ? "#1d4ed8" : "#1e293b");
    tl.textContent = label;
    svg.appendChild(tl);
  });

  // Legenda (hanya tampil jika ada path)
  if (pathIds.length > 0) {
    const legX = 12, legY = H - 50;
    const items = [
      { color: "#16a34a", label: "Titik Awal" },
      { color: "#dc2626", label: "Titik Tujuan" },
      { color: "#2563eb", label: "Rute Terpendek" },
    ];
    items.forEach((item, i) => {
      const cx = legX + i * 120 + 8;
      const cy = legY + 8;
      const dot = document.createElementNS(svgNS, "circle");
      dot.setAttribute("cx", cx);
      dot.setAttribute("cy", cy);
      dot.setAttribute("r", 7);
      dot.setAttribute("fill", item.color);
      svg.appendChild(dot);
      const lt = document.createElementNS(svgNS, "text");
      lt.setAttribute("x", cx + 12);
      lt.setAttribute("y", cy + 4);
      lt.setAttribute("font-size", "11");
      lt.setAttribute("font-family", "sans-serif");
      lt.setAttribute("fill", "#475569");
      lt.textContent = item.label;
      svg.appendChild(lt);
    });
  }

  const el = document.getElementById(containerId);
  el.innerHTML = "";
  el.appendChild(svg);
}
