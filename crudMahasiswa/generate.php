<?php
// Ganti teks di bawah ini dengan password yang Anda inginkan
$passwordBaru = 'rahasiaku123'; 

// Proses enkripsi/hash
$passwordHash = password_hash($passwordBaru, PASSWORD_DEFAULT);

echo "Password Asli: " . $passwordBaru . "<br>";
echo "Hasil Hash untuk Database: <b>" . $passwordHash . "</b>";
?>