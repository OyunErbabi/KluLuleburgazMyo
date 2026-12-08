<?php

echo "<h2>PHP Temel Syntax Ornekleri</h2>";

echo "<h3>1) Ekrana Yazdirma</h3>";
echo "Merhaba Dunya!<br>";
print "PHP ogreniyorum.<br>";

echo "<h3>2) Degiskenler ve Veri Tipleri</h3>";
$isim = "Mehmet";
$yil = 2026;
$boy = 1.75;
$ogrenciMi = true;
echo "Isim: " . $isim . "<br>";
echo "Yil: " . $yil . "<br>";
echo "Boy: " . $boy . "<br>";
echo "Ogrenci mi: " . ($ogrenciMi ? "Evet" : "Hayir") . "<br>";

echo "<h3>3) String Birlestirme</h3>";
$ad = "Oyun";
$soyad = "Erbabi";
echo "Hos geldin, " . $ad . " " . $soyad . "<br>";

echo "<h3>4) Aritmetik Operatorler</h3>";
$a = 10;
$b = 3;
echo "Toplama: " . ($a + $b) . "<br>";
echo "Cikarma: " . ($a - $b) . "<br>";
echo "Carpma: " . ($a * $b) . "<br>";
echo "Bolme: " . ($a / $b) . "<br>";
echo "Kalan: " . ($a % $b) . "<br>";

echo "<h3>5) If - Else</h3>";
$puan = 75;
if ($puan >= 50) {
    echo "Gectiniz!<br>";
} elseif ($puan == 40) {
    echo "Sinirdasiniz.<br>";
} else {
    echo "Kaldiniz.<br>";
}

echo "<h3>6) Diziler</h3>";
$renkler = array("Kirmizi", "Mavi", "Yesil");
$meyveler = ["Elma", "Muz", "Cilek"];
echo "Ilk meyve: " . $meyveler[0] . "<br>";
echo "Ilk renk: " . $renkler[0] . "<br>";

echo "<h3>7) Donguler</h3>";
for ($i = 0; $i < 3; $i++) {
    echo "For sayi: " . $i . "<br>";
}

$isimler = ["Ali", "Veli", "Ayse"];
foreach ($isimler as $kisi) {
    echo "Foreach isim: " . $kisi . "<br>";
}

echo "<h3>8) Fonksiyon</h3>";
function selamla($kisi)
{
    return "Merhaba " . $kisi;
}
echo selamla("Mehmet") . "<br>";

echo "<h3>9) Sık Kullanilan Kisa Ornekler</h3>";
$metin = "Merhaba";
echo "String uzunlugu: " . strlen($metin) . "<br>";
echo "Bugunun tarihi: " . date("Y-m-d") . "<br>";

$deger = "";
if (empty($deger)) {
    echo "Deger bos<br>";
}

?>