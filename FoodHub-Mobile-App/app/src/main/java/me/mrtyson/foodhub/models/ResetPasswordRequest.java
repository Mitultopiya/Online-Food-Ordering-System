package me.mrtyson.foodhub.models;

import com.google.gson.annotations.SerializedName;

public class ResetPasswordRequest {
    private String email;
    @SerializedName("otp_code")
    private String otpCode;
    @SerializedName("new_password")
    private String newPassword;

    public ResetPasswordRequest(String email, String otpCode, String newPassword) {
        this.email = email;
        this.otpCode = otpCode;
        this.newPassword = newPassword;
    }
}
