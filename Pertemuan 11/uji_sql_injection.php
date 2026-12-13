<?php

require_once 'Database.php';
require_once 'BukuRepository.php';

$pdo = (new Database())->getConnection();
$repo = new BukuRepository($pdo);

// Simulasi input berbahaya dari user
$inputJahat = "' OR '1'='1";

echo "<h3>1. Versi Rentan (Concatenation String Langsung)</h3>";
$sqlRentan = "SELECT * FROM buku WHERE judul = '$inputJahat'";
$hasilRentan = $pdo->query($sqlRentan)->fetchAll();
echo "Query dieksekusi: <code>$sqlRentan</code><br>";
echo "Hasil: " . count($hasilRentan) . " data bocor keluar!<br><br>";

echo "<h3>2. Versi Aman (PDO Prepared Statement)</h3>";
$hasilAman = $repo->cariByJudulAman($inputJahat);
echo "Hasil: " . count($hasilAman) . " data ditemukan (Serangan diblokir oleh parameter binding).";
