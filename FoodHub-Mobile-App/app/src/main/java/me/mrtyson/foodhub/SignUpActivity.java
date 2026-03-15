package me.mrtyson.foodhub;

import android.content.Intent;
import android.os.Bundle;
import android.util.Patterns;
import android.view.MenuItem;
import android.widget.Button;
import android.widget.TextView;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.appcompat.app.AlertDialog;
import androidx.appcompat.app.AppCompatActivity;
import androidx.appcompat.widget.Toolbar;

import com.google.android.material.textfield.TextInputEditText;
import com.google.gson.Gson;

import java.io.IOException;
import java.util.regex.Pattern;

import me.mrtyson.foodhub.models.SignUpRequest;
import me.mrtyson.foodhub.models.SignUpResponse;
import me.mrtyson.foodhub.network.ApiService;
import me.mrtyson.foodhub.network.RetrofitClient;
import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class SignUpActivity extends AppCompatActivity {

    private TextInputEditText fullName, username, email, phone, address, password, confirmPassword;
    private Button signUpButton;
    private TextView loginTextView;
    private ApiService apiService;

    // Password validation pattern
    private static final Pattern PASSWORD_PATTERN =
            Pattern.compile("^" +
                    "(?=.*[A-Z])" +         // at least 1 upper case letter
                    "(?=.*[@#$%^&+=!])" +   // at least 1 special character
                    "(?=\\S+$)" +           // no white spaces
                    ".{6,}" +               // at least 6 characters
                    "$");

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_sign_up);

        Toolbar toolbar = findViewById(R.id.toolbar_signup);
        setSupportActionBar(toolbar);
        if (getSupportActionBar() != null) {
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
            getSupportActionBar().setDisplayShowTitleEnabled(false);
        }

        apiService = RetrofitClient.getClient().create(ApiService.class);

        // Initialize Views
        fullName = findViewById(R.id.signup_full_name);
        username = findViewById(R.id.signup_username);
        email = findViewById(R.id.signup_email);
        phone = findViewById(R.id.signup_phone);
        address = findViewById(R.id.signup_address);
        password = findViewById(R.id.signup_password);
        confirmPassword = findViewById(R.id.signup_confirm_password);
        signUpButton = findViewById(R.id.button_sign_up);
        loginTextView = findViewById(R.id.login_text_view);

        signUpButton.setOnClickListener(v -> performSignUp());
        loginTextView.setOnClickListener(v -> finish());
    }

    private void performSignUp() {
        String fullNameStr = fullName.getText().toString().trim();
        String usernameStr = username.getText().toString().trim();
        String emailStr = email.getText().toString().trim();
        String phoneStr = phone.getText().toString().trim();
        String addressStr = address.getText().toString().trim();
        String passwordStr = password.getText().toString().trim();
        String confirmPasswordStr = confirmPassword.getText().toString().trim();

        // --- Validation ---
        if (fullNameStr.isEmpty() || usernameStr.isEmpty() || emailStr.isEmpty() || phoneStr.isEmpty() || addressStr.isEmpty() || passwordStr.isEmpty()) {
            showInfoDialog("Validation Error", "All fields are required.");
            return;
        }
        if (!Patterns.EMAIL_ADDRESS.matcher(emailStr).matches()) {
            showInfoDialog("Validation Error", "Please enter a valid email address.");
            return;
        }
        if (!passwordStr.equals(confirmPasswordStr)) {
            showInfoDialog("Validation Error", "Passwords do not match.");
            return;
        }
        if (!PASSWORD_PATTERN.matcher(passwordStr).matches()) {
            String passwordRequirements = "Password must include:\n\n" +
                    "• At least 6 characters\n" +
                    "• At least one capital letter\n" +
                    "• At least one special symbol (@#$%^&+=!)";
            showInfoDialog("Password Too Weak", passwordRequirements);
            return;
        }

        // --- API Call ---
        SignUpRequest request = new SignUpRequest(fullNameStr, usernameStr, emailStr, phoneStr, addressStr, passwordStr);
        Call<SignUpResponse> call = apiService.registerUser(request);

        call.enqueue(new Callback<SignUpResponse>() {
            @Override
            public void onResponse(Call<SignUpResponse> call, Response<SignUpResponse> response) {
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    Toast.makeText(SignUpActivity.this, "Registration successful! Please login.", Toast.LENGTH_LONG).show();
                    Intent intent = new Intent(SignUpActivity.this, LoginActivity.class);
                    intent.addFlags(Intent.FLAG_ACTIVITY_CLEAR_TOP | Intent.FLAG_ACTIVITY_NEW_TASK);
                    startActivity(intent);
                    finish();
                } else {
                    try {
                        if (response.errorBody() != null) {
                            Gson gson = new Gson();
                            SignUpResponse errorResponse = gson.fromJson(response.errorBody().string(), SignUpResponse.class);
                            showInfoDialog("Registration Failed", errorResponse.getMessage());
                        } else {
                            showInfoDialog("Registration Failed", "An unknown error occurred. Please try again.");
                        }
                    } catch (IOException e) {
                        e.printStackTrace();
                    }
                }
            }

            @Override
            public void onFailure(Call<SignUpResponse> call, Throwable t) {
                showInfoDialog("Network Error", "Please check your connection and try again.");
            }
        });
    }

    private void showInfoDialog(String title, String message) {
        new AlertDialog.Builder(this)
                .setTitle(title)
                .setMessage(message)
                .setPositiveButton("OK", null)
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
