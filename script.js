function validasiLogin() {
    const user =
    document.getElementById("username").value.trim();
    const pass =
    document.getElementById("password").value.trim();

    if(user === "" || pass === "") {
        alert("Username dan Password tidak boleh kosong!");
        return false;
    }
    return true;
}

function validasiWajib(idInput, pesanError){
    const nilai = document.getElementById(idInput).value.trim();
        if(nilai === ""){
            alert(pesanError);
            return false;
    }
    return true;
}

function validasiMenu(){
    const kategori = document.getElementById("id_katgori").value;
    const nama = document.getElementById("nama_menu").value.trim();
    const harga = Number (document.getElementById("harga").value);

    if(kategori === "" || nama === ""){
        alert("Kategori dan Nama wajib diisi!");
        return false;
    }
    if(harga<=0){
        alert("Harga menu tidak boleh nol atau negatif!");
        return false;
    }
    return true;
}

function validasiStok(){
    const menu = document.getElementById("id_menu").value;
    const stok = Number(document.getElementById("tambah_stok").value);

    if(menu === ""){
        alert("Silakan pilih menu terlebih dahulu!");
        return false;
    }
    if(stok <= 0){
        alert("Jumlah tambah stok tidak boleh nol!");
        return false;
    }
    return true;
}

function tambahBaris(){
    const tbody = document.getElementById("body-pesanan");
    const barisPertama = document.querySelector(".baris-item");
    const barisBaru = barisPertama.cloneNode(true);
}