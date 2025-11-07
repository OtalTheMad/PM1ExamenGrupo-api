<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once 'database.php';
include_once 'Contacts.php';

$db = new DataBase();
$conn = $db->getConnection();

$contact = new Contacts($conn);
$data = json_decode(file_get_contents("php://input"));

if (isset($data) && !empty($data->id)) {
    $contact->id = $data->id;

    if ($contact->deleteContact()) {
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "Registro eliminado correctamente"
        ]);
    } else {
        http_response_code(503);
        echo json_encode([
            "success" => false,
            "message" => "No se pudo eliminar el registro"
        ]);
    }
} else {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "ID no proporcionado"
    ]);
}
?>
