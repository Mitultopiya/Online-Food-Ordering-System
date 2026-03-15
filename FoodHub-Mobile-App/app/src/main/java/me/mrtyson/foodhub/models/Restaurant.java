package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;

public class Restaurant {

    private int id;
    @SerializedName("restaurant_name")
    private String name;
    private String location;
    private String logo;

    // Getters
    public int getId() {
        return id;
    }

    public String getName() {
        return name;
    }

    public String getLocation() {
        return location;
    }

    public String getLogo() {
        return logo;
    }
}
