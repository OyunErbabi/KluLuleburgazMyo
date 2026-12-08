import java.io.*;
import java.util.Objects;
import java.util.Scanner;

public class Main {
    public static void main(String[] args) {
        /*
        Scanner input = new Scanner(System.in);
        FileOutputStream yazdir = null;
        try
        {
            System.out.println("Metin: ");
            String metin = input.nextLine() + System.lineSeparator();
            yazdir = new FileOutputStream("Deneme.txt",true);
            byte veriler[]=metin.getBytes();
            yazdir.write(veriler);
            System.out.println("Yazdırıldı");
        }
        catch (Exception e) {
            System.out.println("Error: " + e.getMessage());
        }
        finally {
            try {
                if(yazdir!=null)
                {
                    yazdir.close();
                }
            } catch (IOException e) {}
        }
         */

        FileInputStream oku =null;

        try{
            oku = new FileInputStream("Deneme.txt");
            int karakter;
            while((karakter=oku.read())!=-1)
            {
                System.out.println((char)karakter);
            }
        }
        catch (Exception e){
            System.out.println("Error");
        }finally {
            try {
                oku.close();
            } catch (IOException e) {}
        }

    }
}
