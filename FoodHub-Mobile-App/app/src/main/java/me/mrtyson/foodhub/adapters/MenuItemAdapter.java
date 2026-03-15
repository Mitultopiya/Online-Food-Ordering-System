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

public class MenuItemAdapter extends RecyclerView.Adapter<MenuItemAdapter.MenuItemViewHolder> {

    private Context context;
    private List<MenuItem> menuItemList;
    private OnItemClickListener listener;

    // Interface for click events
    public interface OnItemClickListener {
        void onItemClick(MenuItem menuItem);
    }

    public MenuItemAdapter(Context context, List<MenuItem> menuItemList, OnItemClickListener listener) {
        this.context = context;
        this.menuItemList = menuItemList;
        this.listener = listener;
    }

    @NonNull
    @Override
    public MenuItemViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.item_menu_grid, parent, false);
        return new MenuItemViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull MenuItemViewHolder holder, int position) {
        MenuItem menuItem = menuItemList.get(position);

        holder.itemName.setText(menuItem.getName());
        holder.itemPrice.setText(String.format("₹%.2f", menuItem.getPrice()));

        String imageBaseUrl = Constants.BASE_URL.replace("api/", "");
        String imageUrl = imageBaseUrl + menuItem.getImg();

        Glide.with(context)
                .load(imageUrl)
                .placeholder(R.drawable.app_logo)
                .error(R.drawable.app_logo)
                .into(holder.itemImage);

        // Set the click listener on the item view
        holder.bind(menuItem, listener);
    }

    @Override
    public int getItemCount() {
        return menuItemList.size();
    }

    // ViewHolder for the Menu Item Grid
    public static class MenuItemViewHolder extends RecyclerView.ViewHolder {
        ImageView itemImage;
        TextView itemName, itemPrice;

        public MenuItemViewHolder(@NonNull View itemView) {
            super(itemView);
            itemImage = itemView.findViewById(R.id.menu_item_image);
            itemName = itemView.findViewById(R.id.menu_item_name);
            itemPrice = itemView.findViewById(R.id.menu_item_price);
        }

        public void bind(final MenuItem menuItem, final OnItemClickListener listener) {
            itemView.setOnClickListener(v -> listener.onItemClick(menuItem));
        }
    }
}
