// models/Notification.java
package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;

public class Notification {
    private int id;
    @SerializedName("order_id")
    private int orderId;
    private String title;
    private String message;
    @SerializedName("is_read")
    private int isRead;
    @SerializedName("created_at")
    private String createdAt;

    // Getters
    public int getId() { return id; }
    public int getOrderId() { return orderId; }
    public String getTitle() { return title; }
    public String getMessage() { return message; }
    public boolean isRead() { return isRead == 1; }
    public String getCreatedAt() { return createdAt; }
}