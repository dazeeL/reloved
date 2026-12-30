<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Profil Saya | re:loved</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{--wine:#330D17;--berry:#65112B;--rose:#B77B86;--cream:#F4EDE5;--paper:#FAF6F1;--muted:#7E6C6A;--line:#eadbd6}
body{font:14px/1.55 Inter,sans-serif;background:var(--cream);color:var(--wine)}
a{color:inherit;text-decoration:none}h1,h2{font-family:'Playfair Display',serif}
header{background:var(--paper);border-bottom:1px solid var(--line);padding:15px max(24px,calc((100% - 1100px)/2));display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:5}
header a{font-size:12px;font-weight:700;color:var(--berry)}header strong{font-size:18px;letter-spacing:-.04em}
main{max-width:1100px;margin:34px auto;padding:0 20px 60px;display:grid;grid-template-columns:290px 1fr;gap:28px;align-items:start}
.tag{background:var(--wine);color:var(--paper);border-radius:24px;padding:26px 22px;text-align:center;position:sticky;top:90px;box-shadow:0 16px 36px #330d171c}
.foto{width:106px;height:106px;border-radius:50%;margin:0 auto 15px;background:var(--cream) center/cover;color:var(--berry);display:grid;place-items:center;font:700 40px 'Playfair Display',serif;cursor:pointer;border:4px solid #b77b8680;overflow:hidden}
.tag small{color:#e9d3d6;display:block}.tag h1{font-size:23px;line-height:1.2;margin-bottom:4px;overflow-wrap:anywhere}
.stat{display:grid;grid-template-columns:repeat(3,1fr);gap:4px;border-top:1px solid #ffffff25;margin-top:22px;padding-top:18px}
.stat b{display:block;font-size:20px;color:#f5c8b8}.stat small{font-size:10px}
progress{width:100%;height:8px;accent-color:var(--rose);margin-top:22px}.tag #lengkapTeks{margin-top:5px;font-size:11px}
nav{display:flex;gap:7px;overflow-x:auto;padding:4px 2px 10px;scrollbar-width:thin}
nav button{border:1px solid #d9c5c1;background:#f8f0eb;color:var(--berry);padding:10px 15px;border-radius:999px;font:600 12px Inter,sans-serif;cursor:pointer;white-space:nowrap;transition:.2s}
nav button:hover{border-color:var(--berry)}nav button[aria-selected=true]{background:var(--berry);border-color:var(--berry);color:var(--paper);box-shadow:0 5px 12px #65112b25}
.panel{background:var(--paper);border:1px solid #eadbd6;border-radius:22px;padding:clamp(20px,4vw,34px);box-shadow:0 12px 30px #330d170b;min-height:420px}
.panel h2{font-size:25px;margin-bottom:6px}.intro{font-size:12px;color:var(--muted);margin-bottom:23px;max-width:560px}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:17px}.grid label{display:block;font-weight:650;font-size:12px;color:var(--wine)}.full{grid-column:1/-1}
input,select,textarea{width:100%;margin-top:7px;padding:12px 13px;border:1px solid #e2cfca;border-radius:12px;background:#fffdfa;font:inherit;font-size:13px;color:var(--wine);transition:.18s}
input:focus,select:focus,textarea:focus{outline:0;border-color:var(--berry);box-shadow:0 0 0 3px #65112b12}input::placeholder,textarea::placeholder{color:#aa9793}
.btn{background:var(--berry);color:var(--paper);border:0;border-radius:12px;padding:12px 20px;font:700 13px Inter,sans-serif;cursor:pointer;margin-top:22px;text-decoration:none;display:inline-block;transition:.2s}
.btn:hover{background:var(--wine);transform:translateY(-1px)}.msg{margin-top:12px;font-size:12px;color:var(--berry);min-height:18px}
.hint{grid-column:1/-1;background:#f3e7e1;border:1px solid #e8d4cb;border-radius:13px;padding:13px 15px;color:#705b59;font-size:11px}
.kosong{border:1px dashed #d9c0c4;border-radius:16px;padding:34px 22px;text-align:center;color:var(--muted);background:#fffdfa}
[hidden]{display:none!important}
@media(max-width:760px){header{padding:13px 18px}main{grid-template-columns:1fr;margin:18px auto;gap:18px;padding:0 14px 40px}.tag{position:relative;top:auto;padding:20px}.foto{width:78px;height:78px;font-size:30px}.stat{max-width:330px;margin:17px auto 0}.panel{min-height:0}.grid{grid-template-columns:1fr}.full,.hint{grid-column:auto}nav{margin:0 -2px}}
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
                <p class="intro full">Atur rekening pencairan hasil penjualan dan metode yang dapat digunakan pembeli.</p>
                <label>Bank atau e-wallet<select name="bank_name" id="paymentProvider"><option value="">Pilih penyedia</option><optgroup label="Bank"><option>BCA</option><option>BNI</option><option>BRI</option><option>Mandiri</option><option>BSI</option><option>BTN</option><option>CIMB Niaga</option><option>Danamon</option><option>Permata</option><option>Bank Jago</option></optgroup><optgroup label="E-wallet"><option>DANA</option><option>GoPay</option><option>OVO</option><option>ShopeePay</option><option>LinkAja</option></optgroup></select></label>
                <label id="accountLabel">Nomor rekening (16 digit)<input name="bank_account" id="bankAccount" inputmode="numeric" autocomplete="off" minlength="16" maxlength="16" pattern="[0-9]{16}" placeholder="Masukkan tepat 16 digit" required></label>
                <p class="hint" id="accountHint">Untuk bank, masukkan tepat 16 angka tanpa spasi atau tanda baca.</p>
                <label class="full">Nama pemilik rekening<input name="bank_holder"></label>
                <label class="full">Metode yang diterima toko<select name="payment_method"><option value="cod,non_tunai">COD dan non tunai</option><option value="cod">COD saja</option><option value="non_tunai">Non tunai saja</option></select></label>
                <p class="hint">Pembeli dapat memilih DANA, GoPay, OVO, ShopeePay, LinkAja, kartu Visa, Mastercard, JCB, American Express, atau virtual account bank saat checkout non-tunai.</p>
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

const accountInput = $('bankAccount');
const providerInput = $('paymentProvider');
function setAccountRule() {
    const isWallet = ['DANA', 'GoPay', 'OVO', 'ShopeePay', 'LinkAja'].includes(providerInput.value);
    $('accountLabel').firstChild.textContent = isWallet ? 'Nomor HP e-wallet (10–13 digit)' : 'Nomor rekening (16 digit)';
    $('accountHint').textContent = isWallet
        ? 'Gunakan nomor HP yang terdaftar pada e-wallet, 10 sampai 13 angka.'
        : 'Untuk bank, masukkan tepat 16 angka tanpa spasi atau tanda baca.';
    accountInput.minLength = isWallet ? 10 : 16;
    accountInput.maxLength = isWallet ? 13 : 16;
    accountInput.pattern = isWallet ? '[0-9]{10,13}' : '[0-9]{16}';
    accountInput.placeholder = isWallet ? 'Contoh: 081234567890' : 'Masukkan tepat 16 digit';
    accountInput.setCustomValidity('');
}
providerInput.addEventListener('change', setAccountRule);
accountInput.addEventListener('input', () => {
    accountInput.value = accountInput.value.replace(/\D/g, '').slice(0, accountInput.maxLength);
});
setAccountRule();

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
    if (!form.reportValidity()) return;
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
        if (!res.ok) {
            const validationMessage = data.errors ? Object.values(data.errors).flat().join(' ') : '';
            throw new Error(validationMessage || data.message || `Gagal menyimpan (kode ${res.status}).`);
        }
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

fetch('/api/me', { headers: { Accept: 'application/json', Authorization: 'Bearer ' + localStorage.getItem('reloved_token') } })
    .then(res => res.ok ? res.json() : null)
    .then(remoteUser => {
        if (!remoteUser) return;
        user = remoteUser;
        localStorage.setItem('reloved_user', JSON.stringify(user));
        fields.forEach(field => { field.value = user[field.name] ?? ''; });
        tampil();
        setAccountRule();
    })
    .catch(() => {});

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
