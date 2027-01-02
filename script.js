function validasiLogin() {
    const user = document.getElementById("username").value.trim();
    const pass = document.getElementById("password").value.trim();

    if (user === "" || pass === "") {
        alert("Username dan Password tidak boleh kosong!");
        return false;
    }
    return true;
}

function validasiWajib(idInput, pesanError) {
    const nilai = document.getElementById(idInput).value.trim();
    if (nilai === "") {
        alert(pesanError);
        return false;
    }
    return true;
}

function validasiMenu() {
    const kategori = document.getElementById("id_kategori").value;
    const nama     = document.getElementById("nama_menu").value.trim();
    const harga    = Number(document.getElementById("harga").value);

    if (kategori === "" || nama === "") {
        alert("Kategori dan Nama Menu wajib diisi!");
        return false;
    }
    if (harga <= 0) {
        alert("Harga menu tidak boleh nol atau negatif!");
        return false;
    }
    return true;
}

function validasiStok() {
    const menu = document.getElementById("id_menu").value;
    const stok = Number(document.getElementById("tambah_stok").value);

    if (menu === "") {
        alert("Silakan pilih menu terlebih dahulu!");
        return false;
    }
    if (stok <= 0) {
        alert("Jumlah tambah stok tidak boleh nol!");
        return false;
    }
    return true;
}
function tambahBaris() {
    const tbody = document.getElementById("body-pesanan");
    const barisPertama = document.querySelector(".baris-item");
    
    // Gandakan baris pertama
    const barisBaru = barisPertama.cloneNode(true);
    
    // Reset nilai input pada baris baru
    barisBaru.querySelector(".pilih-menu").value = "";
    barisBaru.querySelector(".harga-satuan").value = "0";
    barisBaru.querySelector(".jumlah-beli").value = "1";
    barisBaru.querySelector(".subtotal-item").value = "0";
    
    tbody.appendChild(barisBaru);
}

function hapusBaris(tombol) {
    const semuaBaris = document.querySelectorAll(".baris-item");
    // Sisakan minimal 1 baris pesanan
    if (semuaBaris.length > 1) {
        tombol.parentElement.parentElement.remove();
        hitungOtomatis();
    } else {
        alert("Minimal harus ada 1 baris pesanan!");
    }
}

function hitungOtomatis() {
    const semuaBaris = document.querySelectorAll(".baris-item");
    let totalKeseluruhan = 0;

    semuaBaris.forEach(function (baris) {
        const selectMenu   = baris.querySelector(".pilih-menu");
        const opsiTerpilih = selectMenu.options[selectMenu.selectedIndex];
        const harga        = Number(opsiTerpilih.getAttribute("data-harga")) || 0;
        const jumlah       = Number(baris.querySelector(".jumlah-beli").value) || 0;

        const subtotal = harga * jumlah;

        // Tampilkan harga satuan & subtotal ke kolom input
        baris.querySelector(".harga-satuan").value = harga;
        baris.querySelector(".subtotal-item").value = subtotal;

        totalKeseluruhan += subtotal;
    });

    // Tampilkan Total Belanja
    document.getElementById("total_bayar_input").value = totalKeseluruhan;
    document.getElementById("tampil-total").textContent = "Rp " + totalKeseluruhan.toLocaleString("id-ID");

    // Hitung Kembalian
    const uangBayar = Number(document.getElementById("jumlah_uang").value) || 0;
    const kembalian = uangBayar - totalKeseluruhan;

    if (kembalian >= 0) {
        document.getElementById("tampil-kembalian").textContent = "Rp " + kembalian.toLocaleString("id-ID");
    } else {
        document.getElementById("tampil-kembalian").textContent = "Uang Kurang!";
    }
}

function validasiTransaksi() {
    const total = Number(document.getElementById("total_bayar_input").value);
    const uang  = Number(document.getElementById("jumlah_uang").value);

    if (total <= 0) {
        alert("Pilih minimal satu menu dengan jumlah yang valid (tidak boleh 0)!");
        return false;
    }
    if (uang < total) {
        alert("Nominal uang pembayaran kurang dari total belanja!");
        return false;
    }
    return true;
}