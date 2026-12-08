public class Calisan {
    private String isim;
    private int maas;
    private String departman;

    public Calisan(String isim, int maas, String departman) {
        this.isim = isim;
        this.maas = maas;
        this.departman = departman;
    }
    
    public void setIsim(String isim) {
        this.isim = isim;
    }

    public String getIsim() {
        return isim;
    }

    public void setMaas(int maas) {
        this.maas = maas;
    }

    public int getMaas() {
        return maas;
    }

    public void setDepartman(String departman) {
        this.departman = departman;
    }

    public String getDepartman() {
        return departman;
    }

    public void goster() {
        System.out.println("Çalışan Adı: " + isim);
        System.out.println("Maaş: " + maas);
        System.out.println("Departman: " + departman);
    }

    public void degistir(String yDepartman)
    {
        System.out.println("Departman değiştiriliyor...");  
        this.departman = yDepartman;
        System.out.println("Yeni Departman: " + departman);
    }
}
