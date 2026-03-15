// models/Order.java
package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;

public class Order {
    @SerializedName("order_id")
    private int orderId;

    @SerializedName("order_status")
    private String orderStatus;

    @SerializedName("order_date_time")
    private String orderDateTime;

    @SerializedName("restaurant_name")
    private String restaurantName;

    @SerializedName("restaurant_logo")
    private String restaurantLogo;

    @SerializedName("total_amount")
    private double totalAmount;

    @SerializedName("payment_method")
    private String paymentMethod;

    @SerializedName("payment_status")
    private String paymentStatus;

    // Getters
    public int getOrderId() { return orderId; }
    public String getOrderStatus() { return orderStatus; }
    public String getOrderDateTime() { return orderDateTime; }
    public String getRestaurantName() { return restaurantName; }
    public String getRestaurantLogo() { return restaurantLogo; }
    public double getTotalAmount() { return totalAmount; }
    public String getPaymentMethod() { return paymentMethod; }
    public String getPaymentStatus() { return paymentStatus; }
}