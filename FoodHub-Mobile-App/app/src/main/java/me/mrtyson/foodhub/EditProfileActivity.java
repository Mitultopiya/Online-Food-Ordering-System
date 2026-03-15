package me.mrtyson.foodhub;

import android.os.Bundle;
import android.view.MenuItem;
import android.widget.Button;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.appcompat.app.AppCompatActivity;
import androidx.appcompat.widget.Toolbar;

import com.google.android.material.textfield.TextInputEditText;

import me.mrtyson.foodhub.models.LoginResponse;
import me.mrtyson.foodhub.models.UpdateProfileRequest;
import me.mrtyson.foodhub.models.UserData;
import me.mrtyson.foodhub.models.UserProfile;
import me.mrtyson.foodhub.network.ApiService;
import me.mrtyson.foodhub.network.RetrofitClient;
import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class EditProfileActivity extends AppCompatActivity {

    private TextInputEditText fullNameEditText, emailEditText, phoneEditText, addressEditText;
    private Button saveButton;
    private SessionManager sessionManager;
    private ApiService apiService;
    private UserProfile currentUserProfile;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_edit_profile);

        Toolbar toolbar = findViewById(R.id.toolbar_edit_profile);
        setSupportActionBar(toolbar);
        if (getSupportActionBar() != null) {
            getSupportActionBar().setDisplayHomeAsUpEnabled(true);
        }

        sessionManager = new SessionManager(this);
        apiService = RetrofitClient.getClient().create(ApiService.class);

        fullNameEditText = findViewById(R.id.edit_text_full_name);
        emailEditText = findViewById(R.id.edit_text_email);
        phoneEditText = findViewById(R.id.edit_text_phone);
        addressEditText = findViewById(R.id.edit_text_address);
        saveButton = findViewById(R.id.button_save_profile);

        populateProfileData();

        saveButton.setOnClickListener(v -> saveProfileChanges());
    }

    private void populateProfileData() {
        currentUserProfile = sessionManager.getUserDetails().getProfile();
        if (currentUserProfile != null) {
            fullNameEditText.setText(currentUserProfile.getFullName());
            emailEditText.setText(currentUserProfile.getEmail());
            phoneEditText.setText(currentUserProfile.getPhone());
            addressEditText.setText(currentUserProfile.getAddress());
        }
    }

    private void saveProfileChanges() {
        String fullName = fullNameEditText.getText().toString().trim();
        String email = emailEditText.getText().toString().trim();
        String phone = phoneEditText.getText().toString().trim();
        String address = addressEditText.getText().toString().trim();

        if (fullName.isEmpty() || email.isEmpty() || phone.isEmpty() || address.isEmpty()) {
            Toast.makeText(this, "All fields are required.", Toast.LENGTH_SHORT).show();
            return;
        }

        int customerId = currentUserProfile.getId();
        UpdateProfileRequest request = new UpdateProfileRequest(customerId, fullName, email, phone, address);

        Call<LoginResponse> call = apiService.updateProfile(request);
        call.enqueue(new Callback<LoginResponse>() {
            @Override
            public void onResponse(Call<LoginResponse> call, Response<LoginResponse> response) {
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    // Update the local session data
                    UserData currentData = sessionManager.getUserDetails();
                    UserProfile updatedProfile = new UserProfile(
                            currentUserProfile.getId(),
                            fullName,
                            email,
                            phone,
                            address
                    );
                    currentData.setProfile(updatedProfile);
                    sessionManager.createLoginSession(currentData);

                    Toast.makeText(EditProfileActivity.this, "Profile updated successfully!", Toast.LENGTH_SHORT).show();
                    finish(); // Go back to the profile screen
                } else {
                    Toast.makeText(EditProfileActivity.this, "Failed to update profile.", Toast.LENGTH_SHORT).show();
                }
            }

            @Override
            public void onFailure(Call<LoginResponse> call, Throwable t) {
                Toast.makeText(EditProfileActivity.this, "Network error. Please check your connection.", Toast.LENGTH_SHORT).show();
            }
        });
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
