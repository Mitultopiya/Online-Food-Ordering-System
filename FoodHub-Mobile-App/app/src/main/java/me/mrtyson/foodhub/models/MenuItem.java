package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;

public class MenuItem {
    private int id;
    private String name;
    private String description;
    private double price;
    private String img;
    @SerializedName("is_available")
    private int isAvailable;
    @SerializedName("restaurant_id")
    private int restaurantId;
    @SerializedName("category_name")
    private String categoryName;

    // Getters
    public int getId() { return id; }
    public String getName() { return name; }
    public String getDescription() { return description; }
    public double getPrice() { return price; }
    public String getImg() { return img; }
    public boolean isAvailable() { return isAvailable == 1; }
    public int getRestaurantId() { return restaurantId; }
    public String getCategoryName() { return categoryName; }
}
