package me.mrtyson.foodhub.adapters;

import android.content.Context;
import android.graphics.Color;
import android.graphics.drawable.GradientDrawable;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ImageView;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import com.bumptech.glide.Glide;

import java.text.ParseException;
import java.text.SimpleDateFormat;
import java.util.Date;
import java.util.List;
import java.util.Locale;

import me.mrtyson.foodhub.Constants;
import me.mrtyson.foodhub.R;
import me.mrtyson.foodhub.models.Order;

public class OrderAdapter extends RecyclerView.Adapter<OrderAdapter.OrderViewHolder> {

    private Context context;
    private List<Order> orderList;
    private OnItemClickListener listener;

    // Interface for click events
    public interface OnItemClickListener {
        void onItemClick(Order order);
    }

    public OrderAdapter(Context context, List<Order> orderList, OnItemClickListener listener) {
        this.context = context;
        this.orderList = orderList;
        this.listener = listener;
    }

    @NonNull
    @Override
    public OrderViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.item_order, parent, false);
        return new OrderViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull OrderViewHolder holder, int position) {
        Order order = orderList.get(position);
        holder.bind(order, listener);
    }

    @Override
    public int getItemCount() {
        return orderList.size();
    }

    public class OrderViewHolder extends RecyclerView.ViewHolder {
        ImageView restaurantLogo;
        TextView restaurantName, orderDetails, orderTotal, statusBadge;

        public OrderViewHolder(@NonNull View itemView) {
            super(itemView);
            restaurantLogo = itemView.findViewById(R.id.restaurant_logo_image_view);
            restaurantName = itemView.findViewById(R.id.restaurant_name_text_view);
            orderDetails = itemView.findViewById(R.id.order_details_text_view);
            orderTotal = itemView.findViewById(R.id.order_total_text_view);
            statusBadge = itemView.findViewById(R.id.order_status_badge);
        }

        public void bind(final Order order, final OnItemClickListener listener) {
            restaurantName.setText(order.getRestaurantName());
            orderTotal.setText(String.format("Total: ₹%.2f", order.getTotalAmount()));

            // Format the date
            String formattedDate = formatDate(order.getOrderDateTime());
            orderDetails.setText(String.format("Order #%d | %s", order.getOrderId(), formattedDate));

            // Set status text and color
            String status = order.getOrderStatus();
            statusBadge.setText(status.substring(0, 1).toUpperCase() + status.substring(1)); // Capitalize
            setStatusBadgeColor(status);

            // Load restaurant logo
            String imageBaseUrl = Constants.BASE_URL.replace("api/", "");
            String imageUrl = imageBaseUrl + order.getRestaurantLogo();
            Glide.with(context).load(imageUrl).into(restaurantLogo);

            // Set click listener
            itemView.setOnClickListener(v -> listener.onItemClick(order));
        }

        private void setStatusBadgeColor(String status) {
            GradientDrawable background = (GradientDrawable) statusBadge.getBackground();
            int color;
            switch (status.toLowerCase()) {
                case "completed":
                    color = Color.parseColor("#4CAF50"); // Green
                    break;
                case "cancelled":
                    color = Color.parseColor("#F44336"); // Red
                    break;
                case "preparing":
                case "delivering":
                    color = Color.parseColor("#2196F3"); // Blue
                    break;
                case "pending":
                default:
                    color = Color.parseColor("#FF9800"); // Orange
                    break;
            }
            background.setColor(color);
        }

        private String formatDate(String dateStr) {
            try {
                SimpleDateFormat dbFormat = new SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault());
                Date date = dbFormat.parse(dateStr);
                SimpleDateFormat appFormat = new SimpleDateFormat("MMM dd, yyyy", Locale.getDefault());
                return appFormat.format(date);
            } catch (ParseException e) {
                e.printStackTrace();
                return dateStr; // Fallback to original string
            }
        }
    }
}
