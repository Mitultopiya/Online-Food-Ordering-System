package me.mrtyson.foodhub.adapters;

import android.content.Context;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ImageView;
import android.widget.TextView;
import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;
import com.bumptech.glide.Glide;
import java.util.List;
import me.mrtyson.foodhub.Constants;
import me.mrtyson.foodhub.R;
import me.mrtyson.foodhub.models.MenuItem;

public class FeaturedItemAdapter extends RecyclerView.Adapter<FeaturedItemAdapter.ItemViewHolder> {

    private Context context;
    private List<MenuItem> itemList;
    private OnItemClickListener listener;

    public interface OnItemClickListener {
        void onItemClick(MenuItem menuItem);
    }

    public FeaturedItemAdapter(Context context, List<MenuItem> itemList, OnItemClickListener listener) {
        this.context = context;
        this.itemList = itemList;
        this.listener = listener;
    }

    @NonNull
    @Override
    public ItemViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.item_menu_featured, parent, false);
        return new ItemViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull ItemViewHolder holder, int position) {
        MenuItem item = itemList.get(position);
        holder.bind(item, listener);
    }

    @Override
    public int getItemCount() {
        return itemList.size();
    }

    public static class ItemViewHolder extends RecyclerView.ViewHolder {
        ImageView image;
        TextView name, price;
        public ItemViewHolder(@NonNull View itemView) {
            super(itemView);
            image = itemView.findViewById(R.id.featured_item_image);
            name = itemView.findViewById(R.id.featured_item_name);
            price = itemView.findViewById(R.id.featured_item_price);
        }

        public void bind(final MenuItem item, final OnItemClickListener listener) {
            name.setText(item.getName());
            price.setText(String.format("₹%.2f", item.getPrice()));
            String imageBaseUrl = Constants.BASE_URL.replace("api/", "");
            String imageUrl = imageBaseUrl + item.getImg();
            Glide.with(itemView.getContext()).load(imageUrl).placeholder(R.drawable.app_logo).into(image);
            itemView.setOnClickListener(v -> listener.onItemClick(item));
        }
    }
}
