package me.mrtyson.foodhub.fragments;

import android.content.Context;
import android.content.Intent;
import android.net.Uri;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.Button;
import android.widget.ImageView;
import android.widget.RelativeLayout;
import android.widget.TextView;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.appcompat.app.AlertDialog;
import androidx.fragment.app.Fragment;

import com.bumptech.glide.Glide;
import com.google.android.material.button.MaterialButton;
import com.google.android.material.textfield.TextInputEditText;

import java.util.regex.Pattern;

import me.mrtyson.foodhub.CartManager;
import me.mrtyson.foodhub.Constants;
import me.mrtyson.foodhub.EditProfileActivity;
import me.mrtyson.foodhub.LoginActivity;
import me.mrtyson.foodhub.R;
import me.mrtyson.foodhub.SessionManager;
import me.mrtyson.foodhub.models.BrandSettings;
import me.mrtyson.foodhub.models.BrandSettingsResponse;
import me.mrtyson.foodhub.models.ChangePasswordRequest;
import me.mrtyson.foodhub.models.LoginResponse;
import me.mrtyson.foodhub.models.UserData;
import me.mrtyson.foodhub.models.UserProfile;
import me.mrtyson.foodhub.network.ApiService;
import me.mrtyson.foodhub.network.RetrofitClient;
import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class ProfileFragment extends Fragment {

    private TextView userFullNameTextView;
    private TextView userEmailTextView;
    private Button logoutButton;
    private RelativeLayout editProfileLayout, myOrdersLayout, helpLayout, aboutLayout, changePasswordLayout;

    private SessionManager sessionManager;
    private CartManager cartManager;
    private ApiService apiService;
    private ProfileFragmentListener listener;

    // Interface to communicate with MainActivity
    public interface ProfileFragmentListener {
        void onMyOrdersClicked();
    }

    // Password validation pattern
    private static final Pattern PASSWORD_PATTERN =
            Pattern.compile("^" +
                    "(?=.*[A-Z])" +         // at least 1 upper case letter
                    "(?=.*[@#$%^&+=!])" +   // at least 1 special character
                    "(?=\\S+$)" +           // no white spaces
                    ".{6,}" +               // at least 6 characters
                    "$");

    @Override
    public void onAttach(@NonNull Context context) {
        super.onAttach(context);
        if (context instanceof ProfileFragmentListener) {
            listener = (ProfileFragmentListener) context;
        } else {
            throw new RuntimeException(context.toString() + " must implement ProfileFragmentListener");
        }
    }

    @Override
    public View onCreateView(LayoutInflater inflater, ViewGroup container,
                             Bundle savedInstanceState) {
        return inflater.inflate(R.layout.fragment_profile, container, false);
    }

    @Override
    public void onViewCreated(@NonNull View view, @Nullable Bundle savedInstanceState) {
        super.onViewCreated(view, savedInstanceState);

        sessionManager = new SessionManager(getContext());
        cartManager = CartManager.getInstance(getContext());
        apiService = RetrofitClient.getClient().create(ApiService.class);

        // Find views
        userFullNameTextView = view.findViewById(R.id.user_full_name);
        userEmailTextView = view.findViewById(R.id.user_email);
        logoutButton = view.findViewById(R.id.logout_button);
        editProfileLayout = view.findViewById(R.id.edit_profile_layout);
        myOrdersLayout = view.findViewById(R.id.my_orders_layout);
        helpLayout = view.findViewById(R.id.help_layout);
        aboutLayout = view.findViewById(R.id.about_layout);
        changePasswordLayout = view.findViewById(R.id.change_password_layout);

        populateUserData();
        setupClickListeners();
    }

    @Override
    public void onResume() {
        super.onResume();
        populateUserData();
    }

    private void populateUserData() {
        if (sessionManager.isLoggedIn()) {
            UserData userData = sessionManager.getUserDetails();
            if (userData != null && userData.getProfile() != null) {
                UserProfile profile = userData.getProfile();
                userFullNameTextView.setText(profile.getFullName());
                userEmailTextView.setText(profile.getEmail());
            }
        }
    }

    private void setupClickListeners() {
        editProfileLayout.setOnClickListener(v -> startActivity(new Intent(getActivity(), EditProfileActivity.class)));
        myOrdersLayout.setOnClickListener(v -> {
            if (listener != null) {
                listener.onMyOrdersClicked();
            }
        });
        helpLayout.setOnClickListener(v -> fetchAndShowHelpDialog());
        aboutLayout.setOnClickListener(v -> fetchAndShowAboutUsDialog());
        changePasswordLayout.setOnClickListener(v -> showChangePasswordDialog());
        logoutButton.setOnClickListener(v -> showLogoutConfirmationDialog());
    }

    private void fetchAndShowHelpDialog() {
        apiService.getBrandSettings().enqueue(new Callback<BrandSettingsResponse>() {
            @Override
            public void onResponse(Call<BrandSettingsResponse> call, Response<BrandSettingsResponse> response) {
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    showHelpDialog(response.body().getData());
                } else {
                    showInfoDialog("Error", "Failed to load contact information.");
                }
            }
            @Override
            public void onFailure(Call<BrandSettingsResponse> call, Throwable t) {
                showInfoDialog("Network Error", "Please check your connection.");
            }
        });
    }

    private void showHelpDialog(BrandSettings settings) {
        AlertDialog.Builder builder = new AlertDialog.Builder(getContext());
        LayoutInflater inflater = requireActivity().getLayoutInflater();
        View dialogView = inflater.inflate(R.layout.dialog_help_support, null);
        builder.setView(dialogView);

        MaterialButton callButton = dialogView.findViewById(R.id.button_call_support);
        MaterialButton emailButton = dialogView.findViewById(R.id.button_email_support);

        final AlertDialog dialog = builder.create();

        callButton.setOnClickListener(v -> {
            Intent intent = new Intent(Intent.ACTION_DIAL);
            intent.setData(Uri.parse("tel:" + settings.getContactPhone()));
            startActivity(intent);
            dialog.dismiss();
        });

        emailButton.setOnClickListener(v -> {
            Intent intent = new Intent(Intent.ACTION_SENDTO);
            intent.setData(Uri.parse("mailto:" + settings.getContactEmail()));
            startActivity(intent);
            dialog.dismiss();
        });

        dialog.show();
    }

    private void fetchAndShowAboutUsDialog() {
        apiService.getBrandSettings().enqueue(new Callback<BrandSettingsResponse>() {
            @Override
            public void onResponse(Call<BrandSettingsResponse> call, Response<BrandSettingsResponse> response) {
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    showAboutUsDialog(response.body().getData());
                } else {
                    showInfoDialog("Error", "Failed to load information.");
                }
            }

            @Override
            public void onFailure(Call<BrandSettingsResponse> call, Throwable t) {
                showInfoDialog("Network Error", "Please check your connection.");
            }
        });
    }

    private void showAboutUsDialog(BrandSettings settings) {
        AlertDialog.Builder builder = new AlertDialog.Builder(getContext());
        LayoutInflater inflater = requireActivity().getLayoutInflater();
        View dialogView = inflater.inflate(R.layout.dialog_about_us, null);
        builder.setView(dialogView);

        ImageView logo = dialogView.findViewById(R.id.brand_logo_image_view);
        TextView name = dialogView.findViewById(R.id.brand_name_text_view);
        TextView phone = dialogView.findViewById(R.id.contact_phone_text_view);
        TextView email = dialogView.findViewById(R.id.contact_email_text_view);
        TextView address = dialogView.findViewById(R.id.office_address_text_view);

        name.setText(settings.getBrandName());
        phone.setText(settings.getContactPhone());
        email.setText(settings.getContactEmail());
        address.setText(settings.getOfficeAddress());

        String imageBaseUrl = Constants.BASE_URL.replace("api/", "");
        Glide.with(getContext()).load(imageBaseUrl + settings.getBrandLogo()).into(logo);

        builder.setPositiveButton("Close", (dialog, id) -> dialog.dismiss());
        builder.create().show();
    }

    private void showChangePasswordDialog() {
        AlertDialog.Builder builder = new AlertDialog.Builder(getContext());
        LayoutInflater inflater = requireActivity().getLayoutInflater();
        View dialogView = inflater.inflate(R.layout.dialog_change_password, null);
        builder.setView(dialogView);

        final TextInputEditText currentPassword = dialogView.findViewById(R.id.edit_text_current_password);
        final TextInputEditText newPassword = dialogView.findViewById(R.id.edit_text_new_password);
        final TextInputEditText confirmPassword = dialogView.findViewById(R.id.edit_text_confirm_password);

        builder.setPositiveButton("Save", (dialog, id) -> {
            // This is intentionally left blank. We override it below to prevent the dialog from closing on error.
        });
        builder.setNegativeButton("Cancel", (dialog, id) -> dialog.cancel());

        AlertDialog dialog = builder.create();
        dialog.show();

        // Override the positive button's click listener after showing the dialog
        dialog.getButton(AlertDialog.BUTTON_POSITIVE).setOnClickListener(v -> {
            String current = currentPassword.getText().toString().trim();
            String newPass = newPassword.getText().toString().trim();
            String confirmPass = confirmPassword.getText().toString().trim();

            if (current.isEmpty() || newPass.isEmpty() || confirmPass.isEmpty()) {
                showInfoDialog("Validation Error", "All fields are required.");
                return;
            }
            if (!newPass.equals(confirmPass)) {
                showInfoDialog("Validation Error", "New passwords do not match.");
                return;
            }
            if (!PASSWORD_PATTERN.matcher(newPass).matches()) {
                String passwordRequirements = "Password must include:\n\n" +
                        "• At least 6 characters\n" +
                        "• At least one capital letter\n" +
                        "• At least one special symbol (@#$%^&+=!)";
                showInfoDialog("Password Too Weak", passwordRequirements);
                return;
            }

            performPasswordChange(current, newPass, dialog);
        });
    }

    private void performPasswordChange(String currentPassword, String newPassword, AlertDialog parentDialog) {
        int userId = sessionManager.getUserDetails().getUserId();
        ChangePasswordRequest request = new ChangePasswordRequest(userId, currentPassword, newPassword);

        Call<LoginResponse> call = apiService.changePassword(request);
        call.enqueue(new Callback<LoginResponse>() {
            @Override
            public void onResponse(Call<LoginResponse> call, Response<LoginResponse> response) {
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    parentDialog.dismiss();
                    showInfoDialog("Success", "Password changed successfully!");
                } else {
                    showInfoDialog("Error", "Failed to change password. Please check your current password.");
                }
            }

            @Override
            public void onFailure(Call<LoginResponse> call, Throwable t) {
                showInfoDialog("Network Error", "Please check your connection.");
            }
        });
    }

    private void showLogoutConfirmationDialog() {
        new AlertDialog.Builder(getContext())
                .setTitle("Logout")
                .setMessage("Are you sure you want to logout?")
                .setPositiveButton("Yes", (dialog, which) -> {
                    sessionManager.logoutUser();
                    cartManager.clearCart();

                    Intent intent = new Intent(getActivity(), LoginActivity.class);
                    intent.addFlags(Intent.FLAG_ACTIVITY_NEW_TASK | Intent.FLAG_ACTIVITY_CLEAR_TASK);
                    startActivity(intent);
                    getActivity().finish();
                })
                .setNegativeButton("No", null)
                .show();
    }

    private void showInfoDialog(String title, String message) {
        new AlertDialog.Builder(getContext())
                .setTitle(title)
                .setMessage(message)
                .setPositiveButton("OK", null)
                .show();
    }
}
