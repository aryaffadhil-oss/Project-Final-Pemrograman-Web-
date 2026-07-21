console.log("JS PPDB PRESTASI TERHUBUNG");

document.addEventListener("DOMContentLoaded", function () {

    /* =========================================================
       1. AUTO FILL DATA (AGAR TIDAK HILANG SAAT KEMBALI)
       ========================================================= */
    
    // Auto Fill Data Siswa
    if(document.getElementById("nama")){
        document.getElementById("nama").value = localStorage.getItem("nama") || "";
        if(document.getElementById("nisn")) document.getElementById("nisn").value = localStorage.getItem("nisn") || "";
        if(document.getElementById("nik")) document.getElementById("nik").value = localStorage.getItem("nik") || "";
        if(document.getElementById("tempat")) document.getElementById("tempat").value = localStorage.getItem("tempat") || "";
        if(document.getElementById("tgl")) document.getElementById("tgl").value = localStorage.getItem("tgl") || "";
        if(document.getElementById("email")) document.getElementById("email").value = localStorage.getItem("email") || "";
    }

    // Auto Fill Data Orang Tua
    if(document.getElementById("ayah_nama")){
        document.getElementById("ayah_nama").value = localStorage.getItem("ayah_nama") || "";
        if(document.getElementById("ayah_kerja")) document.getElementById("ayah_kerja").value = localStorage.getItem("ayah_kerja") || "";
        if(document.getElementById("ayah_gaji")) document.getElementById("ayah_gaji").value = localStorage.getItem("ayah_gaji") || "";
        
        if(document.getElementById("ibu_nama")) document.getElementById("ibu_nama").value = localStorage.getItem("ibu_nama") || "";
        if(document.getElementById("ibu_kerja")) document.getElementById("ibu_kerja").value = localStorage.getItem("ibu_kerja") || "";
        if(document.getElementById("ibu_gaji")) document.getElementById("ibu_gaji").value = localStorage.getItem("ibu_gaji") || "";
        
        if(document.getElementById("wali_nama")) document.getElementById("wali_nama").value = localStorage.getItem("wali_nama") || "";
        if(document.getElementById("wali_kerja")) document.getElementById("wali_kerja").value = localStorage.getItem("wali_kerja") || "";
        
        if(document.getElementById("nohp")) document.getElementById("nohp").value = localStorage.getItem("nohp") || "";
    }

    // Auto Fill Sekolah Asal
    if(document.getElementById("sekolah")){
        document.getElementById("sekolah").value = localStorage.getItem("sekolah") || "";
        if(document.getElementById("tahun")) document.getElementById("tahun").value = localStorage.getItem("tahun") || "";
        if(document.getElementById("npsn")) document.getElementById("npsn").value = localStorage.getItem("npsn") || "";
    }

    /* =========================================================
       2. TAMPILKAN DATA DI RINGKASAN (Langkah 4)
       ========================================================= */
    if (document.getElementById("rNama")) {
        let formatTanggal = (tgl) => {
            if (!tgl) return "-";
            let date = new Date(tgl);
            return date.toLocaleDateString("id-ID", {
                day: "numeric",
                month: "long",
                year: "numeric"
            });
        };

        // Ambil data yang tersimpan dari memori browser
        document.getElementById("rNama").innerText = localStorage.getItem("nama") || "-";
        document.getElementById("rNisn").innerText = localStorage.getItem("nisn") || "-";
        document.getElementById("rTTL").innerText = 
            (localStorage.getItem("tempat") || "-") + ", " + formatTanggal(localStorage.getItem("tgl"));
        document.getElementById("rEmail").innerText = localStorage.getItem("email") || "-";
        document.getElementById("rSekolah").innerText = localStorage.getItem("sekolah") || "-";
        document.getElementById("rTahun").innerText = localStorage.getItem("tahun") || "-";

        // Fitur Real-Time: Jurusan di ringkasan langsung berubah saat dropdown dipilih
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
            if (j1) j1.addEventListener("change", updateRingkasanJurusan);
            if (j2) j2.addEventListener("change", updateRingkasanJurusan);
        }
    }

    /* =========================================================
       3. VALIDASI TANGGAL LAHIR (REAL-TIME)
       ========================================================= */
    let inputTgl = document.getElementById("tgl");
    if(inputTgl){
        inputTgl.addEventListener("change", function(){
            let nilaiTanggal = this.value;
            if(nilaiTanggal){
                let tahun = parseInt(nilaiTanggal.substring(0, 4));
                if (tahun < 2005 || tahun > 2012) {
                    alert("⚠️ PERINGATAN UMUR TIDAK SESUAI!\n\nCalon siswa untuk pendaftaran tahun ajaran 2026 harus lahir antara rentang tahun 2005 hingga 2012.\n\nSilakan masukkan tanggal lahir yang benar.");
                    this.value = ""; 
                    localStorage.removeItem("tgl");
                }
            }
        });
    }

    /* =========================================================
       4. PROSES SUBMIT & PENYIMPANAN DATA FORM KE MEMORI
       ========================================================= */
    const forms = document.querySelectorAll("form");

    forms.forEach(form => {
        form.addEventListener("submit", function (e) {
            
            // Validasi field yang wajib diisi (required)
            let requiredFields = form.querySelectorAll("[required]");
            for (let field of requiredFields) {
                if (field.value.trim() === "") {
                    alert("Mohon maaf, semua data wajib diisi terlebih dahulu!");
                    field.focus();
                    e.preventDefault(); 
                    return;
                }
            }

            // Double Protection Umur
            let cekTgl = form.querySelector("#tgl");
            if(cekTgl && cekTgl.value){
                let cekTahun = parseInt(cekTgl.value.substring(0, 4));
                if(cekTahun < 2005 || cekTahun > 2012){
                    alert("Pendaftaran gagal! Umur tidak sesuai kriteria (Harus lahir tahun 2005 - 2012).");
                    cekTgl.focus();
                    e.preventDefault();
                    return;
                }
            }

            // SIMPAN DATA SISWA
            if(document.getElementById("nama")){
                localStorage.setItem("nama", document.getElementById("nama").value);
                if(document.getElementById("nisn")) localStorage.setItem("nisn", document.getElementById("nisn").value);
                if(document.getElementById("nik")) localStorage.setItem("nik", document.getElementById("nik").value);
                if(document.getElementById("tempat")) localStorage.setItem("tempat", document.getElementById("tempat").value);
                if(document.getElementById("tgl")) localStorage.setItem("tgl", document.getElementById("tgl").value);
                if(document.getElementById("email")) localStorage.setItem("email", document.getElementById("email").value);
            }

            // SIMPAN DATA ORANG TUA
            if(document.getElementById("ayah_nama")){
                localStorage.setItem("ayah_nama", document.getElementById("ayah_nama").value);
                if(document.getElementById("ayah_kerja")) localStorage.setItem("ayah_kerja", document.getElementById("ayah_kerja").value);
                if(document.getElementById("ayah_gaji")) localStorage.setItem("ayah_gaji", document.getElementById("ayah_gaji").value);
                
                if(document.getElementById("ibu_nama")) localStorage.setItem("ibu_nama", document.getElementById("ibu_nama").value);
                if(document.getElementById("ibu_kerja")) localStorage.setItem("ibu_kerja", document.getElementById("ibu_kerja").value);
                if(document.getElementById("ibu_gaji")) localStorage.setItem("ibu_gaji", document.getElementById("ibu_gaji").value);
                
                if(document.getElementById("wali_nama")) localStorage.setItem("wali_nama", document.getElementById("wali_nama").value);
                if(document.getElementById("wali_kerja")) localStorage.setItem("wali_kerja", document.getElementById("wali_kerja").value);
                
                if(document.getElementById("nohp")) localStorage.setItem("nohp", document.getElementById("nohp").value);
            }

            // SIMPAN DATA SEKOLAH ASAL
            if(document.getElementById("sekolah")){
                localStorage.setItem("sekolah", document.getElementById("sekolah").value);
                if(document.getElementById("tahun")) localStorage.setItem("tahun", document.getElementById("tahun").value);
                if(document.getElementById("npsn")) localStorage.setItem("npsn", document.getElementById("npsn").value);
            }

            // SIMPAN DATA JURUSAN PRESTASI
            if(document.getElementById("jurusan1")){
                let j1 = document.getElementById("jurusan1").value;
                let j2 = document.getElementById("jurusan2") ? document.getElementById("jurusan2").value : "";
                localStorage.setItem("jurusan", j1 + (j2 ? " / " + j2 : ""));
            }

            // Izinkan form submit secara normal tanpa confirm box yang mengganggu
        });
    });

});