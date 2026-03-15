package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;

public class LoginResponse {
    private String status;
    private String message;
    @SerializedName("user_data")
    private UserData userData;
    private String email;

    // Getters
    public String getStatus() { return status; }
    public String getMessage() { return message; }
    public UserData getUserData() { return userData; }
    public String getEmail() { return email; }
}
