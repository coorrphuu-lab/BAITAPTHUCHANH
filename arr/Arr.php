<?php
$xe = ["may", "oto", "xebuyt"];
$n = count($xe);
foreach ($xe as $loai) {
    echo $loai . "<br>";
}
for ($i=0;$i<$n;$i++){
    echo $xe[$i] . "<br>";
}
$sinhVien = [
    "ten"  => "An",
    "tuoi" => 20,
    "lop"  => "CNTT1",
];

echo $sinhVien["ten"];       // An
$sinhVien["diem"] = 8.5;     // thêm phần tử mới

foreach ($sinhVien as $khoa => $giaTri) {
    echo "$khoa: $giaTri<br>";
}