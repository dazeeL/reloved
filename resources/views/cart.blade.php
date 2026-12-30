<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Keranjang | re:loved</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
/* ===== 1. WARNA (ganti di sini saja) ===== */
:root{
    --latar:#22080F;      /* latar halaman paling belakang */
    --bingkai:#330D17;    /* bingkai besar */
    --kartu:#4A1624;      /* kotak alamat, barang, ringkasan */
    --isian:#330D17;      /* kolom input & tombol hapus */
    --garis-isian:#7a3a4a;/* garis tepi input */
    --teks:#F4EDE5;       /* tulisan */
    --aksen:#B77B86;      /* tombol & garis putus-putus */
    --teks-tombol:#22080F;
    --hover:#F4EDE5;      /* warna tombol saat disorot */
    --foto:#C9A5A8;       /* latar gambar produk */
}

/* ===== 2. HALAMAN & JUDUL ===== */
*{box-sizing:border-box;margin:0;padding:0}
body{font:13px/1.5 Inter,sans-serif;background:var(--latar);color:var(--teks);padding:20px}
h1,h2{font-family:'Playfair Display',serif}
h2{font-size:17px;margin-bottom:12px}
.ruang{max-width:1100px;margin:auto;background:var(--bingkai);border-radius:30px;padding:18px}
header{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;margin-bottom:16px}
header h1{font-size:24px}

/* ===== 3. KOTAK & SUSUNAN ===== */
.kartu{background:var(--kartu);border-radius:22px;padding:18px;margin-bottom:14px}
.isi{display:grid;grid-template-columns:1.2fr 1fr;gap:14px;align-items:start}
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px}
.dua{grid-column:span 2}

/* ===== 4. FORM ALAMAT, KURIR, BAYAR ===== */
label{font-weight:500}
input,select{width:100%;margin-top:4px;padding:9px 14px;border:2px solid var(--garis-isian);border-radius:99px;background:var(--isian);font:inherit;color:var(--teks);color-scheme:dark}
input:focus,select:focus{outline:0;border-color:var(--aksen)}

