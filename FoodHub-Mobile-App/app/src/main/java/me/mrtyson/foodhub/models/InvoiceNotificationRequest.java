package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;

public class InvoiceNotificationRequest {
    @SerializedName("customer_id")
    private int customerId;
    @SerializedName("order_id")
    private int orderId;

    public InvoiceNotificationRequest(int customerId, int orderId) {
        this.customerId = customerId;
        this.orderId = orderId;
    }
}
