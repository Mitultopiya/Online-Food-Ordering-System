// models/CategoryResponse.java
package me.mrtyson.foodhub.models;

import java.util.List;

public class CategoryResponse {
    private String status;
    private List<String> data;

    // Getters
    public String getStatus() { return status; }
    public List<String> getData() { return data; }
}
