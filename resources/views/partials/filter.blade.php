<div id="filterPanel" class="hidden absolute inset-x-0 top-full bg-[#65112B] border-b-4 border-[#B77B86] shadow-xl px-6 lg:px-10 py-4 max-h-[70vh] overflow-y-auto">
    <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-6 gap-3 text-xs font-semibold text-[#FAF6F1]">
        <label>Kategori
            <select id="fKategori" class="f-input">
                <option value="Semua">Semua</option>
                <option>Fashion</option>
                <option>Elektronik</option>
                <option>Furnitur</option>
                <option>Buku &amp; ATK</option>
                <option>Skincare &amp; Make-up</option>
            </select>
        </label>
        <label>Lokasi
            <select id="fKota" class="f-input"><option value="">Semua kota</option></select>
        </label>
        <label>Harga minimum
            <input id="fMin" type="number" min="0" step="50000" placeholder="Rp 0" class="f-input">
        </label>
        <label>Harga maksimum
            <input id="fMax" type="number" min="0" step="50000" placeholder="Tanpa batas" class="f-input">
        </label>
        <label>Kondisi
            <select id="fKondisi" class="f-input">
                <option value="0">Semua</option>
                <option value="95">95% ke atas</option>
                <option value="85">85% ke atas</option>
                <option value="70">70% ke atas</option>
            </select>
        </label>
        <label>Metode bayar
            <select id="fBayar" class="f-input">
                <option value="">Semua</option>
                <option value="cod">COD</option>
                <option value="non_tunai">Non tunai</option>
            </select>
        </label>
    </div>
    <div class="flex items-center justify-between gap-3 mt-3 text-xs">
        <p id="fInfo" class="text-[#F4EDE5]" aria-live="polite"></p>
        <div class="flex gap-2 shrink-0">
            <button type="button" id="fReset" class="border border-[#F4EDE5]/60 text-[#F4EDE5] hover:bg-[#330D17] rounded-lg px-3 py-1.5 font-semibold">Reset</button>
            <button type="button" id="fClose" class="bg-[#F4EDE5] text-[#330D17] hover:bg-white rounded-lg px-3 py-1.5 font-semibold">Lihat hasil</button>
        </div>
    </div>
</div>

<style>
    .f-input { display:block; width:100%; margin-top:4px; padding:8px 10px; font-weight:500;
               background:#FBE9EC; color:#330D17; border:2px solid #B77B86; border-radius:10px; }
    .f-input:focus { outline:3px solid #F4C6CF; }
</style>

<script>
(() => {
    // 98 kota di Indonesia, plus Jakarta dan Klaten
    const KOTA = 'Ambon;Balikpapan;Banda Aceh;Bandar Lampung;Bandung;Banjar;Banjarbaru;Banjarmasin;Batam;Batu;Baubau;Bekasi;Bengkulu;Bima;Binjai;Bitung;Blitar;Bogor;Bontang;Bukittinggi;Cilegon;Cimahi;Cirebon;Denpasar;Depok;Dumai;Gorontalo;Gunungsitoli;Jakarta Barat;Jakarta Pusat;Jakarta Selatan;Jakarta Timur;Jakarta Utara;Jambi;Jayapura;Kediri;Kendari;Kotamobagu;Kupang;Langsa;Lhokseumawe;Lubuklinggau;Madiun;Magelang;Makassar;Malang;Manado;Mataram;Medan;Metro;Mojokerto;Padang;Padang Panjang;Padangsidimpuan;Pagar Alam;Palangka Raya;Palembang;Palopo;Palu;Pangkalpinang;Parepare;Pariaman;Pasuruan;Payakumbuh;Pekalongan;Pekanbaru;Pematangsiantar;Pontianak;Prabumulih;Probolinggo;Sabang;Salatiga;Samarinda;Sawahlunto;Semarang;Serang;Sibolga;Singkawang;Solok;Sorong;Subulussalam;Sukabumi;Sungai Penuh;Surabaya;Surakarta;Tangerang;Tangerang Selatan;Tanjungbalai;Tanjungpinang;Tarakan;Tasikmalaya;Tebing Tinggi;Tegal;Ternate;Tidore Kepulauan;Tomohon;Tual;Yogyakarta;Jakarta;Klaten'.split(';').map(n => n.toUpperCase());
    const $ = id => document.getElementById(id);
    const panel = $('filterPanel');
    const kota = p => (p.city || '').trim().toUpperCase().replace(/^KOTA /, '').replace(/^SOLO$/, 'SURAKARTA');
    const sekota = (p, k) => kota(p) === k || (k === 'JAKARTA' && kota(p).startsWith('JAKARTA '));

    document.querySelector('header').appendChild(panel);

    window.applyFilters = function () {
        const q = $('searchInput').value.toLowerCase();
        const min = Number($('fMin').value) || 0;
        const max = Number($('fMax').value) || Infinity;
        const kondisi = Number($('fKondisi').value);
        const bayar = $('fBayar').value;
        const pilihKota = $('fKota').value;

        const hasil = allProducts.filter(p => {
            if (selectedCategory !== 'Semua' && (p.category || '').toLowerCase() !== selectedCategory.toLowerCase()) return false;
            if (q && !`${p.title} ${p.city}`.toLowerCase().includes(q)) return false;
            if (Number(p.price) < min || Number(p.price) > max) return false;
            const skor = Number((String(p.condition_grade).match(/(\d+)\s*%/) || [])[1] || 0);
            if (skor < kondisi) return false;
            // payment_method: 'cod', 'non_tunai', atau 'cod,non_tunai'. Kalau kosong, dianggap keduanya
            if (bayar && !String(p.payment_method || 'cod,non_tunai').split(',').includes(bayar)) return false;
            return !pilihKota || sekota(p, pilihKota);
        });

        const urut = $('sortSelect').value;
        hasil.sort((a, b) =>
            urut === 'price_asc' ? a.price - b.price :
            urut === 'price_desc' ? b.price - a.price :
            (new Date(b.created_at || 0) - new Date(a.created_at || 0)) || b.id - a.id);

        renderProducts(hasil.slice(0, 12), hasil.length);
        $('fKategori').value = selectedCategory;
        $('fInfo').textContent = `${hasil.length} barang cocok`;
    };

    const tombol = $('searchInput').nextElementSibling;
    tombol.onclick = () => {
        panel.classList.toggle('hidden');
        applyFilters();
    };

    $('fKota').append(...KOTA.sort().map(k => new Option(k.replace(/\b\w+/g, w => w[0] + w.slice(1).toLowerCase()), k)));
    $('fKategori').onchange = e => filterCategory(e.target.value);
    ['fKota', 'fMin', 'fMax', 'fKondisi', 'fBayar'].forEach(id => $(id).oninput = () => applyFilters());
    $('fReset').onclick = () => {
        ['fKota', 'fMin', 'fMax', 'fBayar'].forEach(id => $(id).value = '');
        $('fKondisi').value = '0';
        $('searchInput').value = '';
        filterCategory('Semua');
    };
    $('fClose').onclick = () => panel.classList.add('hidden');
    document.addEventListener('keydown', e => { if (e.key === 'Escape') panel.classList.add('hidden'); });
})();
</script>