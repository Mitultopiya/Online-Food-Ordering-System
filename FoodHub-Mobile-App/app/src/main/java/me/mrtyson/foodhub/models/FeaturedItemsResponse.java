// models/FeaturedItemsResponse.java
package me.mrtyson.foodhub.models;

import java.util.List;

public class FeaturedItemsResponse {
    private String status;
    private List<MenuItem> data;

    // Getters
    public String getStatus() { return status; }
    public List<MenuItem> getData() { return data; }
}