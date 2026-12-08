<?php

$sayilar = array(64,65,15,90,26);
$toplam =0;
$eb =0;
$ek = $sayilar[0];

for($i=0; $i<count($sayilar); $i++)
{
    $toplam = $toplam +$sayilar[$i];

    if($sayilar[$i]>$eb){
        $eb = $sayilar[$i];
    }

    if($sayilar[$i]<$ek)
    {
        $ek= $sayilar[$i];
    }
}

//$ort = $toplam/count($sayilar);

echo "En küçük sayı: $ek, En büyük sayı: $eb, Ortalama: $ort";

?>
