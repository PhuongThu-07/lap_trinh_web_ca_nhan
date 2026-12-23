<?php

$students = [
    ['name' => 'Nguyễn Phương Thu',  'class' => 'CNTTD2025A', 'a11' => 8.5, 'a12' => 8.0, 'a2' => 9.0],
    ['name' => 'Trần Thị Khánh Linh',  'class' => 'CNTTD2025A', 'a11' => 7.0, 'a12' => 6.5, 'a2' => 7.0],
    ['name' => 'Lê Thị Thanh Huyền', 'class' => 'CNTTD2025A', 'a11' => 5.0, 'a12' => 5.5, 'a2' => 5.0],
    ['name' => 'Nguyễn Xuân Hùng', 'class' => 'CNTTD2025A', 'a11' => 4.0, 'a12' => 4.5, 'a2' => 4.0],
    ['name' => 'Vũ Thu Hà',      'class' => 'CNTTD2025A', 'a11' => 9.0, 'a12' => 8.5, 'a2' => 8.0]
];


function tinhDiem($a11, $a12, $a2) {
    return $a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4;
}


function phanLoai($diem) {
    if ($diem >= 8) return 'Giỏi';
    if ($diem >= 6.5) return 'Khá';
    if ($diem >= 5) return 'Trung bình';
    return 'Yếu';
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm</title>
</head>
<body>

    <h3>1. Bảng điểm 5 sinh viên</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Tên</th><th>Lớp</th><th>A11</th><th>A12</th><th>A2</th><th>Tổng kết</th><th>Loại</th>
        </tr>
        <?php
        foreach ($students as $sv) {
            $tk = tinhDiem($sv['a11'], $sv['a12'], $sv['a2']);
            $loai = phanLoai($tk);
            echo "<tr>
                    <td>{$sv['name']}</td>
                    <td>{$sv['class']}</td>
                    <td>{$sv['a11']}</td>
                    <td>{$sv['a12']}</td>
                    <td>{$sv['a2']}</td>
                    <td>$tk</td>
                    <td>$loai</td>
                  </tr>";
        }
        ?>
    </table>

    <h3>2. Nhập sinh viên mới</h3>
    <form method="POST">
        Tên: <input type="text" name="name"><br><br>
        Lớp: <input type="text" name="class"><br><br>
        Điểm A11: <input type="text" name="a11"><br><br>
        Điểm A12: <input type="text" name="a12"><br><br>
        Điểm A2: <input type="text" name="a2"><br><br>
        <button type="submit" name="btn">Tính điểm</button>
    </form>

    <?php
    if (isset($_POST['btn'])) {
        $name  = $_POST['name'];
        $class = $_POST['class'];
        $a11   = $_POST['a11'];
        $a12   = $_POST['a12'];
        $a2    = $_POST['a2'];

        if ($name == '' || $class == '') {
            echo "<p style='color:red'>Vui lòng nhập đủ tên và lớp!</p>";
        } elseif (!is_numeric($a11) || !is_numeric($a12) || !is_numeric($a2) || $a11 < 0 || $a11 > 10 || $a12 < 0 || $a12 > 10 || $a2 < 0 || $a2 > 10) {
            echo "<p style='color:red'>Điểm phải là số từ 0 đến 10!</p>";
        } else {
            $tk = tinhDiem($a11, $a12, $a2);
            $loai = phanLoai($tk);
            echo "<p style='color:green'><b>Kết quả:</b> $name ($class) - Điểm: $tk - Loại: $loai</p>";
        }
    }
    ?>

</body>
</html>
