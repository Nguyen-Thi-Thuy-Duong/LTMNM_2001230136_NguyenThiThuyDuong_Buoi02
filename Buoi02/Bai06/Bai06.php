<?php
session_start();
class BankAccount
{
    public $id;
    public $name;
    public $sodu;

    public function display()
    {
        echo "<table border='1' cellpadding='10' cellspacing='0'>";
        echo "<tr>
                <th>ID</th>
                <th>Tên chủ tài khoản</th>
                <th>Số dư</th>
              </tr>";

        echo "<tr>";
        echo "<td>" . $this->id . "</td>";
        echo "<td>" . $this->name . "</td>";
        echo "<td>" . number_format($this->sodu) . " VNĐ</td>";
        echo "</tr>";

        echo "</table>";
    }
    public function Naptien($tien)
    {
        if ($tien > 0) {
            $this->sodu += $tien;

            echo "Nạp tiền thành công: "
                . number_format($tien)
                . " VNĐ<br>";
        } else {
            echo "Số tiền nạp phải lớn hơn 0!<br>";
        }
    }

    public function Ruttien($tien)
    {
        if ($tien <= 0) {

            echo "Số tiền rút phải lớn hơn 0!<br>";

        } elseif ($tien <= $this->sodu) {

            $this->sodu -= $tien;

            echo "Rút tiền thành công: "
                . number_format($tien)
                . " VNĐ<br>";

        } else {

            echo "Rút tiền thất bại! Số dư không đủ.<br>";

        }
    }
}

// Tạo đối tượng
$account = new BankAccount();

$account->id = 2001230136;
$account->name = "Nguyễn Thị Thùy Dương";


if (!isset($_SESSION['sodu'])) {
    $_SESSION['sodu'] = 1000000;
}

// lấy số dư từ session
$account->sodu = $_SESSION['sodu'];


// nạp tiền
if (isset($_POST['nap'])) {

    $tienNap = $_POST['tien'];
    $account->Naptien($tienNap);
    // lưu số dư 
    $_SESSION['sodu'] = $account->sodu;
}

//  rút tiền
if (isset($_POST['rut'])) {

    $tienRut = $_POST['tien'];
    $account->Ruttien($tienRut);
    $_SESSION['sodu'] = $account->sodu;
}

$account->display();

?>
<br>
<form method="post">
    Nhập số tiền:
    <input type="number" name="tien" required>
    <br><br>
    <button type="submit" name="nap">Nạp tiền</button>
    <button type="submit" name="rut">Rút tiền</button>
</form>