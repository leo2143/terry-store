<?PHP
require_once '../../functions/Autoload.php';


$postData = $_POST;
$fileData = $_FILES;
$isEdit = isset($postData['id']) && is_numeric($postData['id']);

// Cualquier visitante puede comentar, pero solo un admin puede editar comentarios
if ($isEdit) {
    Authentication::verify(2);
}

$equipmentId = (int) ($postData['equipment_id'] ?? 0);
$rating = max(1, min(5, (int) ($postData['rating'] ?? 1)));
$redirectTo = Authentication::isAdmin()
    ? '../index.php?page=admin_comments'
    : "../../index.php?page=equipment-details&id=$equipmentId";

try {
    $image = $isEdit ? Comment::getById($postData['id'])->getProfileImage() : null;

    if (!empty($fileData["image"]["tmp_name"])) {
        $oldImage = $image;
        $image = Images::uploadImage("../../images/icons", $_FILES['image']);
    }
    if ($isEdit) {

        Comment::update($postData['id'], $equipmentId, $postData['username'], $image, $postData['content'], $rating, date("Y/m/d"));
        if (!empty($oldImage)) {
            Comment::deleteUnusedImage($oldImage);
        }

        Alert::add_alert(type: "success", message: "El comentario fue actualizado correctamente");
    } else {
        Comment::create($equipmentId, $postData['username'], $image, $postData['content'], $rating, date("Y/m/d"));
        Alert::add_alert(type: "success", message: "El comentario fue creado correctamente");
    }
} catch (Exception $e) {
    Alert::add_alert("danger", message: "Ocurrio un error al " . ($isEdit ? "actualizar" : "crear") . " el comentario");
}
header("Location: $redirectTo");
