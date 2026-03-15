package me.mrtyson.foodhub.fragments;

import android.content.Context;
import android.os.Bundle;
import android.os.Handler;
import android.os.Looper;
import android.text.Editable;
import android.text.TextWatcher;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.view.inputmethod.InputMethodManager;
import android.widget.Button;
import android.widget.EditText;
import android.widget.ImageView;
import android.widget.ProgressBar;
import android.widget.TextView;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.appcompat.app.AlertDialog;
import androidx.fragment.app.Fragment;
import androidx.recyclerview.widget.GridLayoutManager;
import androidx.recyclerview.widget.RecyclerView;

import com.bumptech.glide.Glide;
import com.google.android.material.chip.Chip;
import com.google.android.material.chip.ChipGroup;

import java.util.ArrayList;
import java.util.List;

import me.mrtyson.foodhub.CartManager;
import me.mrtyson.foodhub.Constants;
import me.mrtyson.foodhub.R;
import me.mrtyson.foodhub.adapters.MenuItemAdapter;
import me.mrtyson.foodhub.models.CategoryResponse;
import me.mrtyson.foodhub.models.FeaturedItemsResponse;
import me.mrtyson.foodhub.models.MenuItem;
import me.mrtyson.foodhub.network.ApiService;
import me.mrtyson.foodhub.network.RetrofitClient;
import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class BrowseFragment extends Fragment {

    private RecyclerView recyclerView;
    private MenuItemAdapter adapter;
    private List<MenuItem> fullItemList = new ArrayList<>();
    private List<MenuItem> filteredItemList = new ArrayList<>();
    private ProgressBar progressBar;
    private ChipGroup filterChipGroup;
    private EditText searchEditText;
    private ImageView clearSearchButton;
    private ApiService apiService;
    private CartManager cartManager;
    private BrowseFragmentListener listener;
    private Handler searchHandler = new Handler(Looper.getMainLooper());
    private Runnable searchRunnable;

    public interface BrowseFragmentListener {
        void onCartUpdatedFromBrowse();
    }

    @Override
    public void onAttach(@NonNull Context context) {
        super.onAttach(context);
        if (context instanceof BrowseFragmentListener) {
            listener = (BrowseFragmentListener) context;
        } else {
            throw new RuntimeException(context.toString() + " must implement BrowseFragmentListener");
        }
    }

    @Override
    public View onCreateView(LayoutInflater inflater, ViewGroup container,
                             Bundle savedInstanceState) {
        return inflater.inflate(R.layout.fragment_browse, container, false);
    }

    @Override
    public void onViewCreated(@NonNull View view, @Nullable Bundle savedInstanceState) {
        super.onViewCreated(view, savedInstanceState);

        recyclerView = view.findViewById(R.id.browse_items_recycler_view);
        progressBar = view.findViewById(R.id.browse_progress_bar);
        filterChipGroup = view.findViewById(R.id.category_filter_group);
        searchEditText = view.findViewById(R.id.search_edit_text);
        clearSearchButton = view.findViewById(R.id.clear_search_button);
        apiService = RetrofitClient.getClient().create(ApiService.class);
        cartManager = CartManager.getInstance(getContext());

        setupRecyclerView();
        setupSearch();
        fetchCategoriesAndItems();

        // Check for the argument to focus the search bar
        if (getArguments() != null && getArguments().getBoolean("focus_search", false)) {
            // *** FIX: Post the focus request to run after the layout is complete ***
            searchEditText.post(() -> {
                searchEditText.requestFocus();
                InputMethodManager imm = (InputMethodManager) getActivity().getSystemService(Context.INPUT_METHOD_SERVICE);
                imm.showSoftInput(searchEditText, InputMethodManager.SHOW_IMPLICIT);
            });
        }
    }

    private void setupRecyclerView() {
        adapter = new MenuItemAdapter(getContext(), filteredItemList, this::showMenuItemDetailDialog);
        recyclerView.setLayoutManager(new GridLayoutManager(getContext(), 2));
        recyclerView.setAdapter(adapter);
    }

    private void setupSearch() {
        clearSearchButton.setOnClickListener(v -> searchEditText.setText(""));
        searchEditText.addTextChangedListener(new TextWatcher() {
            @Override
            public void beforeTextChanged(CharSequence s, int start, int count, int after) {}

            @Override
            public void onTextChanged(CharSequence s, int start, int before, int count) {
                if (searchRunnable != null) {
                    searchHandler.removeCallbacks(searchRunnable);
                }
                clearSearchButton.setVisibility(s.length() > 0 ? View.VISIBLE : View.GONE);
            }

            @Override
            public void afterTextChanged(Editable s) {
                searchRunnable = () -> performSearch(s.toString());
                searchHandler.postDelayed(searchRunnable, 500); // 500ms debounce
            }
        });
    }

    private void performSearch(String query) {
        if (query.isEmpty()) {
            filterItems(getSelectedCategory());
            return;
        }
        progressBar.setVisibility(View.VISIBLE);
        apiService.searchItems(query).enqueue(new Callback<FeaturedItemsResponse>() {
            @Override
            public void onResponse(Call<FeaturedItemsResponse> call, Response<FeaturedItemsResponse> response) {
                progressBar.setVisibility(View.GONE);
                if (response.isSuccessful() && response.body() != null) {
                    filteredItemList.clear();
                    filteredItemList.addAll(response.body().getData());
                    adapter.notifyDataSetChanged();
                }
            }
            @Override
            public void onFailure(Call<FeaturedItemsResponse> call, Throwable t) {
                progressBar.setVisibility(View.GONE);
            }
        });
    }

    private void fetchCategoriesAndItems() {
        progressBar.setVisibility(View.VISIBLE);
        apiService.getFeaturedCategories().enqueue(new Callback<CategoryResponse>() {
            @Override
            public void onResponse(Call<CategoryResponse> call, Response<CategoryResponse> response) {
                if (isAdded() && getContext() != null) {
                    if (response.isSuccessful() && response.body() != null) {
                        setupFilterChips(response.body().getData());
                        fetchAllItems();
                    } else {
                        progressBar.setVisibility(View.GONE);
                        Toast.makeText(getContext(), "Failed to load categories.", Toast.LENGTH_SHORT).show();
                    }
                }
            }
            @Override
            public void onFailure(Call<CategoryResponse> call, Throwable t) {
                if (isAdded()) {
                    progressBar.setVisibility(View.GONE);
                }
            }
        });
    }

    private void setupFilterChips(List<String> categories) {
        filterChipGroup.removeAllViews();
        Chip allChip = createChip("All");
        allChip.setChecked(true);
        filterChipGroup.addView(allChip);

        for (String categoryName : categories) {
            filterChipGroup.addView(createChip(categoryName));
        }

        filterChipGroup.setOnCheckedChangeListener((group, checkedId) -> {
            Chip selectedChip = group.findViewById(checkedId);
            if (selectedChip != null) {
                filterItems(selectedChip.getText().toString());
            }
        });
    }

    private Chip createChip(String text) {
        Chip chip = new Chip(getContext());
        chip.setText(text);
        chip.setCheckable(true);
        return chip;
    }

    private void fetchAllItems() {
        apiService.getAllMenuItems().enqueue(new Callback<FeaturedItemsResponse>() {
            @Override
            public void onResponse(Call<FeaturedItemsResponse> call, Response<FeaturedItemsResponse> response) {
                if (isAdded()) {
                    progressBar.setVisibility(View.GONE);
                    if (response.isSuccessful() && response.body() != null) {
                        fullItemList.clear();
                        fullItemList.addAll(response.body().getData());
                        filterItems("All");
                    } else {
                        Toast.makeText(getContext(), "Failed to load menu items.", Toast.LENGTH_SHORT).show();
                    }
                }
            }
            @Override
            public void onFailure(Call<FeaturedItemsResponse> call, Throwable t) {
                if (isAdded()) {
                    progressBar.setVisibility(View.GONE);
                }
            }
        });
    }

    private void filterItems(String category) {
        filteredItemList.clear();
        if ("All".equalsIgnoreCase(category)) {
            filteredItemList.addAll(fullItemList);
        } else {
            for (MenuItem item : fullItemList) {
                if (item.getCategoryName().equalsIgnoreCase(category)) {
                    filteredItemList.add(item);
                }
            }
        }
        adapter.notifyDataSetChanged();
    }

    private String getSelectedCategory() {
        Chip selectedChip = filterChipGroup.findViewById(filterChipGroup.getCheckedChipId());
        return selectedChip != null ? selectedChip.getText().toString() : "All";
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
                    listener.onCartUpdatedFromBrowse();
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
                        listener.onCartUpdatedFromBrowse();
                    }
                    currentDialog.dismiss();
                })
                .setNegativeButton("No", (dialog, which) -> dialog.dismiss())
                .show();
    }
}
