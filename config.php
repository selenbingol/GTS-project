<?php 
session_start();

// Hata raporlamasını aç
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Veritabanı bağlantısını kur
$serverName = "localhost,1433"; // SQL Server adresi (Azure için sunucu adı "your_server_name.database.windows.net" şeklinde olacak)
$username = "SA"; // Kullanıcı adı
$password = "your_password"; // Şifre
$dbname = "GTS";

// Bağlantıyı oluştur
$conn = sqlsrv_connect($serverName, array(
    "Database" => $dbname,
    "UID" => $username,  // 'Username' yerine 'UID' kullanılmalıdır
    "PWD" => $password   // 'Password' yerine 'PWD' kullanılmalıdır
));

// Bağlantıyı kontrol et
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true)); // Bağlantı hatasını göster
}

// Sorgu fonksiyonu
function gts_query_parser($sql='') {
    global $conn;

    if(empty($sql)) {
        return 'SQL statement is empty';
    }

    // SQL sorgusunu çalıştır
    $query_result = sqlsrv_query($conn, $sql);

    // Sorgunun başarılı olup olmadığını kontrol et
    if($query_result === false) {
        return 'Query execution failed: ' . print_r(sqlsrv_errors(), true);
    }

    // Sorgu sonucunu döndür
    $results = array();
    while($row = sqlsrv_fetch_array($query_result, SQLSRV_FETCH_ASSOC)) {
        $results[] = $row;
    }

    return $results;  // Sorgu sonucunu bir dizi olarak döndürüyoruz
}
?>
