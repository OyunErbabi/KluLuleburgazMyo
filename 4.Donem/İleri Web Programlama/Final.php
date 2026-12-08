<!--Diziler:-->
<?php
$ogrenciler = array("Kamil","Hasan","Fatma","Ayşe");

for($i=0; i< count($ogrenciler);$i++)
	{
		echo $ogrenciler[$i]. "<br>";		
	}
echo "Sınıftaki Öğrenci Sayısı: ". count($ogrenciler). "<br>";
	
?>
<!--Dizinin Sonundaki Elemanı Silme:-->
array_pop($ogrenciler);

<!--Dizinin Sonuna Eleman Ekleme:-->
array_push($ogrenciler,"Ahmet");

<!--Dizinin Başındaki Elemanı Silme:-->
array_shift($ogrenciler);

<!--Dizinin Başına Eleman Ekleme:-->
array_unshift($ogrenciler,"Mehmet");

<!--Dizinin Elemanlarını Arasına işaret Ekleyerek Yazdırma-->
echo implode(" - ",$ogrenciler); 
Kamil - Hasan - Fatma - Ayşe - Ahmet

<!--Dizinin Elemanlarını Arasına işaret Ekleyerek Yazdırma:-->
echo join(" - ",$ogrenciler);
Kamil - Hasan - Fatma - Ayşe - Ahmet

<!--Sayı içeren Dizilerin Toplamını Alma:-->
$sayilar = array(1,2,3,4,5);
echo array_sum($sayilar); //15

<!--Sayı ve metin içeren Dizilerin  Toplamını Alma:-->
$sayilar2 = array("a",1,2,3,"r","e");
echo array_sum($sayilar2); //6

<!--Dizinin Elemanlarını Gezme:-->
$dizi = array("a","b","c","d","e");
echo current($dizi); //Dizinin ilk elemanını verir: a
echo next($dizi); //Dizinin sonraki elemanını verir: b
echo end($dizi); //Dizinin son elemanını verir: e
echo prev($dizi); //Dizinin önceki elemanını verir: d
echo reset($dizi); //Dizinin ilk elemanına geri döner: a


<!--Dizinin Elemanlarını Sıralama:-->
$notlar = array(45,26,88,76,55,95,68,56,17,100,90);

foreach($notlar as $indis => $deger)
    {
        echo $indis. "=> ". $deger. " - ";
    }
//0=> 45 - 1=> 26 - 2=> 88 - 3=> 76 - 4=> 55 - 5=> 95 - 6=> 68 - 7=> 56 - 8=> 17 - 9=> 100 - 10=> 90 -


sort($notlar); //Diziyi küçükten büyüğe sıralar

foreach($notlar as $indis => $deger)
    {
        echo $indis. "=> ". $deger. " - ";
    }   
//0=> 17 - 1=> 26 - 2=> 45 - 3=> 55 - 4=> 56 - 5=> 68 - 6=> 76 - 7=> 88 - 8=> 90 - 9=> 95 - 10=> 100 -

rsort($notlar); //Diziyi büyükten küçüğe sıralar

foreach($notlar as $indis => $deger)
    {
        echo $indis. "=> ". $deger. " - ";
    }

//0=> 100 - 1=> 95 - 2=> 90 - 3=> 88 - 4=> 76 - 5=> 68 - 6=> 56 - 7=> 55 - 8=> 45 - 9=> 26 - 10=> 17 -


$vize = array(98=> 55, 102=> 78, 105=> 36, 106=> 88, 109=> 44);

print_r($vize); //dizinin elemanlarını yazdırır
//Array ( [98] => 55 [102] => 78 [105] => 36 [106] => 88 [109] => 44 )

asort($vize); //Diziyi değerlerine göre küçükten büyüğe sıralar
print_r($vize); 
//Array ( [105] => 36 [109] => 44 [98] => 55 [102] => 78 [106] => 88 )

arsort($vize); //Diziyi değerlerine göre büyükten küçüğe sıralar
print_r($vize);
//Array ( [106] => 88 [102] => 78 [98] => 55 [109] => 44 [105] => 36 )


$defans = array("Ali","Veli","Kamil");
$ortasaha = array("Hasan","Hüseyin","Muzaffer","Cabbar");
$forvet = array("Selim","Mahmut","Ferdi");

$takim = array_merge($defans,$ortasaha,$forvet); //Dizileri birleştirir
print_r($takim);
//Array ( [0] => Ali [1] => Veli [2] => Kamil [3] => Hasan [4] => Hüseyin [5] => Muzaffer [6] => Cabbar [7] => Selim [8] => Mahmut [9] => Ferdi )


<!--Formlar:-->
<form action="gir_get.php" method="get">
    Kullanıcı Adı: <input type="text" name="kadi"><br>
    Şifre: <input type="password" name="sifre"><br>
    <input type="submit" value="Gönder">
</form>


//Radio Button'da gruplama name ile yapılır. Aynı name'e sahip radio button'lar birbirini etkiler. Yani aynı name'e sahip radio button'lardan sadece biri seçilebilir.
Erkek <input type="radio" name="cins" value="erkek">
Kadın <input type="radio" name="cins" value="kadin"><br>  


$cumle ="Merhaba Dünya";
$uzunluk = mb_strlen($cumle); //Cumledeki karakter sayısını verir
echo $uzunluk; //63

$kucukharf = mb_strtolower($cumle); //Cumleyi küçük harfe çevirir
echo $kucukharf; //merhaba dünya

$buyukharf = mb_strtoupper($cumle); //Cumleyi büyük harfe çevirir
echo $buyukharf; //MERHABA DÜNYA

$ters = strrev($cumle); //Cumleyi ters çevirir
echo $ters; //aynüD abahreM

$iban = "TR000000000000000000000000";
$bol = str_split($iban,4); //IBAN'ı 4 karakterlik parçalara böler

foreach($bol as $parca)
    {
        echo $parca. " "; //TR00 0000 0000 0000 0000 0000 0000 
    }

$cumle = str_replace("Dünya","PHP",$cumle); //Cumledeki Dünya kelimesini PHP ile değiştirir
echo $cumle; //Merhaba PHP

$soz = "Ne Mutlu Türküm Diyene";
$dizi = explode(" ",$soz); //Cumleyi boşluk karakterine göre parçalara böler
print_r($dizi);  //Array ( [0] => Ne [1] => Mutlu [2] => Türküm [3] => Diyene )

$z = -26;
$mutlak = abs($z); //Mutlak değeri verir
echo $mutlak; //26

echo pow (2,5); //2'nin 5. kuvvetini verir: 32

echo sqrt(25); //25'in karekökünü verir: 5

echo floor(12.56325); //12.56325 sayısını aşağı yuvarlar: 12

echo ceil(12.56325); //12.56325 sayısını yukarı yuvarlar: 13