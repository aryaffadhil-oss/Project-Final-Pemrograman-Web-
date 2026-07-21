document.addEventListener("DOMContentLoaded", function () {
    const email = document.getElementById("email");
    const newPassword = document.getElementById("newPassword");
    const confirmPassword = document.getElementById("confirmPassword");
    const btn = document.getElementById("resetBtn");
    const forgotModal = document.getElementById("forgotModal");
    const closeModal = document.getElementById("closeModal");
    const modalTitle = document.getElementById("modalTitle");
    const modalText = document.getElementById("modalText");
    
    // Ambil elemen icon bulat di dalam modal
    const modalIcon = forgotModal.querySelector(".modal-icon");

    // UPDATE: Menambahkan parameter status
    // UPDATE: Menambahkan parameter status ('success' atau 'error')
function showModal(status, title, message) {
    modalTitle.textContent = title;
    modalText.textContent = message;

    if (status === "success") {
        modalIcon.textContent = "✓"; // Ubah teks jadi centang
        modalIcon.style.backgroundColor = "#2563eb"; // Latar belakang biru
    } else {
        modalIcon.textContent = "✕"; // Ubah teks jadi silang
        modalIcon.style.backgroundColor = "#ef4444"; // Latar belakang merah
    }

    forgotModal.classList.add("active");
    forgotModal.setAttribute("aria-hidden", "false");
}

    function hideModal() {
        forgotModal.classList.remove("active");
        forgotModal.setAttribute("aria-hidden", "true");
    }

    btn.addEventListener("click", function (e) {
        e.preventDefault();

        const emailValue = email.value.trim();
        const newPasswordValue = newPassword.value.trim();
        const confirmPasswordValue = confirmPassword.value.trim();

        if (!emailValue || !newPasswordValue || !confirmPasswordValue) {
            showModal("error", "Data belum lengkap", "Isi semua kolom email dan password untuk mereset password Anda.");
            return;
        }

        if (newPasswordValue.length < 8) {
            showModal("error", "Password terlalu singkat", "Password harus minimal 8 karakter.");
            return;
        }

        if (newPasswordValue !== confirmPasswordValue) {
            showModal("error", "Password tidak cocok", "Pastikan password baru dan ulangi password sama.");
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const formData = new FormData();
        formData.append('_token', csrfToken);
        formData.append('reset', '1');
        formData.append('email', emailValue);
        formData.append('newPassword', newPasswordValue);
        formData.append('confirmPassword', confirmPasswordValue);

        fetch('proses-lupa-password', {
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
                email.value = "";
                newPassword.value = "";
                confirmPassword.value = "";
                setTimeout(function () {
                    hideModal();
                }, 3000);
            }
        })
        .catch(error => {
            showModal("error", "Error", "Terjadi kesalahan jaringan.");
        });
    });

    closeModal.addEventListener("click", function () {
        hideModal();
    });

    forgotModal.addEventListener("click", function (e) {
        if (e.target === forgotModal) {
            hideModal();
        }
    });
});