import java.io.*;
import java.util.Scanner;

public class Main {
    public static void main(String[] args) throws FileNotFoundException {
        Scanner input = new Scanner(System.in);
        int secim=0;
        String Dosyaadi;

        do
        {
            System.out.print("İşlem yapmak istediğiniz dosya adını giriniz: ");
            Dosyaadi = input.nextLine();
            System.out.println("1 - Dosyaya Veri Yaz\n2 - Dosyadaki Verileri Oku\n3 - Programı Kapat");
            secim=input.nextInt();

            switch (secim)
            {
                case 1:

                    FileOutputStream yaz = null;
                    try
                    {
                        System.out.print("Dosyaya yazmak istediğiniz veriyi giriniz: ");
                        input.nextLine();
                        String metin =  input.nextLine()+ System.lineSeparator();
                        yaz = new FileOutputStream(Dosyaadi,true);
                        yaz.write(metin.getBytes());
                        System.out.println("Girilen veri "+Dosyaadi+" dosyasina yazıldı");
                    }
                    catch (Exception e)
                    {
                        System.out.println("Hata");
                    }
                    finally {
                        try {
                            if(yaz!=null)
                                yaz.close();
                        }
                        catch (Exception e) {
                            System.out.println("Hata");
                        }
                    }
                    break;
                case 2:
                    FileInputStream oku=null;
                    try {
                        oku =new FileInputStream(Dosyaadi);
                        int karakter;
                        while((karakter=oku.read())!=-1){
                            System.out.print((char)karakter);
                        }
                    }
                    catch (Exception e)
                    {
                        System.out.println("Hata");
                    }
                    finally {
                        try {
                            if(oku!=null){
                                oku.close();
                            }
                        }
                        catch (Exception e) {
                            System.out.println("Hata");
                        }
                    }

                    break;
            }



            //secim=input.nextInt();


        } while(secim!=3);
        System.out.println("Program kapatılıyor.");




    }
}
