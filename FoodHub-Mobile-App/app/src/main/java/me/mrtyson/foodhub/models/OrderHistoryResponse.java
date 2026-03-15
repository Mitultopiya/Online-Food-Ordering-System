// models/OrderHistoryResponse.java
package me.mrtyson.foodhub.models;

import java.util.List;

public class OrderHistoryResponse {
    private String status;
    private int count;
    private List<Order> data;

    // Getters
    public String getStatus() { return status; }
    public int getCount() { return count; }
    public List<Order> getData() { return data; }
}
