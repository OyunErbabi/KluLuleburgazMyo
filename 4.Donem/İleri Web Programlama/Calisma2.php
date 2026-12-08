<?php
$baglanti = mysqli_connect ('localhost','root','123456');

if($baglanti && $mysqli_select_db($baglanti,'final'))
{
    echo 'Baglanti Kuruldu';
    $sorgu = "INSERt INTO UYELER (k_adi,sifre,d_yili,cinsiyeti) VALUES ('ONUR','123321',1982,'e')";

    if(mysqli_query($baglanti,$sorgu)) 
    {
        echo "Kayıt eklendi";
    }
    else 
    {
        echo "Kayıt Eklenemedi: ". mysqli_error($baglanti);
    }    
}
else 
{
    echo "Bağlantı Kurulamadı";
}
mysqli_close($baglanti);


?>

UPDATE UYELER (k_adi,cinsiyet) VALUES ('ali','e') WHERE id=41;
UPDATE UYELER SET k_adi= 'ali', cinsiyet = 'e' WHERE id=41;

Select k_adi, d_yili FROM UYELER WHERE d_yili > 1990


<?php
$deneme = 0;

do
{
    $sayi = rand(1,100);
    $deneme++
}
while($sayi != 26);
echo "26 sayisi $deneme. denemede üretildi";
?>