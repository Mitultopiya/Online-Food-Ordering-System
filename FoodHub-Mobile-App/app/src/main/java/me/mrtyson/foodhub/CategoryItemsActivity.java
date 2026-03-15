package me.mrtyson.foodhub;

import android.os.Bundle;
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
import me.mrtyson.foodhub.models.FeaturedItemsResponse;
import me.mrtyson.foodhub.network.ApiService;
import me.mrtyson.foodhub.network.RetrofitClient;
import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class CategoryItemsActivity extends AppCompatActivity {

    public static final String EXTRA_CATEGORY_NAME = "CATEGORY_NAME";

    private RecyclerView recyclerView;
    private MenuItemAdapter adapter;
    private List<me.mrtyson.foodhub.models.MenuItem> itemList = new ArrayList<>();
    private ProgressBar progressBar;
    private ApiService apiService;
    private CartManager cartManager;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_category_items);

        Toolbar toolbar = findViewById(R.id.toolbar_category_items);
        setSupportActionBar(toolbar);

        String categoryName = getIntent().getStringExtra(EXTRA_CATEGORY_NAME);

        if (getSupportActionBar() != null) {
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
            getSupportActionBar().setTitle(categoryName);
        }

        recyclerView = findViewById(R.id.category_items_recycler_view);
        progressBar = findViewById(R.id.category_items_progress_bar);
        apiService = RetrofitClient.getClient().create(ApiService.class);
        cartManager = CartManager.getInstance(this);

        setupRecyclerView();
        fetchItems(categoryName);
    }

    private void setupRecyclerView() {
        adapter = new MenuItemAdapter(this, itemList, this::showMenuItemDetailDialog);
        recyclerView.setLayoutManager(new GridLayoutManager(this, 2));
        recyclerView.setAdapter(adapter);
    }

    private void fetchItems(String categoryName) {
        progressBar.setVisibility(View.VISIBLE);
        apiService.getItemsByCategory(categoryName).enqueue(new Callback<FeaturedItemsResponse>() {
            @Override
            public void onResponse(Call<FeaturedItemsResponse> call, Response<FeaturedItemsResponse> response) {
                progressBar.setVisibility(View.GONE);
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    itemList.clear();
                    itemList.addAll(response.body().getData());
                    adapter.notifyDataSetChanged();
                } else {
                    Toast.makeText(CategoryItemsActivity.this, "Failed to load items.", Toast.LENGTH_SHORT).show();
                }
            }

            @Override
            public void onFailure(Call<FeaturedItemsResponse> call, Throwable t) {
                progressBar.setVisibility(View.GONE);
                Toast.makeText(CategoryItemsActivity.this, "Network error.", Toast.LENGTH_SHORT).show();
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
            boolean added = cartManager.addItemToCart(menuItem, quantity[0], menuItem.getRestaurantId());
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
                    cartManager.addItemToCart(menuItem, quantity, menuItem.getRestaurantId());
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
