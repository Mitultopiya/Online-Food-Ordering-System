// models/SignUpRequest.java
package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;

public class SignUpRequest {
    @SerializedName("full_name")
    private String fullName;
    private String username;
    private String email;
    private String phone;
    private String address;
    private String password;

    public SignUpRequest(String fullName, String username, String email, String phone, String address, String password) {
        this.fullName = fullName;
        this.username = username;
        this.email = email;
        this.phone = phone;
        this.address = address;
        this.password = password;
    }
}