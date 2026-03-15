// models/SignUpResponse.java
package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;

public class SignUpResponse {
    private String status;
    private String message;
    @SerializedName("user_id")
    private int userId;

    // Getters
    public String getStatus() { return status; }
    public String getMessage() { return message; }
    public int getUserId() { return userId; }
}
