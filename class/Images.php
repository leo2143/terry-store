<?PHP
class Images
{
    private const MAX_SIZE = 2 * 1024 * 1024;
    private const ALLOWED_TYPES = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp",
        "image/gif" => "gif",
    ];

    /**
     * Sube una imagen al directorio especificado y retorna el nuevo nombre del archivo.
     *
     * @param string $directory Ruta del directorio donde se guardará la imagen.
     * @param array $folderData Datos del archivo proveniente del formulario ($_FILES).
     * @return string Nombre del archivo subido.
     * @throws Exception Si ocurre un error al subir la imagen.
     */
    public static function uploadImage(string $directory, array $folderData): mixed
    {

        // La extensión sale del contenido real del archivo, nunca del nombre que manda el usuario
        $imageInfo = @getimagesize($folderData["tmp_name"]);
        $extension = self::ALLOWED_TYPES[$imageInfo["mime"] ?? ""] ?? null;
        if (!$extension) {
            throw new Exception("El archivo no es una imagen válida");
        }
        if ($folderData["size"] > self::MAX_SIZE) {
            throw new Exception("La imagen es demasiado pesada");
        }

        $fileName = bin2hex(random_bytes(8)) . ".$extension";
        $fileUpload = move_uploaded_file($folderData["tmp_name"], "$directory/$fileName");
        if (!$fileUpload) {
            throw new Exception("No se pudo subir la imagen");
        } else {
            return $fileName;
        }
    }

    /**
     * Elimina una imagen del sistema de archivos si existe.
     *
     * @param string $file Ruta completa del archivo a eliminar.
     * @return bool TRUE si se eliminó correctamente, FALSE si el archivo no existe.
     * @throws Exception Si ocurre un error al intentar eliminar el archivo.
     */
    /**
     * Clase encargada de manejar la subida y eliminación de archivos de imagen en el sistema.
     */

    public static function deleteImage($file): bool
    {
        if (is_file($file)) {
            $file_delete = unlink($file);
            if (!$file_delete) {
                throw new Exception("no se pudo eliminar la imagen");
            } else {
                return TRUE;
            }
        } else {
            return FALSE;
        }
    }
}
