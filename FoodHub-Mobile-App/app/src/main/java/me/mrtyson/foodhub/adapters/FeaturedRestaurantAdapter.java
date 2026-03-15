package me.mrtyson.foodhub.adapters;

import android.content.Context;
import android.content.Intent;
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
import me.mrtyson.foodhub.RestaurantDetailActivity;
import me.mrtyson.foodhub.models.Restaurant;

public class FeaturedRestaurantAdapter extends RecyclerView.Adapter<FeaturedRestaurantAdapter.FeaturedViewHolder> {

    private Context context;
    private List<Restaurant> restaurantList;

    public FeaturedRestaurantAdapter(Context context, List<Restaurant> restaurantList) {
        this.context = context;
        this.restaurantList = restaurantList;
    }

    @NonNull
    @Override
    public FeaturedViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.item_restaurant_featured, parent, false);
        return new FeaturedViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull FeaturedViewHolder holder, int position) {
        Restaurant restaurant = restaurantList.get(position);

        holder.name.setText(restaurant.getName());
        holder.location.setText(restaurant.getLocation());

        String imageBaseUrl = Constants.BASE_URL.replace("api/", "");
        String imageUrl = imageBaseUrl + restaurant.getLogo();

        Glide.with(context)
                .load(imageUrl)
                .placeholder(R.drawable.app_logo)
                .into(holder.image);

        holder.itemView.setOnClickListener(v -> {
            Intent intent = new Intent(context, RestaurantDetailActivity.class);
            // *** FIX: Corrected the typo in the constant name ***
            intent.putExtra(RestaurantDetailActivity.EXTRA_RESTAURANT_ID, restaurant.getId());
            intent.putExtra(RestaurantDetailActivity.EXTRA_RESTAURANT_NAME, restaurant.getName());
            context.startActivity(intent);
        });
    }

    @Override
    public int getItemCount() {
        return restaurantList.size();
    }

    public static class FeaturedViewHolder extends RecyclerView.ViewHolder {
        ImageView image;
        TextView name, location;

        public FeaturedViewHolder(@NonNull View itemView) {
            super(itemView);
            image = itemView.findViewById(R.id.featured_restaurant_image);
            name = itemView.findViewById(R.id.featured_restaurant_name);
            location = itemView.findViewById(R.id.featured_restaurant_location);
        }
    }
}
