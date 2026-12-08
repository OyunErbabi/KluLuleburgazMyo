

public class Kitap {
    public String ad;
    public String yazar;
    public int sayfasayisi;

    public Kitap(String kitapadi, String yazaradi, int sayfasayisi)
    {
        ad=kitapadi;
        yazar = yazaradi;
        this.sayfasayisi = sayfasayisi;
    }

    void goster(){
        System.out.println("Ad: "+ad);        
        System.out.println("Yazar Adı: "+yazar);        
        System.out.println("Sayfa Sayisi: "+sayfasayisi);        
    }
     
}