package me.mrtyson.foodhub.fragments;

import android.content.Context;
import android.content.Intent;
import android.os.Bundle;
import android.util.Log;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.Button;
import android.widget.ImageView;
import android.widget.ProgressBar;
import android.widget.TextView;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.appcompat.app.AlertDialog;
import androidx.cardview.widget.CardView;
import androidx.fragment.app.Fragment;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.bumptech.glide.Glide;

import java.util.ArrayList;
import java.util.List;

import me.mrtyson.foodhub.CartManager;
import me.mrtyson.foodhub.CategoryItemsActivity;
import me.mrtyson.foodhub.Constants;
import me.mrtyson.foodhub.R;
import me.mrtyson.foodhub.adapters.CategoryAdapter;
import me.mrtyson.foodhub.adapters.FeaturedItemAdapter;
import me.mrtyson.foodhub.adapters.FeaturedRestaurantAdapter;
import me.mrtyson.foodhub.models.CategoryResponse;
import me.mrtyson.foodhub.models.FeaturedItemsResponse;
import me.mrtyson.foodhub.models.MenuItem;
import me.mrtyson.foodhub.models.Restaurant;
import me.mrtyson.foodhub.models.RestaurantResponse;
import me.mrtyson.foodhub.network.ApiService;
import me.mrtyson.foodhub.network.RetrofitClient;
import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class HomeFragment extends Fragment implements FeaturedItemAdapter.OnItemClickListener, CategoryAdapter.OnCategoryClickListener {

    private RecyclerView featuredRestaurantsRecyclerView;
    private FeaturedRestaurantAdapter featuredRestaurantAdapter;
    private List<Restaurant> featuredRestaurantList = new ArrayList<>();

    private RecyclerView featuredItemsRecyclerView;
    private FeaturedItemAdapter featuredItemAdapter;
    private List<MenuItem> featuredItemList = new ArrayList<>();

    private RecyclerView categoriesRecyclerView;
    private CategoryAdapter categoryAdapter;
    private List<String> categoryList = new ArrayList<>();

    private ProgressBar progressBar;
    private CardView searchBarCardView;
    private ApiService apiService;
    private CartManager cartManager;
    private HomeFragmentListener listener;

    public interface HomeFragmentListener {
        void onCartUpdatedFromHome();
        void onSearchBoxClicked();
    }

    @Override
    public void onAttach(@NonNull Context context) {
        super.onAttach(context);
        if (context instanceof HomeFragmentListener) {
            listener = (HomeFragmentListener) context;
        } else {
            throw new RuntimeException(context.toString() + " must implement HomeFragmentListener");
        }
    }

    @Override
    public View onCreateView(LayoutInflater inflater, ViewGroup container,
                             Bundle savedInstanceState) {
        return inflater.inflate(R.layout.fragment_home, container, false);
    }

    @Override
    public void onViewCreated(@NonNull View view, @Nullable Bundle savedInstanceState) {
        super.onViewCreated(view, savedInstanceState);

        // Initialize views
        featuredRestaurantsRecyclerView = view.findViewById(R.id.featured_restaurants_recycler_view);
        featuredItemsRecyclerView = view.findViewById(R.id.featured_items_recycler_view);
        categoriesRecyclerView = view.findViewById(R.id.categories_recycler_view);
        progressBar = view.findViewById(R.id.progress_bar);
        searchBarCardView = view.findViewById(R.id.search_bar_card_view);

        // Initialize ApiService and CartManager
        apiService = RetrofitClient.getClient().create(ApiService.class);
        cartManager = CartManager.getInstance(getContext());

        // Setup RecyclerViews
        setupRecyclerViews();

        // Setup Search Bar Click
        searchBarCardView.setOnClickListener(v -> {
            if (listener != null) {
                listener.onSearchBoxClicked();
            }
        });

        // Fetch all data for the home screen
        fetchAllHomeData();
    }

    private void setupRecyclerViews() {
        // Setup for featured restaurants
        featuredRestaurantAdapter = new FeaturedRestaurantAdapter(getContext(), featuredRestaurantList);
        featuredRestaurantsRecyclerView.setLayoutManager(new LinearLayoutManager(getContext(), LinearLayoutManager.HORIZONTAL, false));
        featuredRestaurantsRecyclerView.setAdapter(featuredRestaurantAdapter);

        // Setup for featured items
        featuredItemAdapter = new FeaturedItemAdapter(getContext(), featuredItemList, this);
        featuredItemsRecyclerView.setLayoutManager(new LinearLayoutManager(getContext(), LinearLayoutManager.HORIZONTAL, false));
        featuredItemsRecyclerView.setAdapter(featuredItemAdapter);

        // Setup for categories
        categoryAdapter = new CategoryAdapter(getContext(), categoryList, this);
        categoriesRecyclerView.setLayoutManager(new LinearLayoutManager(getContext(), LinearLayoutManager.HORIZONTAL, false));
        categoriesRecyclerView.setAdapter(categoryAdapter);
    }

    private void fetchAllHomeData() {
        progressBar.setVisibility(View.VISIBLE);
        fetchFeaturedRestaurants();
        fetchFeaturedItems();
        fetchFeaturedCategories();
    }

    private void fetchFeaturedRestaurants() {
        apiService.getAllRestaurants().enqueue(new Callback<RestaurantResponse>() {
            @Override
            public void onResponse(Call<RestaurantResponse> call, Response<RestaurantResponse> response) {
                progressBar.setVisibility(View.GONE);
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    featuredRestaurantList.clear();
                    featuredRestaurantList.addAll(response.body().getData());
                    featuredRestaurantAdapter.notifyDataSetChanged();
                }
            }
            @Override
            public void onFailure(Call<RestaurantResponse> call, Throwable t) {
                progressBar.setVisibility(View.GONE);
                Log.e("HomeFragment", "Restaurants API Failed: " + t.getMessage());
            }
        });
    }

    private void fetchFeaturedItems() {
        apiService.getFeaturedItems().enqueue(new Callback<FeaturedItemsResponse>() {
            @Override
            public void onResponse(Call<FeaturedItemsResponse> call, Response<FeaturedItemsResponse> response) {
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    featuredItemList.clear();
                    featuredItemList.addAll(response.body().getData());
                    featuredItemAdapter.notifyDataSetChanged();
                }
            }
            @Override
            public void onFailure(Call<FeaturedItemsResponse> call, Throwable t) {
                Log.e("HomeFragment", "Items API Failed: " + t.getMessage());
            }
        });
    }

    private void fetchFeaturedCategories() {
        apiService.getFeaturedCategories().enqueue(new Callback<CategoryResponse>() {
            @Override
            public void onResponse(Call<CategoryResponse> call, Response<CategoryResponse> response) {
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    categoryList.clear();
                    categoryList.addAll(response.body().getData());
                    categoryAdapter.notifyDataSetChanged();
                }
            }
            @Override
            public void onFailure(Call<CategoryResponse> call, Throwable t) {
                Log.e("HomeFragment", "Categories API Failed: " + t.getMessage());
            }
        });
    }

    @Override
    public void onItemClick(MenuItem menuItem) {
        showMenuItemDetailDialog(menuItem);
    }

    @Override
    public void onCategoryClick(String categoryName) {
        Intent intent = new Intent(getActivity(), CategoryItemsActivity.class);
        intent.putExtra(CategoryItemsActivity.EXTRA_CATEGORY_NAME, categoryName);
        startActivity(intent);
    }

    private void showMenuItemDetailDialog(MenuItem menuItem) {
        AlertDialog.Builder builder = new AlertDialog.Builder(getContext());
        LayoutInflater inflater = requireActivity().getLayoutInflater();
        View dialogView = inflater.inflate(R.layout.dialog_menu_item_detail, null);
        builder.setView(dialogView);

        ImageView itemImage = dialogView.findViewById(R.id.dialog_item_image);
        TextView itemName = dialogView.findViewById(R.id.dialog_item_name);
        TextView itemDescription = dialogView.findViewById(R.id.dialog_item_description);
        TextView itemPrice = dialogView.findViewById(R.id.dialog_item_price);
        Button decreaseButton = dialogView.findViewById(R.id.button_decrease_quantity);
        Button increaseButton = dialogView.findViewById(R.id.button_increase_quantity);
        TextView quantityText = dialogView.findViewById(R.id.text_view_quantity);
        Button addToCartButton = dialogView.findViewById(R.id.button_add_to_cart);

        itemName.setText(menuItem.getName());
        itemDescription.setText(menuItem.getDescription());
        itemPrice.setText(String.format("₹%.2f", menuItem.getPrice()));

        String imageBaseUrl = Constants.BASE_URL.replace("api/", "");
        String imageUrl = imageBaseUrl + menuItem.getImg();
        Glide.with(getContext()).load(imageUrl).into(itemImage);

        AlertDialog dialog = builder.create();

        final int[] quantity = {1};
        decreaseButton.setOnClickListener(v -> {
            if (quantity[0] > 1) {
                quantity[0]--;
                quantityText.setText(String.valueOf(quantity[0]));
            }
        });

        increaseButton.setOnClickListener(v -> {
            quantity[0]++;
            quantityText.setText(String.valueOf(quantity[0]));
        });

        addToCartButton.setOnClickListener(v -> {
            boolean added = cartManager.addItemToCart(menuItem, quantity[0], menuItem.getRestaurantId());
            if (added) {
                Toast.makeText(getContext(), "Added to cart", Toast.LENGTH_SHORT).show();
                if (listener != null) {
                    listener.onCartUpdatedFromHome();
                }
                dialog.dismiss();
            } else {
                showClearCartDialog(menuItem, quantity[0], dialog);
            }
        });

        dialog.show();
    }

    private void showClearCartDialog(MenuItem menuItem, int quantity, AlertDialog currentDialog) {
        new AlertDialog.Builder(getContext())
                .setTitle("Start New Order?")
                .setMessage("You have items from another restaurant in your cart. Would you like to clear the cart and start a new order?")
                .setPositiveButton("Yes", (dialog, which) -> {
                    cartManager.clearCart();
                    cartManager.addItemToCart(menuItem, quantity, menuItem.getRestaurantId());
                    Toast.makeText(getContext(), "New order started and item added.", Toast.LENGTH_SHORT).show();
                    if (listener != null) {
                        listener.onCartUpdatedFromHome();
                    }
                    currentDialog.dismiss();
                })
                .setNegativeButton("No", (dialog, which) -> dialog.dismiss())
                .show();
    }
}
