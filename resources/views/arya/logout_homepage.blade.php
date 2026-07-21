<?php
session_start();
session_unset();
session_destroy();

// Alihkan kembali ke halaman utama setelah logout
header("Location: /homepage");
exit;
?>