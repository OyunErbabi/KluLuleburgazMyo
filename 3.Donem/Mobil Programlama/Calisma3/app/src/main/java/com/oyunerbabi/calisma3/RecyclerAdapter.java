package com.oyunerbabi.calisma3;

import android.content.Context;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ImageView;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import java.util.ArrayList;

public class RecyclerAdapter extends RecyclerView.Adapter<RecyclerAdapter.SettingOnViewHolder> {
    ArrayList<Integer> image;
    ArrayList<String> name;
    Context context;

    public RecyclerAdapter(ArrayList<Integer> image, ArrayList<String> name, Context context) {
        this.image = image;
        this.name = name;
        this.context = context;
    }

    public class SettingOnViewHolder extends RecyclerView.ViewHolder{
        TextView textView;
        ImageView imageView;

        public SettingOnViewHolder(@NonNull View itemView){
            super(itemView);
            textView = itemView.findViewById(R.id.textView);
            imageView = itemView.findViewById(R.id.imageView);
        }
    }

    public int getItemCount(){
        return name.size();
    }

    public void onBindViewHolder(@NonNull SettingOnViewHolder holder, int position) {
        holder.textView.setText(name.get(position));
        holder.imageView.setImageResource(image.get(position));
    }

    public SettingOnViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.tasarim,parent,false);
        return  new SettingOnViewHolder(view);
    }

}
