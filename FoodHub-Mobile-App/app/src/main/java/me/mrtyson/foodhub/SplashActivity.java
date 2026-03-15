package me.mrtyson.foodhub;

import android.content.Intent;
import android.os.Bundle;
import android.os.Handler;
import android.os.Looper;
import android.util.Log;
import android.view.animation.Animation;
import android.view.animation.AnimationUtils;
import android.widget.ImageView;
import android.widget.LinearLayout;
import android.widget.TextView;

import androidx.appcompat.app.AppCompatActivity;
import androidx.core.content.ContextCompat;

import com.bumptech.glide.Glide;

import me.mrtyson.foodhub.models.BrandSettings;

public class SplashActivity extends AppCompatActivity {

    private SessionManager sessionManager;
    private BrandManager brandManager;
    private Handler handler = new Handler(Looper.getMainLooper());
    private int index = 0;
    private LinearLayout appNameContainer;
    private ImageView logoImageView;
    private String appName = "FoodHub"; // Default name

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_splash);

        sessionManager = new SessionManager(getApplicationContext());
        brandManager = BrandManager.getInstance(getApplicationContext());
        appNameContainer = findViewById(R.id.app_name_container);
        logoImageView = findViewById(R.id.splash_logo);

        // Fetch brand settings, then proceed
        brandManager.fetchBrandSettings(this, () -> {
            BrandSettings settings = brandManager.getBrandSettings();
            if (settings != null) {
                appName = settings.getBrandName();
                String imageBaseUrl = Constants.BASE_URL.replace("api/", "");
                String imageUrl = imageBaseUrl + settings.getBrandLogo();
                Log.d("BrandLogoURL", "SplashActivity: " + imageUrl);
                Glide.with(this).load(imageUrl).into(logoImageView);
            }
            animateText();
        });
    }

    private final Runnable characterAdder = new Runnable() {
        @Override
        public void run() {
            if (index < appName.length()) {
                TextView letterTextView = new TextView(SplashActivity.this);
                letterTextView.setText(String.valueOf(appName.charAt(index)));
                letterTextView.setTextSize(32);
                letterTextView.setTextColor(ContextCompat.getColor(SplashActivity.this, R.color.text_primary));
                letterTextView.setTypeface(null, android.graphics.Typeface.BOLD);

                Animation fadeIn = AnimationUtils.loadAnimation(SplashActivity.this, android.R.anim.fade_in);
                letterTextView.startAnimation(fadeIn);

                appNameContainer.addView(letterTextView);
                index++;
                handler.postDelayed(this, 150);
            } else {
                handler.postDelayed(() -> navigateToNextScreen(), 500);
            }
        }
    };

    private void animateText() {
        handler.post(characterAdder);
    }

    private void navigateToNextScreen() {
        if (sessionManager.isLoggedIn()) {
            startActivity(new Intent(SplashActivity.this, MainActivity.class));
        } else {
            startActivity(new Intent(SplashActivity.this, LoginActivity.class));
        }
        finish();
    }

    @Override
    protected void onDestroy() {
        super.onDestroy();
        handler.removeCallbacks(characterAdder);
    }
}
