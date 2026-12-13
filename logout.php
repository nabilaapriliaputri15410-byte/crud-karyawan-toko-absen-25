<?php
include 'config/koneksi.php';

// Hapus semua data session
$_SESSION = [];
session_destroy();

// Mulai session baru sebentar untuk kirim pesan notifikasi
session_start();
set_pesan("Anda telah berhasil logout.", "success");
kembali("login.php");