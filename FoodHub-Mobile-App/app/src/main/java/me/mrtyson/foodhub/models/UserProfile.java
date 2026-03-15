// models/UserProfile.java
package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;

public class UserProfile {
    private int id;
    @SerializedName("full_name")
    private String fullName;
    private String email;
    private String phone;
    private String address;

    // This is the constructor that was missing
    public UserProfile(int id, String fullName, String email, String phone, String address) {
        this.id = id;
        this.fullName = fullName;
        this.email = email;
        this.phone = phone;
        this.address = address;
    }

    // Getters
    public int getId() { return id; }
    public String getFullName() { return fullName; }
    public String getEmail() { return email; }
    public String getPhone() { return phone; }
    public String getAddress() { return address; }
}