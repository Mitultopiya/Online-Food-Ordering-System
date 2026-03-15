package me.mrtyson.foodhub.network;

import me.mrtyson.foodhub.models.BrandSettingsResponse;
import me.mrtyson.foodhub.models.CategoryResponse;
import me.mrtyson.foodhub.models.ChangePasswordRequest;
import me.mrtyson.foodhub.models.FeaturedItemsResponse;
import me.mrtyson.foodhub.models.ForgotPasswordRequest;
import me.mrtyson.foodhub.models.LoginRequest;
import me.mrtyson.foodhub.models.LoginResponse;
import me.mrtyson.foodhub.models.MenuResponse;
import me.mrtyson.foodhub.models.NotificationResponse;
import me.mrtyson.foodhub.models.OrderDetailResponse;
import me.mrtyson.foodhub.models.OrderHistoryResponse;
import me.mrtyson.foodhub.models.OrderRequest;
import me.mrtyson.foodhub.models.ResetPasswordRequest;
import me.mrtyson.foodhub.models.RestaurantResponse;
import me.mrtyson.foodhub.models.SignUpRequest;
import me.mrtyson.foodhub.models.SignUpResponse;
import me.mrtyson.foodhub.models.UpdateProfileRequest;
import me.mrtyson.foodhub.models.InvoiceNotificationRequest;
import okhttp3.RequestBody;
import retrofit2.Call;
import retrofit2.http.Body;
import retrofit2.http.GET;
import retrofit2.http.POST;
import retrofit2.http.Query;

public interface ApiService {

    @POST("auth/login.php")
    Call<LoginResponse> loginUser(@Body LoginRequest loginRequest);

    @POST("auth/register.php")
    Call<SignUpResponse> registerUser(@Body SignUpRequest signUpRequest);

    @GET("restaurants/get_all_restaurants.php")
    Call<RestaurantResponse> getAllRestaurants();

    @GET("restaurants/get_menu.php")
    Call<MenuResponse> getMenu(@Query("id") int restaurantId);

    @POST("orders/create_order.php")
    Call<LoginResponse> createOrder(@Body OrderRequest orderRequest);

    @POST("customers/update_profile.php")
    Call<LoginResponse> updateProfile(@Body UpdateProfileRequest updateProfileRequest);

    @GET("orders/get_order_history.php")
    Call<OrderHistoryResponse> getOrderHistory(@Query("customer_id") int customerId);

    @GET("get_featured_items.php")
    Call<FeaturedItemsResponse> getFeaturedItems();

    @GET("get_featured_categories.php")
    Call<CategoryResponse> getFeaturedCategories();

    @GET("get_items_by_category.php")
    Call<FeaturedItemsResponse> getItemsByCategory(@Query("category_name") String categoryName);

    @GET("search.php")
    Call<FeaturedItemsResponse> searchItems(@Query("query") String searchTerm);

    @POST("auth/change_password.php")
    Call<LoginResponse> changePassword(@Body ChangePasswordRequest changePasswordRequest);

    @GET("get_brand_settings.php")
    Call<BrandSettingsResponse> getBrandSettings();

    @GET("orders/get_order_details.php")
    Call<OrderDetailResponse> getOrderDetails(@Query("order_id") int orderId);

    @POST("orders/update_order_status.php")
    Call<LoginResponse> updateOrderStatus(@Body RequestBody body);

    @GET("get_customer_notifications.php")
    Call<NotificationResponse> getNotifications(@Query("customer_id") int customerId);

    @POST("update_notification_status.php")
    Call<LoginResponse> updateNotificationStatus(@Body RequestBody body);

    @POST("mark_all_notifications_read.php")
    Call<LoginResponse> markAllAsRead(@Body RequestBody body);

    @POST("auth/forgot_password.php")
    Call<LoginResponse> forgotPassword(@Body ForgotPasswordRequest request);

    @POST("auth/reset_password.php")
    Call<LoginResponse> resetPassword(@Body ResetPasswordRequest request);

    @POST("save_fcm_token.php")
    Call<LoginResponse> saveFcmToken(@Body RequestBody body);

    @GET("get_all_menu_items.php")
    Call<FeaturedItemsResponse> getAllMenuItems();

    @POST("orders/invoice_notification.php")
    Call<LoginResponse> sendInvoiceNotification(@Body InvoiceNotificationRequest request);

}
