package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;
import java.util.List;

public class OrderDetail {
    @SerializedName("order_id")
    private int orderId;
    @SerializedName("order_status")
    private String orderStatus;
    @SerializedName("order_date_time")
    private String orderDateTime;
    @SerializedName("restaurant_name")
    private String restaurantName;
    @SerializedName("total_amount")
    private double totalAmount;
    @SerializedName("payment_method")
    private String paymentMethod;
    @SerializedName("payment_status")
    private String paymentStatus;
    @SerializedName("cancel_remark")
    private String cancelRemark;
    private List<OrderItemDetail> items;

    // Getters
    public int getOrderId() { return orderId; }
    public String getOrderStatus() { return orderStatus; }
    public String getOrderDateTime() { return orderDateTime; }
    public String getRestaurantName() { return restaurantName; }
    public double getTotalAmount() { return totalAmount; }
    public String getPaymentMethod() { return paymentMethod; }
    public String getPaymentStatus() { return paymentStatus; }
    public String getCancelRemark() { return cancelRemark; }
    public List<OrderItemDetail> getItems() { return items; }
}
