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

public class MenuAdapter extends RecyclerView.Adapter<RecyclerView.ViewHolder> {

    private static final int VIEW_TYPE_CATEGORY = 0;
    private static final int VIEW_TYPE_ITEM = 1;

    private Context context;
    private List<Object> consolidatedList; // This list will hold both categories and items

    public MenuAdapter(Context context, List<Object> consolidatedList) {
        this.context = context;
        this.consolidatedList = consolidatedList;
    }

    @Override
    public int getItemViewType(int position) {
        if (consolidatedList.get(position) instanceof String) {
            return VIEW_TYPE_CATEGORY;
        } else {
            return VIEW_TYPE_ITEM;
        }
    }

    @NonNull
    @Override
    public RecyclerView.ViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        LayoutInflater inflater = LayoutInflater.from(context);
        if (viewType == VIEW_TYPE_CATEGORY) {
            View view = inflater.inflate(R.layout.item_menu_category, parent, false);
            return new CategoryViewHolder(view);
        } else {
            View view = inflater.inflate(R.layout.item_menu_item, parent, false);
            return new ItemViewHolder(view);
        }
    }

    @Override
    public void onBindViewHolder(@NonNull RecyclerView.ViewHolder holder, int position) {
        if (holder.getItemViewType() == VIEW_TYPE_CATEGORY) {
            CategoryViewHolder categoryViewHolder = (CategoryViewHolder) holder;
            categoryViewHolder.categoryName.setText((String) consolidatedList.get(position));
        } else {
            ItemViewHolder itemViewHolder = (ItemViewHolder) holder;
            MenuItem menuItem = (MenuItem) consolidatedList.get(position);

            itemViewHolder.itemName.setText(menuItem.getName());
            itemViewHolder.itemDescription.setText(menuItem.getDescription());
            itemViewHolder.itemPrice.setText(String.format("₹%.2f", menuItem.getPrice()));

            String imageBaseUrl = Constants.BASE_URL.replace("api/", "");
            String imageUrl = imageBaseUrl + menuItem.getImg();

            Glide.with(context)
                    .load(imageUrl)
                    .placeholder(R.drawable.app_logo)
                    .error(R.drawable.app_logo)
                    .into(itemViewHolder.itemImage);
        }
    }

    @Override
    public int getItemCount() {
        return consolidatedList.size();
    }

    // ViewHolder for the Category Header
    public static class CategoryViewHolder extends RecyclerView.ViewHolder {
        TextView categoryName;
        public CategoryViewHolder(@NonNull View itemView) {
            super(itemView);
            categoryName = itemView.findViewById(R.id.category_name_text_view);
        }
    }

    // ViewHolder for the Menu Item
    public static class ItemViewHolder extends RecyclerView.ViewHolder {
        TextView itemName, itemDescription, itemPrice;
        ImageView itemImage;
        public ItemViewHolder(@NonNull View itemView) {
            super(itemView);
            itemName = itemView.findViewById(R.id.item_name_text_view);
            itemDescription = itemView.findViewById(R.id.item_description_text_view);
            itemPrice = itemView.findViewById(R.id.item_price_text_view);
            itemImage = itemView.findViewById(R.id.item_image_view);
        }
    }
}
