<?php
function uploadFile($file, $uploadDir = 'uploads/', $maxSize = 5 * 1024 * 1024)
{
    // Kiểm tra nếu có lỗi trong việc tải lên
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Có lỗi xảy ra khi tải lên tệp tin.'];
    }

    // Kiểm tra xem tệp có phải là hình ảnh hay không
    $imageInfo = getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        return ['success' => false, 'error' => 'Tệp tin không phải là hình ảnh hợp lệ.'];
    }

    // Kiểm tra MIME type của tệp
    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($imageInfo['mime'], $allowedMimeTypes)) {
        return ['success' => false, 'error' => 'Chỉ chấp nhận các tệp tin hình ảnh với định dạng JPEG, PNG, hoặc GIF.'];
    }

    // Kiểm tra kích thước tệp
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'error' => 'Tệp tin quá lớn. Vui lòng tải lên tệp nhỏ hơn ' . $maxSize / (1024 * 1024) . 'MB.'];
    }

    // Kiểm tra thư mục uploads và tạo thư mục nếu chưa có
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true)) {
            return ['success' => false, 'error' => 'Không thể tạo thư mục lưu trữ.'];
        }
    }

    // Tạo tên tệp tin mới với phần mở rộng đúng
    $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = uniqid('file_', true) . '.' . $fileExtension;

    // Đường dẫn tệp tin sẽ được lưu
    $filePath = $uploadDir . $fileName;

    // Di chuyển tệp tin đến thư mục uploads
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        return ['success' => true, 'fileName' => $fileName, 'filePath' => $filePath];
    }

    // Nếu có lỗi khi di chuyển tệp tin
    return ['success' => false, 'error' => 'Có lỗi xảy ra khi di chuyển tệp tin vào thư mục lưu trữ.'];
}
?>
