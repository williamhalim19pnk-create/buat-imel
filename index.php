<?php
// ================= PENGATURAN (ubah di sini saja) =================
$nomorWA   = '6281234567890';               // format 62..., tanpa + dan tanpa 0 di depan
$fileLagu  = 'anugerah-terindah.mp3';       // taruh file MP3 di folder yang sama
$pesanWA   = 'Hai! Udah aku baca websitenya sampai habis, lucu banget 😆 Ayo kapan kita jadiin ngopi barengnya?';

$hero = [
  'judul' => 'Hai, Imel ✨',
  'sub'   => 'Ada ruang kecil yang sengaja aku bikin khusus buat kamu. Putar dulu lagunya ya, vibe-nya pas banget buat nemenin kamu baca ini.',
  'tombol'=> 'Mulai Baca 🎵',
];
$intro = [
  'judul' => 'Cuma Mau Bilang...',
  'isi'   => 'Nggak ada alasan khusus atau momen besar kenapa halaman ini ada, Mel. Aku cuma lagi kepikiran kamu aja pas lagi senggang, dan rasanya sayang kalau cuma disimpan sendiri. Terima kasih ya, udah bikin hari-hari belakangan ini terasa jauh lebih seru dan hangat dari biasanya.',
];
$alasan = [
  ['Obrolan yang Selalu Nyambung', 'Nggak nyangka aja, ngobrol sama kamu ternyata senyaman ini. Cerita dari kamu selalu jadi bagian paling menarik di hari aku.'],
  ['Vibe yang Nular', 'Kamu punya energi positif yang gampang banget bikin orang di sekitar kamu ikut senang—termasuk aku.'],
  ['Sederhana Tapi Berarti', 'Seperti lagu yang lagi kamu dengar sekarang, kenal kamu itu rasanya kayak nemu hal baik yang nggak terduga di tengah hari yang biasa aja.'],
];
$kotak = [
  ['Fakta Singkat', 'Senyum kamu itu bahaya, Mel. Bisa bikin orang lupa sama capeknya seharian.'],
  ['Pengingat Hari Ini', 'Jangan lupa istirahat dan makan enak. Dunia butuh Imel dalam versi yang paling bahagia.'],
  ['Voucher Bebas', 'Berlaku untuk 1x traktir kopi atau jajan favorit kamu kapan pun kamu lagi pengen cerita.'],
];
$penutup = 'Aku nggak buru-buru ke mana-mana, dan kamu nggak perlu mikirin hal yang berat-berat. Aku cuma senang aja bisa kenal kamu sejauh ini. Kalau akhir pekan ini lagi kosong, mau cari kopi atau jajan bareng nggak, Mel?';

