<?php
session_start();
session_unset();
session_destroy();

// Mengarahkan pengguna kembali ke halaman login setelah keluar
header("Location: /login_ppdb");
exit;
?>