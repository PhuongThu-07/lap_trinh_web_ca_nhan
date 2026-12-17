<?php
// 1. Mảng 5 sinh viên
$students = [
    ['name' => 'Nguyễn Phương Thu',  'class' => 'CNTT1', 'a11' => 8.5, 'a12' => 8.0, 'a2' => 9.0],
    ['name' => 'Trần Thị Khánh Linh',  'class' => 'CNTT1', 'a11' => 7.0, 'a12' => 6.5, 'a2' => 7.0],
    ['name' => 'Lê Thị Thanh Huyền', 'class' => 'CNTT2', 'a11' => 5.0, 'a12' => 5.5, 'a2' => 5.0],
    ['name' => 'Phạm Minh Dung', 'class' => 'CNTT2', 'a11' => 4.0, 'a12' => 4.5, 'a2' => 4.0],
    ['name' => 'Vũ Thu Hà',      'class' => 'CNTT3', 'a11' => 9.0, 'a12' => 8.5, 'a2' => 8.0]
];

// 2. Hàm tính điểm tổng kết
function tinhDiem($a11, $a12, $a2) {
    return $a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4;
}

// 3. Hàm phân loại kết quả
function phanLoai($diem) {
    if ($diem >= 8) return 'Giỏi';
    if ($diem >= 6.5) return 'Khá';
    if ($diem >= 5) return 'Trung bình';
    return 'Yếu';
}

// Xử lý Form (Yêu cầu 2)
$loi = '';
$ketQua = '';

if (isset($_POST['submit'])) {
    $name  = trim($_POST['name']);
    $class = trim($_POST['class']);
    $a11   = $_POST['a11'];
    $a12   = $_POST['a12'];
    $a2    = $_POST['a2'];

    if ($name == '' || $class == '') {
        $loi = 'Không được để trống tên hoặc lớp!';
    } elseif (!is_numeric($a11) || !is_numeric($a12) || !is_numeric($a2) ||
              $a11 < 0 || $a11 > 10 || $a12 < 0 || $a12 > 10 || $a2 < 0 || $a2 > 10) {
        $loi = 'Điểm phải là số từ 0 đến 10!';
    } else {
        $diemTK = tinhDiem($a11, $a12, $a2);
        $loai = phanLoai($diemTK);
        $ketQua = "Sinh viên: " . htmlspecialchars($name) . " | Điểm tổng kết: $diemTK | Phân loại: $loai";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng điểm sinh viên</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 30px auto; background: #f4f6f9; color: #333; }
        h3 { color: #2c3e50; border-left: 4px solid #28a745; padding-left: 10px; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin-bottom: 25px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #28a745; color: #fff; }
        tr:nth-child(even) { background: #f9f9f9; }
        form { background: #fff; padding: 20px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        input { width: 100%; padding: 8px; margin: 6px 0 14px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #28a745; color: #fff; border: none; padding: 10px 16px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #218838; }
        .loi { color: #d9534f; font-weight: bold; }
        .ketqua { color: #155724; background: #d4edda; padding: 10px; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>

    <h3>Yêu cầu 1: Bảng điểm 5 sinh viên</h3>
    <table>
        <tr>
            <th>Họ và tên</th>
            <th>Lớp</th>
            <th>A11 (30%)</th>
            <th>A12 (30%)</th>
            <th>A2 (40%)</th>
            <th>Tổng kết</th>
            <th>Phân loại</th>
        </tr>
        <?php foreach ($students as $sv): 
            $tk = tinhDiem($sv['a11'], $sv['a12'], $sv['a2']);
        ?>
        <tr>
            <td style="text-align: left;"><?= htmlspecialchars($sv['name']) ?></td>
            <td><?= htmlspecialchars($sv['class']) ?></td>
            <td><?= $sv['a11'] ?></td>
            <td><?= $sv['a12'] ?></td>
            <td><?= $sv['a2'] ?></td>
            <td><strong><?= $tk ?></strong></td>
            <td><?= phanLoai($tk) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h3>Yêu cầu 2: Nhập thông tin sinh viên</h3>
    <form method="POST">
        Họ và tên: <input type="text" name="name" placeholder="Nhập tên sinh viên...">
        Lớp: <input type="text" name="class" placeholder="Ví dụ: CNTT1">
        Điểm A11 (30%): <input type="text" name="a11" placeholder="Từ 0 đến 10">
        Điểm A12 (30%): <input type="text" name="a12" placeholder="Từ 0 đến 10">
        Điểm A2 (40%): <input type="text" name="a2" placeholder="Từ 0 đến 10">
        <button type="submit" name="submit">Tính kết quả</button>
    </form>

    <?php if ($loi): ?><p class="loi"><?= $loi ?></p><?php endif; ?>
    <?php if ($ketQua): ?><p class="ketqua"><?= $ketQua ?></p><?php endif; ?>

</body>
</html>
