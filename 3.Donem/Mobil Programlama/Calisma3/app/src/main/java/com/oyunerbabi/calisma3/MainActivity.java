package com.oyunerbabi.calisma3;

import android.os.Bundle;

import androidx.activity.EdgeToEdge;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import java.util.ArrayList;

public class MainActivity extends AppCompatActivity {

    ArrayList<Integer> images = new ArrayList<>();
    ArrayList<String> names = new ArrayList<>();

    RecyclerView rec;
    RecyclerAdapter adapter;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        EdgeToEdge.enable(this);
        setContentView(R.layout.activity_main);
        ViewCompat.setOnApplyWindowInsetsListener(findViewById(R.id.main), (v, insets) -> {
            Insets systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars());
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, systemBars.bottom);
            return insets;
        });

        images.add(android.R.drawable.ic_menu_camera);
        images.add(android.R.drawable.ic_menu_call);
        images.add(android.R.drawable.ic_menu_delete);

        names.add("Camera");
        names.add("Call");
        names.add("Delete");

        rec = findViewById(R.id.rec);

        rec.setLayoutManager(new LinearLayoutManager(this));

        adapter = new RecyclerAdapter(images, names, this);
        rec.setAdapter(adapter);



    }
}