// models/OrderItemDetail.java
package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;

public class OrderItemDetail {
    private int quantity;
    @SerializedName("price_per_item")
    private double pricePerItem;
    private double amount;
    @SerializedName("item_name")
    private String itemName;

    // Getters
    public int getQuantity() { return quantity; }
    public double getPricePerItem() { return pricePerItem; }
    public double getAmount() { return amount; }
    public String getItemName() { return itemName; }
}
