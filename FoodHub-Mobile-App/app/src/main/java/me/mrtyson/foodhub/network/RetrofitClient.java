package me.mrtyson.foodhub.network;

import me.mrtyson.foodhub.Constants;
import okhttp3.OkHttpClient;
import okhttp3.logging.HttpLoggingInterceptor;
import retrofit2.Retrofit;
import retrofit2.converter.gson.GsonConverterFactory;

public class RetrofitClient {

    private static Retrofit retrofit = null;

    public static Retrofit getClient() {
        if (retrofit == null) {
            // This is the OkHttp Logging Interceptor we added.
            // It will print API requests and responses to the Logcat, which is amazing for debugging.
            HttpLoggingInterceptor logging = new HttpLoggingInterceptor();
            logging.setLevel(HttpLoggingInterceptor.Level.BODY);

            // Create an OkHttpClient and add the logging interceptor
            OkHttpClient client = new OkHttpClient.Builder()
                    .addInterceptor(logging)
                    .build();

            // Create the Retrofit instance
            retrofit = new Retrofit.Builder()
                    // Use the BASE_URL from our Constants file
                    .baseUrl(Constants.BASE_URL)
                    // Use the OkHttp client we just created
                    .client(client)
                    // Use Gson to convert JSON to Java objects
                    .addConverterFactory(GsonConverterFactory.create())
                    .build();
        }
        return retrofit;
    }
}