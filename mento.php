<?php
// 1. ADATBÁZIS KAPCSOLÓDÁS
$servername = "178.238.222.54";
$username   = "mlevi_videos-gala-2026-new";
$password   = "-F!Jq?50KcQ>]8j~CvT}";
$dbname     = "mlevi_videos-gala-2026-new";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(["error" => "Adatbázis kapcsolódási hiba: " . $conn->connect_error]));
}

$conn->set_charset("utf8mb4");

// 2. A BEJÖVŐ JSON ADATOK FOGADÁSA
$inputData = file_get_contents("php://input");
$data = json_decode($inputData, true);

if ($data) {
    $nev = $data['name'] ?? 'Névtelen';
    $forras = $data['source'] ?? 'Ismeretlen';
    $szavazatokJson = json_encode($data['votes_data'] ?? [], JSON_UNESCAPED_UNICODE);

    // 3. BESZÚRÁS PREPARED STATEMENT-TEL
    $stmt = $conn->prepare("INSERT INTO szavazasok (nev, forras, szavazatok) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nev, $forras, $szavazatokJson);

    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(["success" => "Szavazat sikeresen elmentve!"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "SQL hiba: " . $stmt->error]);
    }

    $stmt->close();
} else {
    http_response_code(400);
    echo json_encode(["error" => "Érvénytelen vagy üres adatok."]);
}

$conn->close();
?>
