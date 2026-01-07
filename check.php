<?php
$codes = json_decode(file_get_contents("codes.json"), true);
$input = $_POST["code"] ?? "";
$deviceId = $_POST["device_id"] ?? "";

foreach ($codes as &$c) {
    if ($c["code"] === $input) {
        if (isset($c["device_id"]) && $c["device_id"] !== $deviceId) {
            echo "USED"; // kod już użyty na innym urządzeniu
            exit;
        }
        $c["device_id"] = $deviceId;
        $c["used_at"] = date("Y-m-d H:i:s");
        file_put_contents("codes.json", json_encode($codes, JSON_PRETTY_PRINT));
        echo "OK";
        exit;
    }
}
echo "NO";
?>
