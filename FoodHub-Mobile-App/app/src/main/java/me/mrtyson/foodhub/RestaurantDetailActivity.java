package me.mrtyson.foodhub;

import android.content.DialogInterface;
import android.os.Bundle;
import android.util.Log;
import android.view.LayoutInflater;
import android.view.MenuItem;
import android.view.View;
import android.widget.Button;
import android.widget.ImageView;
import android.widget.ProgressBar;
import android.widget.TextView;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.appcompat.app.AlertDialog;
import androidx.appcompat.app.AppCompatActivity;
import androidx.appcompat.widget.Toolbar;
import androidx.recyclerview.widget.GridLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.bumptech.glide.Glide;

import java.util.ArrayList;
import java.util.List;

import me.mrtyson.foodhub.adapters.MenuItemAdapter;
import me.mrtyson.foodhub.models.MenuCategory;
import me.mrtyson.foodhub.models.MenuResponse;
import me.mrtyson.foodhub.network.ApiService;
import me.mrtyson.foodhub.network.RetrofitClient;
import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class RestaurantDetailActivity extends AppCompatActivity {

    public static final String EXTRA_RESTAURANT_ID = "RESTAURANT_ID";
    public static final String EXTRA_RESTAURANT_NAME = "RESTAURANT_NAME";

    private RecyclerView menuRecyclerView;
    private MenuItemAdapter menuItemAdapter;
    private List<me.mrtyson.foodhub.models.MenuItem> menuItemList = new ArrayList<>();
    private ProgressBar progressBar;
    private ApiService apiService;
    private int restaurantId;
    private CartManager cartManager;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_restaurant_detail);

        Toolbar toolbar = findViewById(R.id.toolbar_detail);
        setSupportActionBar(toolbar);

        restaurantId = getIntent().getIntExtra(EXTRA_RESTAURANT_ID, -1);
        String restaurantName = getIntent().getStringExtra(EXTRA_RESTAURANT_NAME);

        if (getSupportActionBar() != null) {
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
            getSupportActionBar().setTitle(restaurantName);
        }

        cartManager = CartManager.getInstance(getApplicationContext());
        menuRecyclerView = findViewById(R.id.menu_recycler_view);
        progressBar = findViewById(R.id.menu_progress_bar);
        apiService = RetrofitClient.getClient().create(ApiService.class);

        setupRecyclerView();
        fetchMenu();
    }

    private void setupRecyclerView() {
        MenuItemAdapter.OnItemClickListener listener = this::showMenuItemDetailDialog;
        menuItemAdapter = new MenuItemAdapter(this, menuItemList, listener);
        menuRecyclerView.setLayoutManager(new GridLayoutManager(this, 2));
        menuRecyclerView.setAdapter(menuItemAdapter);
    }

    private void fetchMenu() {
        if (restaurantId == -1) {
            Toast.makeText(this, "Invalid Restaurant ID.", Toast.LENGTH_SHORT).show();
            return;
        }

        progressBar.setVisibility(View.VISIBLE);
        Call<MenuResponse> call = apiService.getMenu(restaurantId);

        call.enqueue(new Callback<MenuResponse>() {
            @Override
            public void onResponse(Call<MenuResponse> call, Response<MenuResponse> response) {
                progressBar.setVisibility(View.GONE);
                if (response.isSuccessful() && response.body() != null) {
                    if ("success".equals(response.body().getStatus())) {
                        menuItemList.clear();
                        for (MenuCategory category : response.body().getData().getMenu()) {
                            menuItemList.addAll(category.getItems());
                        }
                        menuItemAdapter.notifyDataSetChanged();
                    } else {
                        Toast.makeText(RestaurantDetailActivity.this, "Failed to load menu.", Toast.LENGTH_SHORT).show();
                    }
                } else {
                    Toast.makeText(RestaurantDetailActivity.this, "An error occurred.", Toast.LENGTH_SHORT).show();
                }
            }

            @Override
            public void onFailure(Call<MenuResponse> call, Throwable t) {
                progressBar.setVisibility(View.GONE);
                Log.e("RestaurantDetail", "API Call Failed: " + t.getMessage());
                Toast.makeText(RestaurantDetailActivity.this, "Network error.", Toast.LENGTH_SHORT).show();
            }
        });
    }

    private void showMenuItemDetailDialog(me.mrtyson.foodhub.models.MenuItem menuItem) {
        AlertDialog.Builder builder = new AlertDialog.Builder(this);
        LayoutInflater inflater = this.getLayoutInflater();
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
        Glide.with(this).load(imageUrl).into(itemImage);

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
            boolean added = cartManager.addItemToCart(menuItem, quantity[0], restaurantId);
            if (added) {
                Toast.makeText(this, "Added to cart", Toast.LENGTH_SHORT).show();
                dialog.dismiss();
            } else {
                showClearCartDialog(menuItem, quantity[0], dialog);
            }
        });

        dialog.show();
    }

    private void showClearCartDialog(me.mrtyson.foodhub.models.MenuItem menuItem, int quantity, AlertDialog currentDialog) {
        new AlertDialog.Builder(this)
                .setTitle("Start New Order?")
                .setMessage("You have items from another restaurant in your cart. Would you like to clear the cart and start a new order?")
                .setPositiveButton("Yes", (dialog, which) -> {
                    cartManager.clearCart();
                    cartManager.addItemToCart(menuItem, quantity, restaurantId);
                    Toast.makeText(this, "New order started and item added.", Toast.LENGTH_SHORT).show();
                    currentDialog.dismiss();
                })
                .setNegativeButton("No", (dialog, which) -> dialog.dismiss())
                .show();
    }

    @Override
    public boolean onOptionsItemSelected(@NonNull MenuItem item) {
        if (item.getItemId() == android.R.id.home) {
            onBackPressed();
            return true;
        }
        return super.onOptionsItemSelected(item);
    }
}
