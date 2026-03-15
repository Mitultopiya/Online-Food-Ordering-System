package me.mrtyson.foodhub;

import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.MenuItem;
import android.view.View;
import android.widget.Button;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.appcompat.app.AlertDialog;
import androidx.appcompat.app.AppCompatActivity;
import androidx.appcompat.widget.Toolbar;

import com.google.android.material.textfield.TextInputEditText;
import com.google.gson.Gson;

import java.io.IOException;
import java.util.regex.Pattern;

import me.mrtyson.foodhub.models.ForgotPasswordRequest;
import me.mrtyson.foodhub.models.LoginResponse;
import me.mrtyson.foodhub.models.ResetPasswordRequest;
import me.mrtyson.foodhub.network.ApiService;
import me.mrtyson.foodhub.network.RetrofitClient;
import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class ForgotPasswordActivity extends AppCompatActivity {

    private TextInputEditText usernameEditText;
    private Button sendCodeButton;
    private ApiService apiService;

    private static final Pattern PASSWORD_PATTERN =
            Pattern.compile("^" +
                    "(?=.*[A-Z])" +
                    "(?=.*[@#$%^&+=!])" +
                    "(?=\\S+$)" +
                    ".{6,}" +
                    "$");

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_forgot_password);

        Toolbar toolbar = findViewById(R.id.toolbar_forgot_password);
        setSupportActionBar(toolbar);
        if (getSupportActionBar() != null) {
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
            getSupportActionBar().setDisplayShowTitleEnabled(false);
        }

        usernameEditText = findViewById(R.id.edit_text_username_forgot);
        sendCodeButton = findViewById(R.id.button_send_reset_code);
        apiService = RetrofitClient.getClient().create(ApiService.class);

        sendCodeButton.setOnClickListener(v -> sendResetCode());
    }

    private void sendResetCode() {
        String username = usernameEditText.getText().toString().trim();
        if (username.isEmpty()) {
            usernameEditText.setError("Username is required");
            usernameEditText.requestFocus();
            return;
        }

        ForgotPasswordRequest request = new ForgotPasswordRequest(username);
        Call<LoginResponse> call = apiService.forgotPassword(request);

        call.enqueue(new Callback<LoginResponse>() {
            @Override
            public void onResponse(Call<LoginResponse> call, Response<LoginResponse> response) {
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    // --- SUCCESS CASE ---
                    Toast.makeText(ForgotPasswordActivity.this, response.body().getMessage(), Toast.LENGTH_SHORT).show();
                    // Get the email from the response and show the next dialog
                    String email = response.body().getEmail();
                    showResetPasswordDialog(email);
                } else {
                    // --- ERROR CASE ---
                    try {
                        if (response.errorBody() != null) {
                            Gson gson = new Gson();
                            LoginResponse errorResponse = gson.fromJson(response.errorBody().string(), LoginResponse.class);
                            showInfoDialog("Error", errorResponse.getMessage());
                        } else {
                            showInfoDialog("Error", "An unexpected error occurred.");
                        }
                    } catch (IOException e) {
                        e.printStackTrace();
                    }
                }
            }

            @Override
            public void onFailure(Call<LoginResponse> call, Throwable t) {
                showInfoDialog("Network Error", "Please check your connection.");
            }
        });
    }

    private void showResetPasswordDialog(String email) {
        AlertDialog.Builder builder = new AlertDialog.Builder(this);
        View dialogView = getLayoutInflater().inflate(R.layout.dialog_reset_password, null);
        builder.setView(dialogView);

        TextInputEditText otpEditText = dialogView.findViewById(R.id.edit_text_otp);
        TextInputEditText newPasswordEditText = dialogView.findViewById(R.id.edit_text_new_password_reset);
        TextInputEditText confirmPasswordEditText = dialogView.findViewById(R.id.edit_text_confirm_password_reset);

        builder.setPositiveButton("Reset Password", (dialog, which) -> {
            // Overridden below to prevent auto-dismiss
        });
        builder.setNegativeButton("Cancel", null);

        AlertDialog dialog = builder.create();
        dialog.show();

        dialog.getButton(AlertDialog.BUTTON_POSITIVE).setOnClickListener(v -> {
            String otp = otpEditText.getText().toString().trim();
            String newPassword = newPasswordEditText.getText().toString().trim();
            String confirmPassword = confirmPasswordEditText.getText().toString().trim();

            if (otp.isEmpty() || newPassword.isEmpty() || confirmPassword.isEmpty()) {
                Toast.makeText(this, "All fields are required.", Toast.LENGTH_SHORT).show();
                return;
            }
            if (!newPassword.equals(confirmPassword)) {
                Toast.makeText(this, "Passwords do not match.", Toast.LENGTH_SHORT).show();
                return;
            }
            if (!PASSWORD_PATTERN.matcher(newPassword).matches()) {
                showInfoDialog("Password Too Weak", "Password must include:\n\n• At least 6 characters\n• At least one capital letter\n• At least one special symbol (@#$%^&+=!)");
                return;
            }

            performPasswordReset(email, otp, newPassword, dialog);
        });
    }

    private void performPasswordReset(String email, String otp, String newPassword, AlertDialog parentDialog) {
        ResetPasswordRequest request = new ResetPasswordRequest(email, otp, newPassword);
        Call<LoginResponse> call = apiService.resetPassword(request);
        call.enqueue(new Callback<LoginResponse>() {
            @Override
            public void onResponse(Call<LoginResponse> call, Response<LoginResponse> response) {
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    parentDialog.dismiss();
                    showInfoDialog("Success", "Password reset successfully. Please login.");
                } else {
                    Toast.makeText(ForgotPasswordActivity.this, "Invalid or expired OTP.", Toast.LENGTH_SHORT).show();
                }
            }
            @Override
            public void onFailure(Call<LoginResponse> call, Throwable t) {
                Toast.makeText(ForgotPasswordActivity.this, "Network error.", Toast.LENGTH_SHORT).show();
            }
        });
    }

    private void showInfoDialog(String title, String message) {
        new AlertDialog.Builder(this)
                .setTitle(title)
                .setMessage(message)
                .setPositiveButton("OK", (dialog, which) -> {
                    if ("Success".equals(title)) {
                        finish(); // Go back to the login screen on success
                    }
                })
                .show();
    }

    @Override
    public boolean onOptionsItemSelected(@NonNull MenuItem item) {
        if (item.getItemId() == android.R.id.home) {
            onBackPressed();
            return true;
        }
        return super.onOptionsItemSelected(item);
    }
}
