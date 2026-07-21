console.log("JS JALUR NILAI TERHUBUNG");

// Tunggu semua HTML siap
document.addEventListener("DOMContentLoaded", function(){

    /* =======================
       AUTO FILL DATA SISWA
    ======================= */
    if(document.getElementById("nama")){
        document.getElementById("nama").value = localStorage.getItem("nama") || "";
        document.getElementById("nisn").value = localStorage.getItem("nisn") || "";
        document.getElementById("nik").value = localStorage.getItem("nik") || "";
        document.getElementById("tempat").value = localStorage.getItem("tempat") || "";
        document.getElementById("tgl").value = localStorage.getItem("tgl") || "";
        document.getElementById("email").value = localStorage.getItem("email") || "";
    }

    /* =======================
       VALIDASI TANGGAL LAHIR (REAL-TIME)
    ======================= */
    let inputTgl = document.getElementById("tgl");
    if(inputTgl){
        inputTgl.addEventListener("change", function(){
            let nilaiTanggal = this.value;
            if(nilaiTanggal){
                // Ambil 4 angka pertama (Tahun)
                let tahun = parseInt(nilaiTanggal.substring(0, 4));
                
                // Jika tahun di luar 2005 - 2012
                if (tahun < 2005 || tahun > 2012) {
                    alert("⚠️ PERINGATAN UMUR TIDAK SESUAI!\n\nCalon siswa untuk pendaftaran tahun ajaran 2026 harus lahir antara rentang tahun 2005 hingga 2012.\n\nSilakan masukkan tanggal lahir yang benar.");
                    
                    this.value = ""; // Kosongkan kotak input
                    localStorage.removeItem("tgl"); // Hapus dari memori auto-fill agar tidak nge-bug
                }
            }
        });
    }

    /* =======================
       AUTO FILL ORANG TUA
    ======================= */
    if(document.getElementById("ayah_nama")){
        document.getElementById("ayah_nama").value = localStorage.getItem("ayah_nama") || "";
        document.getElementById("ayah_kerja").value = localStorage.getItem("ayah_kerja") || "";
        document.getElementById("ayah_gaji").value = localStorage.getItem("ayah_gaji") || "";

        document.getElementById("ibu_nama").value = localStorage.getItem("ibu_nama") || "";
        document.getElementById("ibu_kerja").value = localStorage.getItem("ibu_kerja") || "";
        document.getElementById("ibu_gaji").value = localStorage.getItem("ibu_gaji") || "";

        document.getElementById("wali_nama").value = localStorage.getItem("wali_nama") || "";
        document.getElementById("wali_kerja").value = localStorage.getItem("wali_kerja") || "";

        document.getElementById("nohp").value = localStorage.getItem("nohp") || "";
    }

    /* =======================
       AUTO FILL SEKOLAH
    ======================= */
    if(document.getElementById("sekolah")){
        document.getElementById("sekolah").value = localStorage.getItem("sekolah") || "";
        document.getElementById("tahun").value = localStorage.getItem("tahun") || "";
        document.getElementById("nilai").value = localStorage.getItem("nilai") || "";
    }

    /* =======================
       TAMPILKAN RINGKASAN
    ======================= */
    if(document.getElementById("rNama")){
        let formatTanggal = (tgl) => {
            if(!tgl) return "";
            let date = new Date(tgl);
            return date.toLocaleDateString("id-ID", {
                day: "numeric",
                month: "long",
                year: "numeric"
            });
        };

        document.getElementById("rNama").innerText = localStorage.getItem("nama") || "-";
        document.getElementById("rNisn").innerText = localStorage.getItem("nisn") || "-";
        document.getElementById("rTTL").innerText =
            (localStorage.getItem("tempat") || "-") + ", " +
            formatTanggal(localStorage.getItem("tgl"));
        document.getElementById("rEmail").innerText = localStorage.getItem("email") || "-";
        document.getElementById("rSekolah").innerText = localStorage.getItem("sekolah") || "-";
        document.getElementById("rTahun").innerText = localStorage.getItem("tahun") || "-";
        document.getElementById("rNilai").innerText = localStorage.getItem("nilai") || "-";
        
        // --- PERBAIKAN FITUR REAL-TIME JURUSAN DI SINI ---
        let j1 = document.getElementById("jurusan1");
        let j2 = document.getElementById("jurusan2");
        let rJurusan = document.getElementById("rJurusan");

        function updateRingkasanJurusan() {
            if (j1 && rJurusan) {
                let text = j1.value;
                if (j2 && j2.value) {
                    text += " / " + j2.value;
                }
                rJurusan.innerText = text || "-";
            }
        }

        if(rJurusan){
            rJurusan.innerText = localStorage.getItem("jurusan") || "-";
            
            // Pasang pendeteksi perubahan agar langsung mengupdate teks di tabel
            if (j1) j1.addEventListener("change", updateRingkasanJurusan);
            if (j2) j2.addEventListener("change", updateRingkasanJurusan);
        }
    }

    /* =======================
       HANDLE FORM SUBMIT
    ======================= */
    document.querySelectorAll("form").forEach(form => {

        form.addEventListener("submit", function(e){

            // VALIDASI FIELD KOSONG
            let requiredFields = form.querySelectorAll("[required]");

            for(let field of requiredFields){
                if(field.value === ""){
                    alert("Semua data wajib diisi!");
                    field.focus();
                    e.preventDefault();
                    return;
                }
            }

            // VALIDASI TANGGAL LAHIR SAAT TOMBOL SUBMIT DITEKAN
            let cekTgl = document.getElementById("tgl");
            if(cekTgl && cekTgl.value){
                let cekTahun = parseInt(cekTgl.value.substring(0, 4));
                if(cekTahun < 2005 || cekTahun > 2012){
                    alert("Pendaftaran gagal! Umur tidak sesuai kriteria (Harus lahir tahun 2005 - 2012).");
                    cekTgl.focus();
                    e.preventDefault();
                    return;
                }
            }

            // VALIDASI NPSN
            let npsn = document.getElementById("npsn");
            if(npsn){
                if(npsn.value.length !== 8 || isNaN(npsn.value)){
                    alert("NPSN harus 8 digit angka!");
                    e.preventDefault();
                    return;
                }
            }

            // VALIDASI NISN
            let nisn = document.getElementById("nisn");
            if(nisn){
                if(nisn.value.length !== 10 || isNaN(nisn.value)){
                    alert("NISN harus 10 digit angka!");
                    e.preventDefault();
                    return;
                }
            }

            // VALIDASI NIK
            let nik = document.getElementById("nik");
            if(nik){
                if(nik.value.length !== 16 || isNaN(nik.value)){
                    alert("NIK harus 16 digit angka!");
                    e.preventDefault();
                    return;
                }
            }
            
            // VALIDASI NO HP
            let nohp = document.getElementById("nohp");
            if(nohp){
                if(nohp.value.length < 10 || isNaN(nohp.value)){
                    alert("Nomor HP tidak valid!");
                    e.preventDefault();
                    return;
                }
            }

            // SIMPAN DATA SISWA
            if(document.getElementById("nama")){
                localStorage.setItem("nama", document.getElementById("nama").value);
                localStorage.setItem("nisn", document.getElementById("nisn").value);
                localStorage.setItem("nik", document.getElementById("nik").value);
                localStorage.setItem("tempat", document.getElementById("tempat").value);
                localStorage.setItem("tgl", document.getElementById("tgl").value);
                localStorage.setItem("email", document.getElementById("email").value);
            }

            // SIMPAN ORANG TUA
            if(document.getElementById("ayah_nama")){
                localStorage.setItem("ayah_nama", document.getElementById("ayah_nama").value);
                localStorage.setItem("ayah_kerja", document.getElementById("ayah_kerja").value);
                localStorage.setItem("ayah_gaji", document.getElementById("ayah_gaji").value);

                localStorage.setItem("ibu_nama", document.getElementById("ibu_nama").value);
                localStorage.setItem("ibu_kerja", document.getElementById("ibu_kerja").value);
                localStorage.setItem("ibu_gaji", document.getElementById("ibu_gaji").value);

                localStorage.setItem("wali_nama", document.getElementById("wali_nama").value);
                localStorage.setItem("wali_kerja", document.getElementById("wali_kerja").value);

                localStorage.setItem("nohp", document.getElementById("nohp").value);
            }

            // SIMPAN SEKOLAH
            if(document.getElementById("sekolah")){
                localStorage.setItem("sekolah", document.getElementById("sekolah").value);
                localStorage.setItem("tahun", document.getElementById("tahun").value);
                localStorage.setItem("nilai", document.getElementById("nilai").value);
            }

            // SIMPAN JURUSAN
            if(document.getElementById("jurusan1")){
                let j1 = document.getElementById("jurusan1").value;
                let j2 = document.getElementById("jurusan2").value;
                localStorage.setItem("jurusan", j1 + (j2 ? " / " + j2 : ""));
            }

        });
        
    });

    /* =======================
       FOOTER MENU ACTION
    ======================= */

    let btnBeranda = document.getElementById("menu-beranda");
    if(btnBeranda){
        btnBeranda.addEventListener("click", function(){
            window.location.href = "index.php";
        });
    }

    let btnInfo = document.getElementById("menu-informasi");
    if(btnInfo){
        btnInfo.addEventListener("click", function(){
            window.location.href = "informasi.php";
        });
    }

    let btnLogin = document.getElementById("menu-login");
    if(btnLogin){
        btnLogin.addEventListener("click", function(){
            window.location.href = "login.php";
        });
    }

    let btnDaftar = document.getElementById("menu-daftar");
    if(btnDaftar){
        btnDaftar.addEventListener("click", function(){
            window.location.href = "datasiswa.php";
        });
    }

});

// Function untuk navigate ke halaman lain
function goPage(url){
    window.location.href = url;
}