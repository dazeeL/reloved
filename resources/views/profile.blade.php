<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Profil Saya | re:loved</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font:14px/1.5 Inter,sans-serif;background:#F4EDE5;color:#330D17}
a{color:inherit} h1,h2{font-family:'Playfair Display',serif}
header{background:#330D17;color:#F4EDE5;padding:14px 24px;display:flex;justify-content:space-between}
main{max-width:1040px;margin:32px auto;padding:0 16px;display:grid;grid-template-columns:270px 1fr;gap:32px;align-items:start}
.tag{background:#65112B;color:#FAF6F1;border-radius:14px;padding:56px 22px 24px;text-align:center;position:relative;clip-path:polygon(18% 0,82% 0,100% 12%,100% 100%,0 100%,0 12%)}
.tag::before{content:"";position:absolute;top:18px;left:50%;width:16px;height:16px;margin-left:-8px;border-radius:50%;background:#F4EDE5}
.foto{width:104px;height:104px;border-radius:50%;margin:0 auto 12px;background:#F4EDE5 center/cover;color:#65112B;display:grid;place-items:center;font:700 40px 'Playfair Display',serif;cursor:pointer;border:3px solid #B77B86}
.tag small{color:#e9d3d6;display:block}
.stat{display:flex;justify-content:space-between;border-top:1px dashed #B77B86;margin-top:18px;padding-top:14px}
.stat b{display:block;font-size:20px}
progress{width:100%;height:8px;accent-color:#B77B86;margin-top:16px}
nav{display:flex;gap:4px;overflow-x:auto}
nav button{border:0;background:#e4d3cd;color:#65112B;padding:11px 18px;border-radius:12px 12px 0 0;font:500 13px Inter,sans-serif;cursor:pointer;white-space:nowrap}
nav button[aria-selected=true]{background:#FAF6F1;font-weight:700}
.panel{background:#FAF6F1;border-radius:0 14px 14px 14px;padding:28px}
.panel h2{font-size:22px;margin-bottom:18px}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
label{display:block;font-weight:500;font-size:13px}
.full{grid-column:1/-1}
input,select,textarea{width:100%;margin-top:6px;padding:10px 0;border:0;border-bottom:2px solid #d9c0c4;background:transparent;font:inherit;color:inherit}
input:focus,select:focus,textarea:focus{outline:0;border-color:#65112B}
.btn{background:#65112B;color:#FAF6F1;border:0;border-radius:8px;padding:11px 22px;font:700 13px Inter,sans-serif;cursor:pointer;margin-top:22px;text-decoration:none;display:inline-block}
.msg{margin-top:10px;font-size:13px}
.kosong{border:2px dashed #d9c0c4;border-radius:12px;padding:32px;text-align:center}
[hidden]{display:none!important}
@media(max-width:760px){main{grid-template-columns:1fr}.grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<header><a href="/">&larr; Kembali belanja</a><strong>re:loved</strong></header>
<main>
<aside class="tag">
    <label class="foto" id="foto" title="Ganti foto"><span id="inisial">?</span><input type="file" id="fileFoto" accept="image/*" hidden></label>
    <h1 id="nama">Pengguna</h1>
    <small id="email"></small>
    <div class="stat">
        <div><b id="sBeli">0</b><small>Dibeli</small></div>
        <div><b id="sJual">0</b><small>Terjual</small></div>
        <div><b id="sRating">-</b><small>Rating</small></div>
    </div>
    <progress id="lengkap" max="100" value="0"></progress>
    <small id="lengkapTeks"></small>
</aside>

<div>
    <nav role="tablist">
        <button data-tab="bio" aria-selected="true">Biodata</button>
        <button data-tab="alamat">Alamat</button>
        <button data-tab="bayar">Rekening</button>
        <button data-tab="pesanan">Pesanan</button>
        <button data-tab="aman">Keamanan</button>
    </nav>
    <div class="panel">
        <form id="bio" data-url="/api/profile">
            <h2>Biodata diri</h2>
            <div class="grid">
                <label>Nama lengkap<input name="name" required></label>
                <label>Username<input name="username"></label>
                <label>Email<input name="email" type="email" required></label>
                <label>Nomor HP<input name="phone" type="tel" pattern="[0-9+]{9,15}"></label>
                <label>Tanggal lahir<input name="birth_date" type="date"></label>
                <label>Jenis kelamin<select name="gender"><option value="">Pilih</option><option value="P">Perempuan</option><option value="L">Laki-laki</option></select></label>
                <label class="full">Nama toko<input name="shop_name"></label>
                <label class="full">Bio toko<textarea name="bio" rows="2" maxlength="160" placeholder="Ceritakan barang yang biasa kamu jual"></textarea></label>
            </div>
            <button class="btn">Simpan biodata</button><p class="msg" role="status"></p>
        </form>

        <form id="alamat" data-url="/api/profile" hidden>
            <h2>Alamat pengiriman</h2>
            <div class="grid">
                <label>Nama penerima<input name="recipient_name"></label>
                <label>Nomor HP penerima<input name="recipient_phone" type="tel"></label>
                <label>Provinsi<input name="province"></label>
                <label>Kota atau kabupaten<input name="city"></label>
                <label>Kecamatan<input name="district"></label>
                <label>Kode pos<input name="postal_code" inputmode="numeric" pattern="[0-9]{5}"></label>
                <label class="full">Alamat lengkap<textarea name="address" rows="3" placeholder="Jalan, nomor rumah, RT/RW, patokan"></textarea></label>
            </div>
            <button class="btn">Simpan alamat</button><p class="msg" role="status"></p>
        </form>

        <form id="bayar" data-url="/api/profile" hidden>
            <h2>Rekening pencairan</h2>
            <div class="grid">
                <label>Bank atau e-wallet<select name="bank_name"><option value="">Pilih</option><option>BCA</option><option>BNI</option><option>BRI</option><option>Mandiri</option><option>BSI</option><option>DANA</option><option>GoPay</option><option>OVO</option></select></label>
                <label>Nomor rekening<input name="bank_account" inputmode="numeric"></label>
                <label class="full">Nama pemilik rekening<input name="bank_holder"></label>
                <label class="full">Metode yang diterima toko<select name="payment_method"><option value="cod,non_tunai">COD dan non tunai</option><option value="cod">COD saja</option><option value="non_tunai">Non tunai saja</option></select></label>
            </div>
            <button class="btn">Simpan rekening</button><p class="msg" role="status"></p>
        </form>

        <section id="pesanan" hidden>
            <h2>Pesanan saya</h2>
            <div class="kosong"><p>Belum ada pesanan yang ditampilkan.</p><a class="btn" href="/#katalog-terbaru">Cari barang</a></div>
        </section>

        <form id="aman" data-url="/api/password" hidden>
            <h2>Ganti kata sandi</h2>
            <div class="grid">
                <label class="full">Kata sandi lama<input name="current_password" type="password" required autocomplete="current-password"></label>
                <label>Kata sandi baru<input name="password" type="password" required minlength="8" autocomplete="new-password"></label>
                <label>Ulangi kata sandi baru<input name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"></label>
            </div>
            <button class="btn">Ganti kata sandi</button><p class="msg" role="status"></p>
        </form>
    </div>
</div>
</main>

<script>
let user = JSON.parse(localStorage.getItem('reloved_user') || 'null');
if (!user) location.href = '/';
user = user || {};
const $ = id => document.getElementById(id);
const fields = [...document.querySelectorAll('form:not(#aman) [name]')];

function tampil() {
    $('nama').textContent = user.name || 'Pengguna';
    $('email').textContent = user.email || '';
    $('inisial').textContent = (user.name || '?')[0].toUpperCase();
    if (user.photo_url) { $('foto').style.backgroundImage = `url("${user.photo_url}")`; $('inisial').hidden = true; }
    const persen = Math.round(fields.filter(f => user[f.name]).length / fields.length * 100);
    $('lengkap').value = persen;
    $('lengkapTeks').textContent = `Profil ${persen}% lengkap`;
}
fields.forEach(f => { if (user[f.name]) f.value = user[f.name]; });
tampil();

document.querySelectorAll('nav button').forEach(b => b.onclick = () => {
    document.querySelectorAll('nav button').forEach(x => {
        x.setAttribute('aria-selected', x === b);
        $(x.dataset.tab).hidden = x !== b;
    });
});

$('fileFoto').onchange = e => {
    const file = e.target.files[0];
    if (!file) return;
    $('foto').style.backgroundImage = `url("${URL.createObjectURL(file)}")`;
    $('inisial').hidden = true;
};

document.querySelectorAll('form').forEach(form => form.onsubmit = async e => {
    e.preventDefault();
    const msg = form.querySelector('.msg');
    const body = new FormData(form);
    body.append('_method', 'PUT');
    const foto = $('fileFoto').files[0];
    if (form.id === 'bio' && foto) body.append('photo', foto);
    msg.textContent = 'Menyimpan...';
    try {
        const res = await fetch(form.dataset.url, {
            method: 'POST', body,
            headers: { Accept: 'application/json', Authorization: 'Bearer ' + localStorage.getItem('reloved_token') }
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) throw new Error(data.message || `Gagal menyimpan (kode ${res.status}).`);
        if (form.id === 'aman') form.reset();
        else {
            user = { ...user, ...Object.fromEntries(new FormData(form)), ...data.user };
            localStorage.setItem('reloved_user', JSON.stringify(user));
            tampil();
        }
        msg.textContent = 'Tersimpan.';
    } catch (err) {
        msg.textContent = err.message;
    }
});

fetch('/api/orders', { headers: { Accept: 'application/json', Authorization: 'Bearer ' + localStorage.getItem('reloved_token') } })
    .then(r => { if (!r.ok) throw new Error(r.status); return r.json(); })
    .then(({ data }) => {
        $('sBeli').textContent = data.length;
        if (!data.length) return;
        document.querySelector('#pesanan .kosong').replaceChildren(...data.map(o => {
            const p = document.createElement('p');
            p.style.cssText = 'text-align:left;padding:10px 0;border-bottom:1px dashed #B77B86';
            p.textContent = `${o.invoice_code} · ${o.product?.title ?? 'Produk'} · Rp ${Number(o.total_paid).toLocaleString('id-ID')} · ${o.status ?? 'pending'}`;
            return p;
        }));
    })
    .catch(e => document.querySelector('#pesanan .kosong p').textContent = `Gagal memuat pesanan (${e.message}). Coba login ulang.`);

if (location.hash === '#pesanan') document.querySelector('[data-tab="pesanan"]').click();
</script>
</body>
</html>