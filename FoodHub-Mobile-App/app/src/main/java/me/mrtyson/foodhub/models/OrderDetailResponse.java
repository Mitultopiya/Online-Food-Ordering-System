// models/OrderDetailResponse.java
package me.mrtyson.foodhub.models;

public class OrderDetailResponse {
    private String status;
    private OrderDetail data;
    public String getStatus() { return status; }
    public OrderDetail getData() { return data; }
}