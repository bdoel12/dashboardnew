<?php
// 1. INI YANG PALING PENTING: Nyalakan mesin KTP Digital (Session)
if( !session_id() ) {
    session_start();
}

// 2. Panggil seluruh inti aplikasi
require_once 'app/init.php';

// 3. Jalankan aplikasi
$app = new App;