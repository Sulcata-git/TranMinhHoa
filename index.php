<?php
session_start();
//xóa
if (!isset($_SESSION['sv'])) $_SESSION['sv'] = [];
if (isset($_GET['xoa'])) {
    unset($_SESSION['sv'][$_GET['xoa']]);
}
//thêm
if (isset($_POST['them'])) {
    $ma = trim($_POST['ma']); $ten = trim($_POST['ten']); 
    $php = $_POST['php']; $mysql = $_POST['mysql']; $html = $_POST['html'];

    if ($ma == "" || $ten == "" || $php == "" || $mysql == "" || $html == "") {
        $thongbao = "Lỗi: Không được để trống dữ liệu!";
    } elseif ($php < 0 || $php > 10 || $mysql < 0 || $mysql > 10 || $html < 0 || $html > 10) {
        $thongbao = "Lỗi: Điểm phải từ 0 đến 10!";
    } else {
//dtb & xl        
        $dtb = ($php * 2 + $mysql * 2 + $html) / 5;        
        $xl = "Yếu";
        if ($dtb >= 8) $xl = "Giỏi";
        elseif ($dtb >= 6.5) $xl = "Khá";
        elseif ($dtb >= 5) $xl = "Trung bình";
//hb
        $hb = ($dtb >= 8.0 && $php >= 7.0 && $mysql >= 7.0 && $html >= 7.0) ? "Đủ điều kiện" : "Không đủ điều kiện";
//tk min & max
        $min= min($php, $mysql, $html);
        $max= max($php, $mysql, $html);
        
//lưu dl
        $_SESSION['sv'][$ma] = [
            'ma' => $ma, 'ten' => $ten, 'php' => $php, 'mysql' => $mysql, 'html' => $html,
            'dtb' => $dtb, 'xl' => $xl, 'hb' => $hb, 'min' => $min, 'max' => $max, 'tbm' => $tbm
        ];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Quản lý điểm</title>
</head>
<body>
    <h2>Thêm Sinh Viên</h2>
    
    <form method="POST">
        Mã SV: <input type="text" name="ma"> <br><br>
        Họ tên: <input type="text" name="ten"> <br><br>
        Điểm PHP: <input type="text" name="php"> <br><br>
        Điểm MySQL: <input type="text" name="mysql"> <br><br>
        Điểm HTML: <input type="text" name="html"> <br><br>
        <button type="submit" name="them">Lưu thông tin</button>
    </form>

    <hr>

    <h2>Danh sách Sinh viên</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>MSSV</th><th>Họ tên</th><th>Điểm PHP</th><th>Điểm MySQL</th><th>Điểm HTML</th>
            <th>Điểm TB</th><th>Xếp loại</th><th>Học bổng</th><th>Xóa</th>
        </tr>
<?php foreach ($_SESSION['sv'] as $sv): ?>
        <tr>
            <td><?= $sv['ma'] ?></td>
            <td><?= $sv['ten'] ?></td>
            <td><?= $sv['php'] ?></td>
            <td><?= $sv['mysql'] ?></td>
            <td><?= $sv['html'] ?></td>
            <td><b><?= $sv['dtb'] ?></b></td>
            <td><?= $sv['xl'] ?></td>
            <td><?= $sv['hb'] ?></td>
            <td><a href="?xoa=<?= $sv['ma'] ?>">Xóa</a></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <hr>

    <h2>Thống kê</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>MSSV</th><th>Họ tên</th><th>Điểm thấp nhất</th><th>Điểm cao nhất</th><th>Điểm TB Môn</th>
        </tr>
<?php foreach ($_SESSION['sv'] as $sv): ?>
        <tr>
            <td><?= $sv['ma'] ?></td>
            <td><?= $sv['ten'] ?></td>
            <td><?= $sv['min'] ?></td>
            <td><?= $sv['max'] ?></td>
            <td><?= $sv['tbm'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>