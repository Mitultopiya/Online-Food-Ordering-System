// models/MenuData.java
package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;
import java.util.List;

public class MenuData {
    @SerializedName("restaurant_details")
    private Restaurant restaurantDetails;
    private List<MenuCategory> menu;

    // Getters
    public Restaurant getRestaurantDetails() { return restaurantDetails; }
    public List<MenuCategory> getMenu() { return menu; }
}