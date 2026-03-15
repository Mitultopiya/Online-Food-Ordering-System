// models/UpdateProfileRequest.java
package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;

public class UpdateProfileRequest {
    @SerializedName("customer_id")
    private int customerId;
    @SerializedName("full_name")
    private String fullName;
    private String email;
    private String phone;
    private String address;

    public UpdateProfileRequest(int customerId, String fullName, String email, String phone, String address) {
        this.customerId = customerId;
        this.fullName = fullName;
        this.email = email;
        this.phone = phone;
        this.address = address;
    }
}