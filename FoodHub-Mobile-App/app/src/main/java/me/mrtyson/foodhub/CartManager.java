package me.mrtyson.foodhub;

import android.content.Context;
import android.content.SharedPreferences;

import com.google.gson.Gson;
import com.google.gson.reflect.TypeToken;

import java.lang.reflect.Type;
import java.util.ArrayList;
import java.util.List;

import me.mrtyson.foodhub.models.CartItem;
import me.mrtyson.foodhub.models.MenuItem;

public class CartManager {

    private static CartManager instance;
    private List<CartItem> cartItems;
    private int restaurantId = -1; // To store the ID of the restaurant for the current cart

    private static final String PREF_NAME = "CartPrefs";
    private static final String KEY_CART_ITEMS = "cart_items";
    private static final String KEY_RESTAURANT_ID = "restaurant_id";
    private SharedPreferences sharedPreferences;
    private Gson gson;

    private CartManager(Context context) {
        sharedPreferences = context.getSharedPreferences(PREF_NAME, Context.MODE_PRIVATE);
        gson = new Gson();
        loadCart();
    }

    public static synchronized CartManager getInstance(Context context) {
        if (instance == null) {
            instance = new CartManager(context.getApplicationContext());
        }
        return instance;
    }

    /**
     * Adds an item to the cart.
     * @param menuItem The menu item to add.
     * @param quantity The quantity to add.
     * @param currentRestaurantId The ID of the restaurant from which the item is being added.
     * @return true if item was added successfully, false if it belongs to a different restaurant.
     */
    public boolean addItemToCart(MenuItem menuItem, int quantity, int currentRestaurantId) {
        // If the cart is empty, set the restaurant ID
        if (cartItems.isEmpty()) {
            this.restaurantId = currentRestaurantId;
        } else if (this.restaurantId != currentRestaurantId) {
            // If the item is from a different restaurant, reject it.
            return false;
        }

        for (CartItem item : cartItems) {
            if (item.getMenuItem().getId() == menuItem.getId()) {
                item.setQuantity(item.getQuantity() + quantity);
                saveCart();
                return true;
            }
        }
        cartItems.add(new CartItem(menuItem, quantity));
        saveCart();
        return true;
    }

    public void removeItem(CartItem cartItem) {
        cartItems.remove(cartItem);
        // If the cart becomes empty, reset the restaurant ID
        if (cartItems.isEmpty()) {
            this.restaurantId = -1;
        }
        saveCart();
    }

    public void updateItem(CartItem cartItem) {
        // This method is just to trigger a save when quantity is changed in the adapter
        saveCart();
    }

    public List<CartItem> getCartItems() {
        return cartItems;
    }

    public int getRestaurantId() {
        return restaurantId;
    }

    public double getTotalPrice() {
        double total = 0;
        for (CartItem item : cartItems) {
            total += item.getMenuItem().getPrice() * item.getQuantity();
        }
        return total;
    }

    public void clearCart() {
        cartItems.clear();
        this.restaurantId = -1; // Reset restaurant ID
        saveCart();
    }

    public int getCartItemCount() {
        int count = 0;
        for (CartItem item : cartItems) {
            count += item.getQuantity();
        }
        return count;
    }

    private void saveCart() {
        SharedPreferences.Editor editor = sharedPreferences.edit();
        String json = gson.toJson(cartItems);
        editor.putString(KEY_CART_ITEMS, json);
        editor.putInt(KEY_RESTAURANT_ID, restaurantId);
        editor.apply();
    }

    private void loadCart() {
        String json = sharedPreferences.getString(KEY_CART_ITEMS, null);
        Type type = new TypeToken<ArrayList<CartItem>>() {}.getType();
        cartItems = gson.fromJson(json, type);
        restaurantId = sharedPreferences.getInt(KEY_RESTAURANT_ID, -1);

        if (cartItems == null) {
            cartItems = new ArrayList<>();
        }
    }
}
