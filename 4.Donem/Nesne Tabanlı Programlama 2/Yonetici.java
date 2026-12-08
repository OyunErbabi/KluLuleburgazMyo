public class Yonetici extends Calisan{
    private int calisanSayisi;

    public Yonetici(String isim, int maas, String departman, int calisanSayisi) {
        super(isim, maas, departman);
        this.calisanSayisi = calisanSayisi;
    }

    public void goster(){
        super.goster();
        System.out.println("Çalışan sayısı: "+calisanSayisi);
    }

    public void yaz(){
        System.out.print("Bu sadece yönetici sınıfına ait bir metod");
    }
}
