<?php

class Student
{
    public $name;
    public $age;

    // ♦ Hàm khởi tạo: chạy ngay khi new đối tượng
    public function __construct($name, $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    // ♦ Phương thức hiển thị thông tin
    public function showInfo(): void
    {
        echo "<div class='card p-3 shadow-sm'>";
        echo "<h5 class='text-primary'> Thông tin sinh viên</h5>";
        echo "<p><b>Tên:</b> {$this->name}</p>";
        echo "<p><b>Tuổi:</b> {$this->age}</p>";
        echo "</div>";
    }
}