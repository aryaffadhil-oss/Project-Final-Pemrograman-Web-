document.addEventListener("DOMContentLoaded", function () {

    const email = document.getElementById("email");
    const password = document.getElementById("password");
    const role = document.getElementById("role"); // Tambahan tangkap ID role
    const btn = document.getElementById("loginBtn");
    const lupa = document.getElementById("lupa");
    const loginModal = document.getElementById("loginModal");
    const closeModal = document.getElementById("closeModal");
    const modalTitle = document.getElementById("modalTitle");
    const modalText = document.getElementById("modalText");
    const modalLink = document.getElementById("modalLink"); // Tangkap link "Lanjutkan"
    
    const modalIcon = loginModal ? loginModal.querySelector(".modal-icon") : null;

    function showModal(status, title, message) {
        if (!modalTitle || !modalText || !loginModal || !modalIcon) {
            console.error("Elemen modal tidak ditemukan di HTML!");
            return;
        }

        modalTitle.textContent = title;
        modalText.textContent = message;

        if (status === "success") {
            modalIcon.textContent = "✓"; 
            modalIcon.style.backgroundColor = "#2563eb"; 
        } else {
            modalIcon.textContent = "✕"; 
            modalIcon.style.backgroundColor = "#ef4444"; 
        }

        loginModal.classList.add("active");
        loginModal.setAttribute("aria-hidden", "false");
    }

    function hideModal() {
        if (loginModal) {
            loginModal.classList.remove("active");
            loginModal.setAttribute("aria-hidden", "true");
        }
    }

   if (lupa) {
        lupa.addEventListener("click", function (e) {
            e.preventDefault();
            window.location.href = "/lupa_password"; // Mengarah ke rute Laravel
        });
    }
    let isLoginSuccess = false; 
    let finalRedirectUrl = ""; // Simpan URL tujuan

    if (btn) {
        btn.addEventListener("click", function (e) {
            e.preventDefault();

            const emailValue = email.value.trim();
            const passwordValue = password.value.trim();
            const roleValue = role.value; // Ambil nilai admin/user

            if (!emailValue || !passwordValue) {
                showModal("error", "Data Belum Lengkap", "Silakan isi email dan password Anda terlebih dahulu.");
                return;
            }

            const formData = new FormData();
            formData.append('login', '1');
            formData.append('email', emailValue);
            formData.append('password', passwordValue);
            formData.append('role', roleValue); // Kirim role ke PHP

            // PERBAIKAN 1: Ambil token CSRF bawaan Laravel dari form HTML
            const csrfToken = document.querySelector('input[name="_token"]').value;

            // PERBAIKAN 2: Ubah URL menjadi rute Laravel dan masukkan token ke headers
            fetch('/login_ppdb', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken 
                }
            })
            .then(response => response.json())
            .then(data => {
                showModal(data.status, data.title, data.message);
                
                if(data.status === 'success'){
                    isLoginSuccess = true; 
                    finalRedirectUrl = data.redirect; // Ambil URL dari PHP
                    
                    // Set href tombol Lanjutkan secara dinamis
                    if(modalLink) modalLink.href = finalRedirectUrl;

                    setTimeout(function () {
                        hideModal();
                        window.location.href = finalRedirectUrl;
                    }, 3000);
                }
            })
            .catch(error => {
                console.error(error);
                showModal("error", "Error", "Terjadi kesalahan jaringan.");
            });
        });
    }

    if (closeModal) {
        closeModal.addEventListener("click", function (e) {
            if (isLoginSuccess) {
                // Biarkan default href yang bekerja, atau paksa via JS:
                // window.location.href = finalRedirectUrl;
            } else {
                e.preventDefault();
                hideModal();
            }
        });
    }

});