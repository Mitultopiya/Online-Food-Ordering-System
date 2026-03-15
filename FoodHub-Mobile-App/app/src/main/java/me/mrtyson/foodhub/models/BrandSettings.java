// models/BrandSettings.java
package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;

public class BrandSettings {
    @SerializedName("brand_name")
    private String brandName;
    @SerializedName("brand_logo")
    private String brandLogo;
    @SerializedName("contact_phone")
    private String contactPhone;
    @SerializedName("contact_email")
    private String contactEmail;
    @SerializedName("office_address")
    private String officeAddress;

    // Getters
    public String getBrandName() { return brandName; }
    public String getBrandLogo() { return brandLogo; }
    public String getContactPhone() { return contactPhone; }
    public String getContactEmail() { return contactEmail; }
    public String getOfficeAddress() { return officeAddress; }
}
