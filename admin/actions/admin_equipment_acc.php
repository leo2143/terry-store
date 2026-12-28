<?PHP
require_once '../../functions/Autoload.php';

Authentication::verify(2);



$postData = $_POST;
$fileData = $_FILES;

$name = $_POST['name'];
$type = $_POST['type'];
$categoryId = (int) $_POST['category'];
$rarityId = (int) $_POST['rarity'];
$material = $_POST['material'];
$ability = $_POST['ability'] ?? '';
$description = $_POST['description'];
$price = (float) $_POST['price'];
$dateAdded = date('Y-m-d');
$features = $_POST["features"] ?? [];
$isEdit = isset($postData['id']) && is_numeric($postData['id']);


try {

    if (!empty($fileData["image"]["tmp_name"])) {
        $image = Images::uploadImage("../../images/items", $_FILES['image']);

        if (isset($postData['id']) && is_numeric($postData['id']) && !empty($postData['image'])) {
            Images::deleteImage("../../images/items/" . $postData['image']);
        }
    } else {
        $image = $postData['image'] ?? null;
    }

    if (isset($postData['id']) && is_numeric($postData['id'])) {
        $equipment = Equipment::getById($postData['id']);
        $equipment->deleteEquipmentFeature();
        if (isset($features)) {
            Equipment::insertEquipmentFeature($equipment->getId(), $features);
        }

        Equipment::update(
            $postData['id'],
            $name,
            $type,
            $categoryId,
            $rarityId,
            $material,
            $ability,
            $description,
            $price,
            $dateAdded,
            $image
        );
        Alert::add_alert("success", message: "El equipamiento con el nombre " . $postData["name"] . " fue actualizado correctamente");
    } else {
        $equipmentId =  Equipment::create(
            $name,
            $type,
            $categoryId,
            $rarityId,
            $material,
            $ability,
            $description,
            $price,
            $dateAdded,
            $image
        );
        Alert::add_alert(type: "success", message: "El equipamiento con el nombre " . $postData["name"] . " fue creado correctamente");

        if (isset($features)) {
            Equipment::insertEquipmentFeature($equipmentId, $features);
        }
    }
} catch (Exception $e) {
    Alert::add_alert("danger", message: "Ocurrio un error al " . ($isEdit ? "actualizar" : "crear") . " el equipamiento");
}
header('Location: ../index.php?page=admin_equipments');
