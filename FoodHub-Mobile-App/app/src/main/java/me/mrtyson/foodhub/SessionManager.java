package me.mrtyson.foodhub;

import android.content.Context;
import android.content.SharedPreferences;

import com.google.gson.Gson;

import me.mrtyson.foodhub.models.UserData;

public class SessionManager {

    private static final String PREF_NAME = "FoodHubSession";
    private static final String KEY_USER_DATA = "key_user_data";
    private static final String KEY_IS_LOGGED_IN = "key_is_logged_in";

    private SharedPreferences pref;
    private SharedPreferences.Editor editor;
    private Context _context;
    private Gson gson;

    public SessionManager(Context context) {
        this._context = context;
        pref = _context.getSharedPreferences(PREF_NAME, Context.MODE_PRIVATE);
        editor = pref.edit();
        gson = new Gson();
    }

    /**
     * Creates a login session for the user.
     * @param userData The user data object received from the API.
     */
    public void createLoginSession(UserData userData) {
        // Set login status to true
        editor.putBoolean(KEY_IS_LOGGED_IN, true);

        // Convert UserData object to a JSON string
        String userJson = gson.toJson(userData);

        // Store the JSON string in SharedPreferences
        editor.putString(KEY_USER_DATA, userJson);

        // Commit the changes
        editor.commit();
    }

    /**
     * Retrieves the stored user data.
     * @return UserData object or null if not found.
     */
    public UserData getUserDetails() {
        String userJson = pref.getString(KEY_USER_DATA, null);
        if (userJson != null) {
            return gson.fromJson(userJson, UserData.class);
        }
        return null;
    }

    /**
     * Checks if the user is logged in.
     * @return true if logged in, false otherwise.
     */
    public boolean isLoggedIn() {
        return pref.getBoolean(KEY_IS_LOGGED_IN, false);
    }

    /**
     * Clears session details.
     */
    public void logoutUser() {
        // Clearing all data from Shared Preferences
        editor.clear();
        editor.commit();
    }
}
