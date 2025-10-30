<?php
// SQL Server bağlantı bilgileri
$serverName = "localhost,1433"; // SQL Server adresi (Azure için sunucu adı "your_server_name.database.windows.net" şeklinde olacak)
$username = "SA"; // Kullanıcı adı
$password = "your_password"; // Şifre
$dbname = "GTS"; // Veritabanı adı

// Bağlantıyı oluşturma
$conn = sqlsrv_connect($serverName, array(
    "Database" => $dbname,
    "UID" => $username,  // 'Username' yerine 'UID' kullanılmalıdır.
    "PWD" => $password   // 'Password' yerine 'PWD' kullanılmalıdır.
));

// Bağlantıyı kontrol etme
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true)); // Bağlantı hatasını göster
} else {
    echo "Connection successful!";
}
?>
