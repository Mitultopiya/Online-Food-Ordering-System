// models/OrderRequest.java
package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;
import java.util.List;

public class OrderRequest {
    @SerializedName("customer_id")
    private int customerId;
    @SerializedName("restaurant_id")
    private int restaurantId;
    @SerializedName("delivery_address")
    private String deliveryAddress;
    @SerializedName("payment_method")
    private String paymentMethod;
    private List<OrderItemRequest> items;

    public OrderRequest(int customerId, int restaurantId, String deliveryAddress, String paymentMethod, List<OrderItemRequest> items) {
        this.customerId = customerId;
        this.restaurantId = restaurantId;
        this.deliveryAddress = deliveryAddress;
        this.paymentMethod = paymentMethod;
        this.items = items;
    }
}