/* ===== 5. TOMBOL ===== */
/* .pil = Lanjut belanja, Tas, Ubah alamat | .utama = Simpan alamat, Checkout */
.pil,.utama{border:0;border-radius:99px;background:var(--aksen);color:var(--teks-tombol);font:700 12px Inter,sans-serif;cursor:pointer;transition:.2s}
.pil{display:inline-block;padding:9px 18px;text-decoration:none;justify-self:start}
.utama{display:block;width:100%;margin-top:14px;padding:12px;font-size:13px}
#ubah{background:var(--aksen)!important}
a.pil:hover,button.pil:hover,.utama:not(:disabled):hover{background:var(--hover)!important;transform:translateY(-2px);box-shadow:0 8px 16px -6px #000}
a.pil:active,button.pil:active,.utama:not(:disabled):active{transform:none;box-shadow:none}
.utama:disabled{opacity:.45;cursor:not-allowed}

/* ===== 6. GAMBAR PRODUK & RAK GANTUNGAN ===== */
.panggung{position:relative;height:340px;border-radius:18px;background:var(--foto);color:var(--bingkai);text-align:center}
.panggung img{position:absolute;top:12px;left:12px;width:calc(100% - 24px);height:calc(100% - 24px);object-fit:contain}
.panggung p{padding-top:150px}
.rak{display:flex;gap:12px;overflow-x:auto;padding:14px 4px 4px;border-top:3px solid var(--aksen);margin-top:18px}
.gantung{position:relative;flex:0 0 74px;height:74px;border:3px solid transparent;border-radius:16px;background:var(--foto) center/contain no-repeat;cursor:pointer}
.gantung::before{content:"";position:absolute;top:-19px;left:50%;width:10px;height:14px;margin-left:-5px;border:2px solid var(--aksen);border-bottom:0;border-radius:9px 9px 0 0}
.gantung.aktif{border-color:var(--teks)}

/* ===== 7. DAFTAR BARANG (Isi tas) ===== */
.item{display:flex;gap:10px;align-items:center;padding:9px 0;border-bottom:1px dashed var(--aksen)}
.item input{width:18px;height:18px;margin:0;accent-color:var(--aksen)}
.item span{flex:1}
.hapus{border:0;background:var(--isian);color:var(--teks);border-radius:50%;width:28px;height:28px;cursor:pointer}

/* ===== 8. TOTAL HARGA ===== */
.baris{display:flex;justify-content:space-between;padding:4px 0}
.total{font-size:18px;font-weight:700;border-top:2px dashed var(--aksen);margin-top:8px;padding-top:10px}

/* ===== 9. LAINNYA & TAMPILAN HP ===== */
[hidden]{display:none!important}
@media(max-width:800px){body{padding:8px}.isi{grid-template-columns:1fr}.grid{grid-template-columns:1fr 1fr}}

</style>
</head>
<body>
<div class="ruang">
<header>
    <a class="pil" href="/">&lsaquo; Lanjut belanja</a>
    <h1>re:loved</h1>
    <span class="pil" style="justify-self:end" id="badge">Tas (0)</span>
</header>

<form class="kartu" id="alamat">
    <h2>Alamat pengiriman</h2>
    <div class="grid" id="isian">
        <label class="dua">Nama penerima<input name="recipient_name" required></label>
        <label class="dua">Nomor HP<input name="recipient_phone" type="tel" required pattern="[0-9+]{9,15}"></label>
        <label class="dua">Kota atau kabupaten<input name="city" required></label>
        <label class="dua">Kode pos<input name="postal_code" required pattern="[0-9]{5}"></label>
        <label style="grid-column:1/-1">Alamat lengkap<input name="address" required></label>
    </div>
    <p id="ringkas" hidden></p>
    <button class="utama" id="simpan">Simpan alamat</button>
    <button type="button" class="pil" id="ubah" style="background:#F4EDE5;margin-top:10px" hidden>Ubah alamat</button>
</form>

<div class="isi">
    <div class="kartu">
        <h2>Lihat barangmu</h2>
        <div class="panggung" id="panggung"></div>
        <div class="rak" id="rak"></div>
    </div>
    <div>
        <div class="kartu">
            <h2>Isi tas</h2>
            <div id="daftar"></div>
        </div>
        <div class="kartu">
            <div class="grid">
                <label class="dua">Kurir<select id="kurir">
                    <option value="reguler" data-ongkir="18000">Reguler (Rp 18.000)</option>
                    <option value="kilat" data-ongkir="32000">Kilat (Rp 32.000)</option>
                    <option value="ambil" data-ongkir="0">Ambil di tempat</option>
                </select></label>
                <label class="dua">Bayar<select id="bayar">
                    <option value="non_tunai">Non tunai</option>
                    <option value="cod">COD</option>
                </select></label>
                <label class="dua" id="pilihKanalWrap">Metode non tunai<select id="kanal">
                    <optgroup label="E-wallet">
                        <option value="dana">DANA</option><option value="gopay">GoPay</option><option value="ovo">OVO</option><option value="shopeepay">ShopeePay</option><option value="linkaja">LinkAja</option>
                    </optgroup>
                    <optgroup label="Kartu">
                        <option value="visa">Visa</option><option value="mastercard">Mastercard</option><option value="jcb">JCB</option><option value="amex">American Express</option>
                    </optgroup>
                    <optgroup label="Virtual account">
                        <option value="va_bca">BCA Virtual Account</option><option value="va_bni">BNI Virtual Account</option><option value="va_bri">BRI Virtual Account</option><option value="va_mandiri">Mandiri Virtual Account</option>
                    </optgroup>
                </select></label>
            </div>
            <div class="baris" style="margin-top:12px"><span>Subtotal</span><span id="sub"></span></div>
            <div class="baris"><span>Ongkir</span><span id="ongkir"></span></div>
            <div class="baris total"><span>Total</span><span id="total"></span></div>
            <button type="button" class="utama" id="btn">Checkout</button>
            <p id="msg" role="status"></p>
        </div>
    </div>
</div>
</div>

<script>
const baca = (k, d) => { try { return JSON.parse(localStorage.getItem(k)) || d; } catch { return d; } };
const tulis = (k, v) => localStorage.setItem(k, JSON.stringify(v));
const $ = id => document.getElementById(id);
const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
const form = $('alamat');
const user = baca('reloved_user', null);
const kunci = 'reloved_alamat_' + (user?.id ?? 'tamu');
let cart = baca('reloved_cart', []);
let alamat = baca(kunci, null);
let aktif = cart[0]?.id;
const batal = new Set();

const awal = alamat || user || {};
[...form.elements].forEach(f => { if (f.name && awal[f.name]) f.value = awal[f.name]; });

function mode(tersimpan) {
    $('isian').hidden = $('simpan').hidden = tersimpan;
    $('ringkas').hidden = $('ubah').hidden = !tersimpan;
    if (tersimpan) $('ringkas').textContent = `✓ ${alamat.recipient_name} (${alamat.recipient_phone}), ${alamat.address}, ${alamat.city} ${alamat.postal_code}`;
}
form.onsubmit = e => {
    e.preventDefault();
    alamat = Object.fromEntries(new FormData(form));
    tulis(kunci, alamat);
    mode(true);
    hitung();
};
$('ubah').onclick = () => { alamat = null; mode(false); hitung(); };

const habis = i => (i.status || 'available') !== 'available';
const dipilih = () => cart.filter(i => !batal.has(i.id) && !habis(i));
const el = (tag, props) => Object.assign(document.createElement(tag), props);

function render() {
    const fokus = cart.find(i => i.id === aktif) || cart[0];
    $('badge').textContent = `Tas (${cart.length})`;
    $('panggung').replaceChildren(fokus ? el('img', { src: fokus.image_path || '', alt: fokus.title }) : el('p', { textContent: 'Tasmu masih kosong.' }));
    $('rak').replaceChildren(...cart.map(item => {
        const b = el('button', { type: 'button', className: 'gantung' + (item === fokus ? ' aktif' : ''), title: item.title });
        b.style.backgroundImage = `url("${item.image_path || ''}")`;
        b.onclick = () => { aktif = item.id; render(); };
        return b;
    }));
    $('daftar').replaceChildren(...cart.map(item => {
        const row = el('div', { className: 'item' });
        const cek = el('input', { type: 'checkbox', checked: !batal.has(item.id) && !habis(item), disabled: habis(item), ariaLabel: 'Pilih ' + item.title });
        const hapus = el('button', { type: 'button', className: 'hapus', textContent: '✕', ariaLabel: 'Hapus ' + item.title });
        cek.onchange = () => { cek.checked ? batal.delete(item.id) : batal.add(item.id); hitung(); };
        hapus.onclick = () => { cart = cart.filter(i => i.id !== item.id); tulis('reloved_cart', cart); render(); };
        row.append(cek, el('span', { textContent: item.title }), el('strong', { textContent: habis(item) ? 'Habis' : rp(item.price) }), hapus);
        return row;
    }));
    hitung();
}

function hitung() {
    const items = dipilih();
    const subtotal = items.reduce((s, i) => s + Number(i.price), 0);
    const ongkir = items.length ? Number($('kurir').selectedOptions[0].dataset.ongkir) : 0;
    const opsi = [...$('bayar').options];
    opsi.forEach(o => o.disabled = !items.every(i => (i.payment_method || 'cod,non_tunai').split(',').includes(o.value)));
    if ($('bayar').selectedOptions[0]?.disabled) $('bayar').value = opsi.find(o => !o.disabled)?.value || '';
    $('pilihKanalWrap').hidden = $('bayar').value !== 'non_tunai';
    $('sub').textContent = rp(subtotal);
    $('ongkir').textContent = rp(ongkir);
    $('total').textContent = rp(subtotal + ongkir);
    $('btn').disabled = !alamat || !items.length || !$('bayar').value;
    $('msg').textContent = alamat ? '' : 'Simpan alamat dulu untuk lanjut checkout.';
}
$('kurir').onchange = hitung;
$('bayar').onchange = hitung;

$('btn').onclick = async () => {
    if (!user) { $('msg').textContent = 'Masuk dulu di halaman utama untuk checkout.'; return; }
    const ids = dipilih().map(i => i.id);
    $('btn').disabled = true;
    $('msg').textContent = 'Membuat pesanan...';
    try {
        const res = await fetch('/api/checkout', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', Authorization: 'Bearer ' + localStorage.getItem('reloved_token') },
            body: JSON.stringify({ ...alamat, shipping: $('kurir').value, payment_method: $('bayar').value, payment_channel: $('bayar').value === 'non_tunai' ? $('kanal').value : null, product_ids: ids })
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) throw new Error(data.message || `Pesanan gagal (kode ${res.status}).`);
        cart = cart.filter(i => !ids.includes(i.id));
        tulis('reloved_cart', cart);
        const wishlist = baca('reloved_wishlist', []).map(Number).filter(id => !ids.map(Number).includes(id));
        tulis('reloved_wishlist', wishlist);
        render();
        location.href = '/profile#pesanan';
    } catch (err) {
        hitung();
        $('msg').textContent = err.message;
    }
};

mode(!!alamat);
render();

// Cek stok terbaru dari server
fetch('/api/products', { headers: { Accept: 'application/json' } })
    .then(r => r.json())
    .then(json => {
        const list = Array.isArray(json) ? json : (json.data || []);
        cart = cart.map(i => ({ ...i, ...list.find(p => p.id === i.id) }));
        tulis('reloved_cart', cart);
        render();
    })
    .catch(() => {});
</script>
</body>
</html>
