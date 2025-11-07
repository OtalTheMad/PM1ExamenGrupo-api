<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once 'database.php';
include_once 'Contacts.php';

$db = new DataBase();
$conn = $db->getConnection();

$contact = new Contacts($conn);
$data = json_decode(file_get_contents("php://input"));

if (
    isset($data) &&
    !empty($data->id) &&
    !empty($data->name) &&
    !empty($data->phone)
) {
    $contact->id = $data->id;
    $contact->name = $data->name;
    $contact->phone = $data->phone;
    $contact->latitude = $data->latitude ?? 0;
    $contact->longitude = $data->longitude ?? 0;
    $contact->image_path = $data->image_path ?? '';

    if ($contact->updateContact()) {
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "Registro actualizado correctamente"
        ]);
    } else {
        http_response_code(503);
        echo json_encode([
            "success" => false,
            "message" => "No se pudo actualizar el registro"
        ]);
    }
} else {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Datos incompletos"
    ]);
}
?>
