<?php
// Khởi tạo các biến để giữ lại dữ liệu khi có lỗi
$ho_ten = "";
$email = "";
$chu_de = "Hỗ trợ kỹ thuật";
$noi_dung = "";
$loi = [];
$thong_bao_thanh_cong = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu từ form và xóa khoảng trắng thừa
    $ho_ten = trim($_POST["ho_ten"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $chu_de = $_POST["chu_de"] ?? "";
    $noi_dung = trim($_POST["noi_dung"] ?? "");

    // Yêu cầu 2: Kiểm tra họ tên và nội dung không rỗng
    if (empty($ho_ten)) {
        $loi['ho_ten'] = "Vui lòng nhập họ tên.";
    }

    if (empty($noi_dung)) {
        $loi['noi_dung'] = "Vui lòng nhập nội dung liên hệ.";
    } elseif (mb_strlen($noi_dung) < 10 || mb_strlen($noi_dung) > 500) {
        $loi['noi_dung'] = "Nội dung phải từ 10 đến 500 ký tự.";
    }

    // Yêu cầu 3: Kiểm tra email đúng định dạng
    if (empty($email)) {
        $loi['email'] = "Vui lòng nhập email.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $loi['email'] = "Email không đúng định dạng.";
    }

    // Yêu cầu 1: 3 kiểm tra bắt buộc cho Upload ảnh đại diện
    $file = $_FILES['anh_dai_dien'] ?? null;
    
    // Kiểm tra 1: Đã chọn file và không có lỗi tải lên
    if (!$file || $file['error'] == UPLOAD_ERR_NO_FILE) {
        $loi['anh'] = "Vui lòng chọn ảnh đại diện.";
    } else {
        $duoi_cho_phep = ['jpg', 'jpeg', 'png'];
        $duoi_file = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $kich_thuoc_toi_da = 2 * 1024 * 1024; // 2MB

        // Kiểm tra 2: Đúng định dạng ảnh
        if (!in_array($duoi_file, $duoi_cho_phep)) {
            $loi['anh'] = "Chỉ chấp nhận file ảnh JPG, JPEG hoặc PNG.";
        }
        // Kiểm tra 3: Dung lượng không vượt quá 2MB
        elseif ($file['size'] > $kich_thuoc_toi_da) {
            $loi['anh'] = "Kích thước ảnh không được vượt quá 2MB.";
        }
    }

    // Yêu cầu 5: Nếu không có lỗi nào thì lưu ảnh và báo thành công
    if (empty($loi)) {
        // Tạo thư mục uploads nếu chưa có
        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }
        $duong_dan_luu = "uploads/" . time() . "_" . basename($file['name']);
        move_uploaded_file($file['tmp_name'], $duong_dan_luu);

        $thong_bao_thanh_cong = "Gửi liên hệ thành công! Cảm ơn $ho_ten đã phản hồi.";
        
        // Xóa dữ liệu trên form sau khi gửi thành công
        $ho_ten = $email = $noi_dung = "";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form Liên Hệ</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; padding-top: 30px; }
        .form-container { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 420px; }
        h2 { text-align: center; margin-bottom: 5px; }
        p.sub { text-align: center; color: #666; font-size: 14px; margin-top: 0; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px; }
        input[type="text"], select, textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .error { color: red; font-size: 13px; margin-top: 4px; display: block; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; text-align: center; }
        button { width: 100%; padding: 10px; background: #0066cc; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
        button:hover { background: #0052a3; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Liên hệ</h2>
    <p class="sub">Vui lòng nhập đầy đủ thông tin bên dưới.</p>

    <?php if (!empty($thong_bao_thanh_cong)): ?>
        <div class="success"><?php echo $thong_bao_thanh_cong; ?></div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Họ tên</label>
            <input type="text" name="ho_ten" placeholder="Nhập họ tên..." value="<?php echo htmlspecialchars($ho_ten); ?>">
            <?php if (isset($loi['ho_ten'])) echo "<span class='error'>{$loi['ho_ten']}</span>"; ?>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="text" name="email" placeholder="Nhập email..." value="<?php echo htmlspecialchars($email); ?>">
            <?php if (isset($loi['email'])) echo "<span class='error'>{$loi['email']}</span>"; ?>
        </div>

        <div class="form-group">
            <label>Chủ đề</label>
            <select name="chu_de">
                <option value="Hỗ trợ kỹ thuật" <?php if ($chu_de == "Hỗ trợ kỹ thuật") echo "selected"; ?>>Hỗ trợ kỹ thuật</option>
                <option value="Tư vấn dịch vụ" <?php if ($chu_de == "Tư vấn dịch vụ") echo "selected"; ?>>Tư vấn dịch vụ</option>
                <option value="Góp ý khác" <?php if ($chu_de == "Góp ý khác") echo "selected"; ?>>Góp ý khác</option>
            </select>
        </div>

        <div class="form-group">
            <label>Ảnh đại diện (JPG, PNG - Tối đa 2MB)</label>
            <input type="file" name="anh_dai_dien">
            <?php if (isset($loi['anh'])) echo "<span class='error'>{$loi['anh']}</span>"; ?>
        </div>

        <div class="form-group">
            <label>Nội dung</label>
            <textarea name="noi_dung" rows="4" placeholder="Nhập nội dung liên hệ..."><?php echo htmlspecialchars($noi_dung); ?></textarea>
            <?php if (isset($loi['noi_dung'])) echo "<span class='error'>{$loi['noi_dung']}</span>"; ?>
        </div>

        <button type="submit">Gửi liên hệ</button>
    </form>
</div>

</body>
</html>
