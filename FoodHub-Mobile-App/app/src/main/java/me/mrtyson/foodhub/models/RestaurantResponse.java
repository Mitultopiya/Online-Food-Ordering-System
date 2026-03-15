package me.mrtyson.foodhub.models;

import java.util.List;

public class RestaurantResponse {
    private String status;
    private int count;
    private List<Restaurant> data;

    // Getters
    public String getStatus() {
        return status;
    }

    public int getCount() {
        return count;
    }

    public List<Restaurant> getData() {
        return data;
    }
}
