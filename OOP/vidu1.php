<?php
class xe {
    public $ten;
    public $gia;
    public $hang;

    public function __construct($ten, $gia, $hang) {
        $this->ten = $ten;
        $this->gia = $gia;
        $this->hang = $hang;
    }

    public function hienThiThongTin() {
        echo "Tên xe: " . $this->ten . "<br>";
        echo "Giá xe: " . number_format($this->gia, 0, ',', '.') . " VNĐ<br>";
        echo "Hãng xe: " . $this->hang . "<br>";
    }
}

$xe1 = new xe("Toyota Camry", 1000000000, "Toyota");
$xe2 = new xe("Honda Civic", 900000000, "Honda");

$xe1->hienThiThongTin();
echo "<br>";
$xe2->hienThiThongTin();
?>  

D:\xampp\htdocs\PHP