package me.mrtyson.foodhub;

import android.content.Context;
import android.content.SharedPreferences;
import android.util.Log;

import com.google.gson.Gson;

import me.mrtyson.foodhub.models.BrandSettings;
import me.mrtyson.foodhub.models.BrandSettingsResponse;
import me.mrtyson.foodhub.network.ApiService;
import me.mrtyson.foodhub.network.RetrofitClient;
import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class BrandManager {

    private static BrandManager instance;
    private BrandSettings brandSettings;

    private static final String PREF_NAME = "BrandPrefs";
    private static final String KEY_BRAND_SETTINGS = "brand_settings";
    private SharedPreferences sharedPreferences;
    private Gson gson;

    public interface BrandSettingsListener {
        void onBrandSettingsLoaded();
    }

    private BrandManager(Context context) {
        sharedPreferences = context.getSharedPreferences(PREF_NAME, Context.MODE_PRIVATE);
        gson = new Gson();
        // Load the cached settings on initialization as a fallback
        loadBrandSettingsFromPrefs();
    }

    public static synchronized BrandManager getInstance(Context context) {
        if (instance == null) {
            instance = new BrandManager(context.getApplicationContext());
        }
        return instance;
    }

    public BrandSettings getBrandSettings() {
        return brandSettings;
    }

    /**
     * Always fetches the latest brand settings from the server.
     * Uses cached data only if the network call fails.
     */
    public void fetchBrandSettings(Context context, BrandSettingsListener listener) {
        ApiService apiService = RetrofitClient.getClient().create(ApiService.class);
        apiService.getBrandSettings().enqueue(new Callback<BrandSettingsResponse>() {
            @Override
            public void onResponse(Call<BrandSettingsResponse> call, Response<BrandSettingsResponse> response) {
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    // If successful, update the current settings and save them
                    brandSettings = response.body().getData();
                    saveBrandSettingsToPrefs();
                    Log.d("BrandManager", "Successfully fetched and saved latest brand settings.");
                } else {
                    Log.e("BrandManager", "Failed to fetch latest settings. Will use cached data if available.");
                }
                // Notify the listener that the process is complete (either with new or cached data)
                if (listener != null) listener.onBrandSettingsLoaded();
            }

            @Override
            public void onFailure(Call<BrandSettingsResponse> call, Throwable t) {
                Log.e("BrandManager", "API call for brand settings failed. Will use cached data if available.");
                // Notify the listener that the process is complete
                if (listener != null) listener.onBrandSettingsLoaded();
            }
        });
    }

    private void saveBrandSettingsToPrefs() {
        SharedPreferences.Editor editor = sharedPreferences.edit();
        String json = gson.toJson(brandSettings);
        editor.putString(KEY_BRAND_SETTINGS, json);
        editor.commit(); // Use commit for synchronous saving
    }

    private void loadBrandSettingsFromPrefs() {
        String json = sharedPreferences.getString(KEY_BRAND_SETTINGS, null);
        if (json != null) {
            brandSettings = gson.fromJson(json, BrandSettings.class);
            Log.d("BrandManager", "Loaded cached brand settings from SharedPreferences.");
        } else {
            Log.d("BrandManager", "No cached brand settings found in SharedPreferences.");
        }
    }
}
