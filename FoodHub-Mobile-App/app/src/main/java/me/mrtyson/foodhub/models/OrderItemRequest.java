// models/OrderItemRequest.java
package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;

public class OrderItemRequest {
    @SerializedName("menu_item_id")
    private int menuItemId;
    private int quantity;

    public OrderItemRequest(int menuItemId, int quantity) {
        this.menuItemId = menuItemId;
        this.quantity = quantity;
    }
}
