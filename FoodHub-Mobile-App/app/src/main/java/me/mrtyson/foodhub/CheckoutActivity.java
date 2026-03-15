package me.mrtyson.foodhub;

import android.content.DialogInterface;
import android.content.Intent;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.MenuItem;
import android.view.View;
import android.widget.Button;
import android.widget.LinearLayout;
import android.widget.RadioGroup;
import android.widget.TextView;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.appcompat.app.AlertDialog;
import androidx.appcompat.app.AppCompatActivity;
import androidx.appcompat.widget.Toolbar;

import com.google.android.material.textfield.TextInputEditText;
import com.google.android.material.textfield.TextInputLayout;

import java.util.ArrayList;
import java.util.List;

import me.mrtyson.foodhub.models.CartItem;
import me.mrtyson.foodhub.models.LoginResponse;
import me.mrtyson.foodhub.models.OrderItemRequest;
import me.mrtyson.foodhub.models.OrderRequest;
import me.mrtyson.foodhub.models.UserProfile;
import me.mrtyson.foodhub.network.ApiService;
import me.mrtyson.foodhub.network.RetrofitClient;
import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class CheckoutActivity extends AppCompatActivity {

    private SessionManager sessionManager;
    private CartManager cartManager;
    private ApiService apiService;

    private TextView deliveryAddressTextView, editAddressButton;
    private LinearLayout orderItemsContainer;
    private TextView grandTotalPriceText;
    private RadioGroup paymentMethodRadioGroup;
    private TextInputLayout eWalletAmountInputLayout;
    private TextInputEditText eWalletAmountEditText;
    private Button placeOrderButton;

    private String selectedPaymentMethod = "cash"; // Default

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_checkout);

        Toolbar toolbar = findViewById(R.id.toolbar_checkout);
        setSupportActionBar(toolbar);
        if (getSupportActionBar() != null) {
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
        }

        sessionManager = new SessionManager(this);
        cartManager = CartManager.getInstance(this);
        apiService = RetrofitClient.getClient().create(ApiService.class);

        // Initialize Views
        deliveryAddressTextView = findViewById(R.id.delivery_address_text_view);
        editAddressButton = findViewById(R.id.edit_address_button);
        orderItemsContainer = findViewById(R.id.order_items_container);
        grandTotalPriceText = findViewById(R.id.grand_total_price_text);
        paymentMethodRadioGroup = findViewById(R.id.payment_method_radio_group);
        eWalletAmountInputLayout = findViewById(R.id.e_wallet_amount_input_layout);
        eWalletAmountEditText = findViewById(R.id.e_wallet_amount_edit_text);
        placeOrderButton = findViewById(R.id.place_order_button);

        populateData();
        setupListeners();
    }

    private void populateData() {
        // Set Delivery Address
        UserProfile profile = sessionManager.getUserDetails().getProfile();
        if (profile != null) {
            deliveryAddressTextView.setText(profile.getAddress());
        }

        // Set Order Summary Items
        orderItemsContainer.removeAllViews(); // Clear previous items
        LayoutInflater inflater = LayoutInflater.from(this);
        List<CartItem> items = cartManager.getCartItems();
        for (int i = 0; i < items.size(); i++) {
            CartItem item = items.get(i);
            View itemView = inflater.inflate(R.layout.item_order_summary, orderItemsContainer, false);

            TextView serialNumber = itemView.findViewById(R.id.item_serial_number);
            TextView nameAndQuantity = itemView.findViewById(R.id.item_name_and_quantity);
            TextView totalPrice = itemView.findViewById(R.id.item_total_price);

            serialNumber.setText((i + 1) + ".");
            nameAndQuantity.setText(String.format("%s (x%d)", item.getMenuItem().getName(), item.getQuantity()));
            totalPrice.setText(String.format("₹%.2f", item.getMenuItem().getPrice() * item.getQuantity()));

            orderItemsContainer.addView(itemView);

            // Add a separator line
            if (i < items.size() - 1) {
                View separator = new View(this);
                LinearLayout.LayoutParams params = new LinearLayout.LayoutParams(
                        LinearLayout.LayoutParams.MATCH_PARENT,
                        1 // height in pixels
                );
                params.setMargins(0, 8, 0, 8);
                separator.setLayoutParams(params);
                separator.setBackgroundColor(0xFFE0E0E0); // A light gray color
                orderItemsContainer.addView(separator);
            }
        }

        // Set Bill Details
        double grandTotal = cartManager.getTotalPrice();
        grandTotalPriceText.setText(String.format("₹%.2f", grandTotal));
    }

    private void setupListeners() {
        paymentMethodRadioGroup.setOnCheckedChangeListener((group, checkedId) -> {
            if (checkedId == R.id.radio_cash_on_delivery) {
                selectedPaymentMethod = "cash";
                eWalletAmountInputLayout.setVisibility(View.GONE);
            } else if (checkedId == R.id.radio_e_wallet) {
                selectedPaymentMethod = "wallet";
                eWalletAmountInputLayout.setVisibility(View.VISIBLE);
            }
        });

        editAddressButton.setOnClickListener(v -> showEditAddressDialog());

        placeOrderButton.setOnClickListener(v -> showPlaceOrderConfirmationDialog());
    }

    private void showPlaceOrderConfirmationDialog() {
        new AlertDialog.Builder(this)
                .setTitle("Confirm Order")
                .setMessage("Are you sure you want to place this order?")
                .setPositiveButton("Yes, Place Order", (dialog, which) -> {
                    placeOrder();
                })
                .setNegativeButton("Cancel", null)
                .show();
    }

    private void showEditAddressDialog() {
        AlertDialog.Builder builder = new AlertDialog.Builder(this);
        LayoutInflater inflater = this.getLayoutInflater();
        View dialogView = inflater.inflate(R.layout.dialog_edit_address, null);
        final TextInputEditText newAddressEditText = dialogView.findViewById(R.id.edit_text_new_address);

        newAddressEditText.setText(deliveryAddressTextView.getText().toString());

        builder.setView(dialogView)
                .setPositiveButton("Save", (dialog, id) -> {
                    String newAddress = newAddressEditText.getText().toString().trim();
                    if (!newAddress.isEmpty()) {
                        deliveryAddressTextView.setText(newAddress);
                        Toast.makeText(CheckoutActivity.this, "Address updated for this order.", Toast.LENGTH_SHORT).show();
                    } else {
                        Toast.makeText(CheckoutActivity.this, "Address cannot be empty.", Toast.LENGTH_SHORT).show();
                    }
                })
                .setNegativeButton("Cancel", (dialog, id) -> dialog.cancel());

        AlertDialog dialog = builder.create();
        dialog.show();
    }

    private void placeOrder() {
        double grandTotal = cartManager.getTotalPrice();

        if (selectedPaymentMethod.equals("wallet")) {
            String amountEntered = eWalletAmountEditText.getText().toString();
            if (amountEntered.isEmpty()) {
                Toast.makeText(this, "Please enter the payment amount.", Toast.LENGTH_SHORT).show();
                return;
            }
            double amount = Double.parseDouble(amountEntered);
            if (amount != grandTotal) {
                Toast.makeText(this, "Payment amount does not match the total.", Toast.LENGTH_SHORT).show();
                return;
            }
        }

        int customerId = sessionManager.getUserDetails().getProfile().getId();
        int restaurantId = cartManager.getRestaurantId();
        String address = deliveryAddressTextView.getText().toString();

        List<OrderItemRequest> orderItems = new ArrayList<>();
        for (CartItem cartItem : cartManager.getCartItems()) {
            orderItems.add(new OrderItemRequest(cartItem.getMenuItem().getId(), cartItem.getQuantity()));
        }

        OrderRequest orderRequest = new OrderRequest(customerId, restaurantId, address, selectedPaymentMethod, orderItems);

        Call<LoginResponse> call = apiService.createOrder(orderRequest);
        call.enqueue(new Callback<LoginResponse>() {
            @Override
            public void onResponse(Call<LoginResponse> call, Response<LoginResponse> response) {
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    Toast.makeText(CheckoutActivity.this, "Order Placed Successfully!", Toast.LENGTH_LONG).show();
                    cartManager.clearCart();
                    Intent intent = new Intent(CheckoutActivity.this, MainActivity.class);
                    intent.addFlags(Intent.FLAG_ACTIVITY_CLEAR_TOP | Intent.FLAG_ACTIVITY_NEW_TASK);
                    startActivity(intent);
                    finish();
                } else {
                    Toast.makeText(CheckoutActivity.this, "Failed to place order. Please try again.", Toast.LENGTH_SHORT).show();
                }
            }

            @Override
            public void onFailure(Call<LoginResponse> call, Throwable t) {
                Toast.makeText(CheckoutActivity.this, "Network error. Please check your connection.", Toast.LENGTH_SHORT).show();
            }
        });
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
