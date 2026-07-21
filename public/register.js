document.addEventListener("DOMContentLoaded", function () {

    const nameField = document.getElementById("name");
    const email = document.getElementById("email");
    const password = document.getElementById("password");
    const confirmPassword = document.getElementById("confirmPassword");
    const btn = document.getElementById("registerBtn");
    const registerModal = document.getElementById("registerModal");
    const closeModal = document.getElementById("closeModal");
    const modalTitle = document.getElementById("modalTitle");
    const modalText = document.getElementById("modalText");
    
    // Pastikan registerModal ada sebelum mencari .modal-icon
    const modalIcon = registerModal ? registerModal.querySelector(".modal-icon") : null;

    function showModal(status, title, message) {
        if (!modalTitle || !modalText || !registerModal || !modalIcon) return;

        modalTitle.textContent = title;
        modalText.textContent = message;

        if (status === "success") {
            modalIcon.textContent = "✓"; 
            modalIcon.style.backgroundColor = "#2563eb"; 
        } else {
            modalIcon.textContent = "✕"; 
            modalIcon.style.backgroundColor = "#ef4444"; 
        }

        registerModal.classList.add("active");
        registerModal.setAttribute("aria-hidden", "false");
    }

    function hideModal() {
        if (registerModal) {
            registerModal.classList.remove("active");
            registerModal.setAttribute("aria-hidden", "true");
        }
    }

    // Amankan tombol dengan mengecek apakah elemennya ada di HTML
    if (btn) {
        btn.addEventListener("click", function (e) {
            e.preventDefault(); // Menahan agar tidak pindah halaman polosan JSON

            if (!nameField || !email || !password || !confirmPassword) {
                console.error("Salah satu elemen input tidak ditemukan di HTML!");
                return;
            }

            const nameValue = nameField.value.trim();
            const emailValue = email.value.trim();
            const passwordValue = password.value.trim();
            const confirmValue = confirmPassword.value.trim();

            if (!nameValue || !emailValue || !passwordValue || !confirmValue) {
                showModal("error", "Data Belum Lengkap", "Silakan lengkapi semua kolom untuk membuat akun.");
                return;
            }

            if (passwordValue.length < 8) {
                showModal("error", "Password Terlalu Singkat", "Password harus terdiri dari minimal 8 karakter.");
                return;
            }

            if (passwordValue !== confirmValue) {
                showModal("error", "Password Tidak Cocok", "Pastikan password dan konfirmasi password sama.");
                return;
            }

            const formData = new FormData();
            formData.append('register', '1');
            formData.append('nama', nameValue);
            formData.append('email', emailValue);
            formData.append('password', passwordValue);
            formData.append('confirmPassword', confirmValue);

            // KODE BARU: Ambil token CSRF bawaan Laravel dari form HTML
            const csrfToken = document.querySelector('input[name="_token"]').value;

            // KODE BARU: Ubah tujuan ke route Laravel dan masukkan token ke headers
            // ... (setelah const csrfToken = ...)

            fetch('/proses-register', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken // <--- HARUS DITAMBAHKAN DISINI
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                showModal(data.status, data.title, data.message);
                if(data.status === 'success'){
                    nameField.value = "";
                    email.value = "";
                    password.value = "";
                    confirmPassword.value = "";
                    setTimeout(function () {
                        hideModal();
                    }, 3000);
                }
            })
            .catch(error => {
                console.error(error);
                showModal("error", "Error", "Terjadi kesalahan jaringan atau format JSON.");
            });
        });
    } else {
        console.error("Tombol dengan id='registerBtn' tidak ditemukan!");
    }

    if (closeModal) {
        closeModal.addEventListener("click", hideModal);
    }

    if (registerModal) {
        registerModal.addEventListener("click", function (e) {
            if (e.target === registerModal) {
                hideModal();
            }
        });
    }
});