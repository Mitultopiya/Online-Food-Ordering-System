package me.mrtyson.foodhub;

import android.content.Intent;
import android.os.Bundle;
import android.view.View;
import android.widget.FrameLayout;
import android.widget.ImageView;
import android.widget.LinearLayout;
import android.widget.TextView;
import androidx.appcompat.app.AppCompatActivity;
import androidx.appcompat.widget.Toolbar;
import androidx.fragment.app.Fragment;

import com.bumptech.glide.Glide;
import com.google.android.material.bottomnavigation.BottomNavigationView;
import com.google.android.material.floatingactionbutton.FloatingActionButton;
import java.util.Calendar;
import me.mrtyson.foodhub.fragments.BrowseFragment;
import me.mrtyson.foodhub.fragments.HomeFragment;
import me.mrtyson.foodhub.fragments.NotificationsFragment;
import me.mrtyson.foodhub.fragments.OrdersFragment;
import me.mrtyson.foodhub.fragments.ProfileFragment;
import me.mrtyson.foodhub.models.BrandSettings;
import me.mrtyson.foodhub.models.UserData;

public class MainActivity extends AppCompatActivity implements ProfileFragment.ProfileFragmentListener, HomeFragment.HomeFragmentListener, BrowseFragment.BrowseFragmentListener {

    private SessionManager sessionManager;
    private CartManager cartManager;
    private BrandManager brandManager;
    private FrameLayout cartFabContainer;
    private TextView cartBadgeTextView;
    private BottomNavigationView bottomNavigationView;
    private LinearLayout greetingLayout;
    private TextView greetingTextView;
    private TextView greetingNameTextView;
    private TextView toolbarTitle;
    private ImageView toolbarLogo;
    private boolean shouldFocusSearch = false;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_main);

        Toolbar toolbar = findViewById(R.id.toolbar);
        setSupportActionBar(toolbar);
        if (getSupportActionBar() != null) {
            getSupportActionBar().setDisplayShowTitleEnabled(false);
        }

        sessionManager = new SessionManager(getApplicationContext());
        cartManager = CartManager.getInstance(getApplicationContext());
        brandManager = BrandManager.getInstance(getApplicationContext());

        greetingLayout = findViewById(R.id.toolbar_greeting_layout);
        greetingTextView = findViewById(R.id.toolbar_greeting_text);
        greetingNameTextView = findViewById(R.id.toolbar_greeting_name);
        toolbarTitle = findViewById(R.id.toolbar_title);
        toolbarLogo = findViewById(R.id.toolbar_logo);

        cartFabContainer = findViewById(R.id.cart_fab_container);
        cartBadgeTextView = findViewById(R.id.cart_badge_text_view);
        FloatingActionButton cartFab = findViewById(R.id.cart_fab);
        cartFab.setOnClickListener(v -> {
            startActivity(new Intent(MainActivity.this, CartActivity.class));
        });

        setToolbarGreeting();
        setToolbarBrandInfo();

        bottomNavigationView = findViewById(R.id.bottom_navigation);
        bottomNavigationView.setOnItemSelectedListener(navListener);

        if (savedInstanceState == null) {
            getSupportFragmentManager().beginTransaction().replace(R.id.fragment_container, new HomeFragment()).commit();
            greetingLayout.setVisibility(View.VISIBLE);
        }
    }

    @Override
    protected void onResume() {
        super.onResume();
        updateCartFab();
    }

    public void updateCartFab() {
        int count = cartManager.getCartItemCount();
        if (count > 0) {
            cartFabContainer.setVisibility(View.VISIBLE);
            cartBadgeTextView.setText(String.valueOf(count));
        } else {
            cartFabContainer.setVisibility(View.GONE);
        }
    }

    private void setToolbarBrandInfo() {
        BrandSettings settings = brandManager.getBrandSettings();
        if (settings != null) {
            toolbarTitle.setText(settings.getBrandName());
            String imageBaseUrl = Constants.BASE_URL.replace("api/", "");
            Glide.with(this).load(imageBaseUrl + settings.getBrandLogo()).into(toolbarLogo);
        }
    }

    private void setToolbarGreeting() {
        if (sessionManager.isLoggedIn()) {
            UserData userData = sessionManager.getUserDetails();
            if (userData != null && userData.getProfile() != null) {
                String fullName = userData.getProfile().getFullName();
                String firstName = fullName.split(" ")[0];

                greetingTextView.setText(getGreetingMessage() + ", ");
                greetingNameTextView.setText(firstName + "!");
            }
        }
    }

    private String getGreetingMessage() {
        Calendar c = Calendar.getInstance();
        int timeOfDay = c.get(Calendar.HOUR_OF_DAY);

        if (timeOfDay >= 0 && timeOfDay < 12) {
            return "Good morning";
        } else if (timeOfDay >= 12 && timeOfDay < 17) {
            return "Good afternoon";
        } else {
            return "Good evening";
        }
    }

    private final BottomNavigationView.OnItemSelectedListener navListener =
            item -> {
                Fragment selectedFragment = null;
                int itemId = item.getItemId();

                if (itemId == R.id.nav_home) {
                    selectedFragment = new HomeFragment();
                    greetingLayout.setVisibility(View.VISIBLE);
                } else if (itemId == R.id.nav_browse) {
                    BrowseFragment browseFragment = new BrowseFragment();
                    if (shouldFocusSearch) {
                        Bundle args = new Bundle();
                        args.putBoolean("focus_search", true);
                        browseFragment.setArguments(args);
                        shouldFocusSearch = false; // Reset the flag
                    }
                    selectedFragment = browseFragment;
                    greetingLayout.setVisibility(View.GONE);
                } else if (itemId == R.id.nav_orders) {
                    selectedFragment = new OrdersFragment();
                    greetingLayout.setVisibility(View.GONE);
                } else if (itemId == R.id.nav_notifications) {
                    selectedFragment = new NotificationsFragment();
                    greetingLayout.setVisibility(View.GONE);
                } else if (itemId == R.id.nav_profile) {
                    selectedFragment = new ProfileFragment();
                    greetingLayout.setVisibility(View.GONE);
                }

                if (selectedFragment != null) {
                    getSupportFragmentManager().beginTransaction().replace(R.id.fragment_container,
                            selectedFragment).commit();
                }
                return true;
            };

    @Override
    public void onMyOrdersClicked() {
        bottomNavigationView.setSelectedItemId(R.id.nav_orders);
    }

    @Override
    public void onCartUpdatedFromHome() {
        updateCartFab();
    }

    @Override
    public void onCartUpdatedFromBrowse() {
        updateCartFab();
    }

    @Override
    public void onSearchBoxClicked() {
        shouldFocusSearch = true;
        bottomNavigationView.setSelectedItemId(R.id.nav_browse);
    }
}
