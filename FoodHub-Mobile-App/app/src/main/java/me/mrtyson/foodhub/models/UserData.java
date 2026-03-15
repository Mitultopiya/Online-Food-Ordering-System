// models/UserData.java
package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;

public class UserData {
    @SerializedName("user_id")
    private int userId;
    private String username;
    @SerializedName("role_id")
    private int roleId;
    private UserProfile profile;

    // Getters
    public int getUserId() { return userId; }
    public String getUsername() { return username; }
    public int getRoleId() { return roleId; }
    public UserProfile getProfile() { return profile; }

    // This is the setter method that was missing
    public void setProfile(UserProfile profile) {
        this.profile = profile;
    }
}
