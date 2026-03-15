// models/MenuCategory.java
package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;
import java.util.List;

public class MenuCategory {
    @SerializedName("category_id")
    private int categoryId;
    @SerializedName("category_name")
    private String categoryName;
    private List<MenuItem> items;

    // Getters
    public int getCategoryId() { return categoryId; }
    public String getCategoryName() { return categoryName; }
    public List<MenuItem> getItems() { return items; }
}