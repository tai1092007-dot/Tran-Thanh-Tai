<?php
session_start();

// Khoi tao danh sach 5 sinh vien mac dinh
if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [
        ['name' => 'Tran Thanh Tai',  'class' => 'CNTTD2025', 'a11' => 8.5, 'a12' => 8.0, 'a2' => 9.0],
        ['name' => 'Pham Tien Thanh', 'class' => 'CNTTD2025', 'a11' => 7.0, 'a12' => 6.5, 'a2' => 7.5],
        ['name' => 'Tran Tuan Vuong', 'class' => 'CNTTD2025', 'a11' => 5.5, 'a12' => 6.0, 'a2' => 5.0],
        ['name' => 'Pham Van Nhat',   'class' => 'CNTTD2025', 'a11' => 4.0, 'a12' => 4.5, 'a2' => 4.0],
        ['name' => 'Bui Quang Anh',   'class' => 'CNTTD2025', 'a11' => 8.0, 'a12' => 7.5, 'a2' => 8.5],
    ];
}

if (isset($_POST['reset'])) {
    unset($_SESSION['students']);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

function tinhDiemTK($a11, $a12, $a2) {
    return $a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4;
}

function phanLoai($diem) {
    if ($diem >= 8)   return 'Gioi';
    if ($diem >= 6.5) return 'Kha';
    if ($diem >= 5)   return 'Trung binh';
    return 'Yeu';
}

$error = '';
$name  = trim($_POST['name'] ?? '');
$class = trim($_POST['class'] ?? 'CNTTD2025');
$a11   = trim($_POST['a11'] ?? '');
$a12   = trim($_POST['a12'] ?? '');
$a2    = trim($_POST['a2'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['reset'])) {
    if ($name === '' || $class === '') {
        $error = 'Vui long nhap day du ten va lop.';
    } elseif (!is_numeric($a11) || !is_numeric($a12) || !is_numeric($a2)) {
        $error = 'Diem A11, A12, A2 phai la so.';
    } elseif ($a11 < 0 || $a11 > 10 || $a12 < 0 || $a12 > 10 || $a2 < 0 || $a2 > 10) {
        $error = 'Diem phai nam trong khoang 0 den 10.';
    } else {
        $_SESSION['students'][] = [
            'name'  => $name,
            'class' => $class,
            'a11'   => (float)$a11,
            'a12'   => (float)$a12,
            'a2'    => (float)$a2,
        ];
        $name = $a11 = $a12 = $a2 = '';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bang diem sinh vien - CNTTD2025</title>
</head>
<body>
    <h3>Bang diem sinh vien</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>STT</th>
            <th>Ho ten</th>
            <th>Lop</th>
            <th>A11 (30%)</th>
            <th>A12 (30%)</th>
            <th>A2 (40%)</th>
            <th>Tong ket</th>
            <th>Phan loai</th>
        </tr>
        <?php foreach ($_SESSION['students'] as $i => $sv): ?>
            <?php $tk = tinhDiemTK($sv['a11'], $sv['a12'], $sv['a2']); ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($sv['name']) ?></td>
                <td><?= htmlspecialchars($sv['class']) ?></td>
                <td><?= $sv['a11'] ?></td>
                <td><?= $sv['a12'] ?></td>
                <td><?= $sv['a2'] ?></td>
                <td><?= number_format($tk, 2) ?></td>
                <td><?= phanLoai($tk) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h3>Them sinh vien</h3>
    <?php if ($error !== ''): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <p>Ho ten: <input type="text" name="name" value="<?= htmlspecialchars($name) ?>"></p>
        <p>Lop: <input type="text" name="class" value="<?= htmlspecialchars($class) ?>"></p>
        <p>A11: <input type="text" name="a11" value="<?= htmlspecialchars($a11) ?>"></p>
        <p>A12: <input type="text" name="a12" value="<?= htmlspecialchars($a12) ?>"></p>
        <p>A2: <input type="text" name="a2" value="<?= htmlspecialchars($a2) ?>"></p>
        <button type="submit">Them vao bang</button>
        <button type="submit" name="reset" value="1">Reset danh sach</button>
    </form>
</body>
</html>