$linkWA = 'https://wa.me/' . $nomorWA . '?text=' . rawurlencode($pesanWA);
function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Untuk Imel</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;1,9..144,400&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{--ink:#3a2530;--muted:#7a5d69;--card:rgba(255,250,247,.82);--line:#ecd3cf;--rose:#c9566f;--rose-dark:#a53f58;--peach:#f6cdb8;--plum:#5b2a45;
  --g1:#fbe3dc;--g2:#f7d3de;--g3:#fdeede;}
@media (prefers-color-scheme: dark){
  :root{--ink:#f8e9e4;--muted:#c9a9b3;--card:rgba(51,32,43,.82);--line:#4d3341;--rose:#e87a92;--rose-dark:#f196a9;--peach:#6b4046;--plum:#f3c6d1;
  --g1:#2a1620;--g2:#3a1d2e;--g3:#241520;}
}
*{box-sizing:border-box;margin:0}
html{scroll-behavior:smooth}
body{color:var(--ink);font-family:'Nunito',system-ui,sans-serif;line-height:1.7;font-size:17px;
  background:linear-gradient(120deg,var(--g1),var(--g2),var(--g3),var(--g1));background-size:300% 300%;
  animation:geser 18s ease-in-out infinite;min-height:100vh}
@keyframes geser{0%,100%{background-position:0% 50%}50%{background-position:100% 50%}}
#bg{position:fixed;inset:0;width:100%;height:100%;z-index:0;pointer-events:none}
main,.hero,.modal{position:relative;z-index:1}
h1,h2,h3{font-family:'Fraunces',Georgia,serif;font-weight:600;line-height:1.2}
section{padding:88px 24px;max-width:760px;margin:0 auto;position:relative;z-index:1}
h2{font-size:clamp(1.7rem,5vw,2.3rem);margin-bottom:20px;color:var(--plum)}
p{max-width:60ch}
.hero{min-height:100vh;display:flex;flex-direction:column;justify-content:center;align-items:flex-start}
.hero h1{font-size:clamp(3.4rem,15vw,7rem);color:var(--plum);font-style:italic;font-weight:400;letter-spacing:-.02em}
.hero p{margin:18px 0 32px;color:var(--muted);font-size:1.1rem}
.btn{font:inherit;font-weight:700;border:0;cursor:pointer;padding:14px 28px;border-radius:999px;background:var(--rose);color:#fff;font-size:1rem;transition:transform .15s,background .15s;text-decoration:none;display:inline-block}
.btn:hover{background:var(--rose-dark);transform:translateY(-2px)}
.btn:focus-visible,.flip:focus-visible{outline:3px solid var(--rose);outline-offset:3px}
.btn.ghost{background:transparent;color:var(--muted);border:2px solid var(--line)}
.btn.ghost:hover{background:transparent;color:var(--ink)}
#content{display:none}
#content.show{display:block}
.reasons{display:grid;gap:16px;margin-top:28px}
.reason{background:var(--card);backdrop-filter:blur(6px);border:1px solid var(--line);border-radius:18px;padding:24px 26px;border-left:6px solid var(--rose)}
.reason:nth-child(2){border-left-color:var(--peach);margin-left:clamp(0px,4vw,36px)}
.reason:nth-child(3){border-left-color:var(--plum)}
.reason h3{font-size:1.2rem;margin-bottom:6px}
.reason p{color:var(--muted)}
.hint{color:var(--muted);font-size:.95rem;margin-bottom:24px}
.boxes{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px}
.flip{perspective:900px;background:none;border:0;padding:0;height:200px;cursor:pointer;font:inherit;color:inherit;text-align:left}
.inner{position:relative;width:100%;height:100%;transition:transform .6s;transform-style:preserve-3d}
.flip.open .inner{transform:rotateY(180deg)}
.face{position:absolute;inset:0;backface-visibility:hidden;-webkit-backface-visibility:hidden;border-radius:18px;padding:20px;display:flex;align-items:center;justify-content:center}
.front{background:var(--rose);color:#fff;font-size:2.6rem}
.back{background:var(--card);border:1px solid var(--line);transform:rotateY(180deg);font-size:.95rem;line-height:1.55;overflow:auto}
.back b{display:block;font-family:'Fraunces',serif;color:var(--rose);margin-bottom:4px}
.cta{display:flex;flex-wrap:wrap;gap:14px;margin-top:28px;align-items:center;min-height:120px}
#no{transition:transform .2s}
.modal{position:fixed;inset:0;background:rgba(36,20,29,.6);display:none;align-items:center;justify-content:center;padding:24px;z-index:10}
.modal.show{display:flex}
.box{background:var(--card);backdrop-filter:blur(10px);border-radius:24px;padding:34px 28px;max-width:420px;text-align:center;animation:pop .35s}
.box h3{font-size:1.6rem;color:var(--plum);margin-bottom:10px}
.box p{margin:0 auto 22px;color:var(--muted)}
@keyframes pop{from{transform:scale(.85);opacity:0}}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style>
</head>
<body>

<canvas id="bg" aria-hidden="true"></canvas>
<audio id="lagu" src="<?= e($fileLagu) ?>" loop preload="auto"></audio>

<section class="hero">
  <h1><?= e($hero['judul']) ?></h1>
  <p><?= e($hero['sub']) ?></p>
  <button class="btn" id="mulai"><?= e($hero['tombol']) ?></button>
</section>

<main id="content">
  <section>
    <h2><?= e($intro['judul']) ?></h2>
    <p><?= e($intro['isi']) ?></p>
  </section>

  <section>
    <h2>Hal-Hal Kecil Tentang Imel</h2>
    <div class="reasons">
      <?php foreach ($alasan as $a): ?>
        <div class="reason"><h3><?= e($a[0]) ?></h3><p><?= e($a[1]) ?></p></div>
      <?php endforeach; ?>
    </div>
  </section>

  <section>
    <h2>Pilih Satu Kotak Buat Imel 🎁</h2>
    <p class="hint">(Klik kartunya buat buka pesan rahasia)</p>
    <div class="boxes">
      <?php foreach ($kotak as $i => $k): ?>
        <button class="flip" aria-label="Buka kotak <?= $i + 1 ?>">
          <div class="inner">
            <div class="face front">🎁</div>
            <div class="face back"><div><b><?= e($k[0]) ?></b><?= e($k[1]) ?></div></div>
          </div>
        </button>
      <?php endforeach; ?>
    </div>
  </section>

  <section>
    <h2>Jadi, Intinya...</h2>
    <p><?= e($penutup) ?></p>
    <div class="cta">
      <button class="btn" id="yes">Boleh, ayo! ☕</button>
      <button class="btn ghost" id="no">Nggak dulu deh 🙈</button>
    </div>
  </section>
</main>

<div class="modal" id="modal" role="dialog" aria-modal="true" aria-labelledby="mt">
  <div class="box">
    <h3 id="mt">Yeay, ditunggu ya, Mel! 🎉</h3>
    <p>Makasih udah luangin waktu buat baca sampai habis. Tinggal kabarin aja kapan kamu senggang, nanti aku yang atur tempatnya.</p>
    <a class="btn" href="<?= e($linkWA) ?>" target="_blank" rel="noopener">Kirim Jawaban ke WhatsApp 💬</a>
  </div>
</div>

<script>
// ===== Animasi latar belakang: hati, bintang, gelembung melayang =====
const cv = document.getElementById('bg'), ctx = cv.getContext('2d');
const simbol = ['💗','✨','🤍','☕','💖'];
let W, H, parts = [], boost = 0;
function ukuran(){ W = cv.width = innerWidth; H = cv.height = innerHeight; }
addEventListener('resize', ukuran); ukuran();
function baru(awal){
  return {
    x: Math.random()*W,
    y: awal ? Math.random()*H : H + 40,
    s: 14 + Math.random()*22,
    v: .25 + Math.random()*.7,
    gx: Math.random()*Math.PI*2,
    t: Math.random() < .35 ? null : simbol[(Math.random()*simbol.length)|0],
    a: .18 + Math.random()*.35
  };
}
const jumlah = innerWidth < 600 ? 22 : 40;
for (let i=0;i<jumlah;i++) parts.push(baru(true));
const kurang = matchMedia('(prefers-reduced-motion: reduce)').matches;
function gambar(){
  ctx.clearRect(0,0,W,H);
  for (const p of parts){
    p.y -= p.v * (1 + boost); p.gx += .01;
    const x = p.x + Math.sin(p.gx)*18;
    ctx.globalAlpha = p.a;
    if (p.t){ ctx.font = p.s+'px serif'; ctx.fillText(p.t, x, p.y); }
    else { // gelembung
      ctx.beginPath(); ctx.arc(x, p.y, p.s/2, 0, 7);
      ctx.strokeStyle = 'rgba(201,86,111,.6)'; ctx.lineWidth = 1.5; ctx.stroke();
    }
    if (p.y < -50) Object.assign(p, baru(false));
  }
  boost *= .97;
  if (!kurang) requestAnimationFrame(gambar);
}
gambar();

// ===== Interaksi =====
const lagu = document.getElementById('lagu');
document.getElementById('mulai').onclick = () => {
  lagu.play().catch(()=>{});
  const c = document.getElementById('content'); c.classList.add('show');
  c.scrollIntoView({behavior:'smooth'});
};
document.querySelectorAll('.flip').forEach(c => c.onclick = () => c.classList.toggle('open'));

const no = document.getElementById('no');
const kabur = () => {
  const x = (Math.random()-.5) * Math.min(280, innerWidth-160), y = (Math.random()-.5)*100;
  no.style.transform = `translate(${x}px,${y}px)`;
};
no.addEventListener('mouseenter', kabur);
no.addEventListener('touchstart', e => { e.preventDefault(); kabur(); }, {passive:false});
no.addEventListener('click', kabur);

document.getElementById('yes').onclick = () => {
  document.getElementById('modal').classList.add('show');
  boost = 6; // latar belakang melesat naik saat dia bilang "ayo"
};
</script>
</body>
</html>
