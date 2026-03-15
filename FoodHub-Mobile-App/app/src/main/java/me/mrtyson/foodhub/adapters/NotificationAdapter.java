package me.mrtyson.foodhub.adapters;

import android.content.Context;
import android.graphics.Typeface;
import android.text.Layout;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ImageView;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.cardview.widget.CardView;
import androidx.core.content.ContextCompat;
import androidx.recyclerview.widget.RecyclerView;

import java.text.ParseException;
import java.text.SimpleDateFormat;
import java.util.Date;
import java.util.List;
import java.util.Locale;

import me.mrtyson.foodhub.R;
import me.mrtyson.foodhub.models.Notification;

public class NotificationAdapter extends RecyclerView.Adapter<NotificationAdapter.NotificationViewHolder> {

    private Context context;
    private List<Notification> notificationList;
    private NotificationClickListener listener;

    public interface NotificationClickListener {
        void onNotificationClick(Notification notification, int position);
        void onNotificationLongClick(Notification notification, int position);
    }

    public NotificationAdapter(Context context, List<Notification> notificationList, NotificationClickListener listener) {
        this.context = context;
        this.notificationList = notificationList;
        this.listener = listener;
    }

    @NonNull
    @Override
    public NotificationViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.item_notification, parent, false);
        return new NotificationViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull NotificationViewHolder holder, int position) {
        Notification notification = notificationList.get(position);
        holder.bind(notification, listener);
    }

    @Override
    public int getItemCount() {
        return notificationList.size();
    }

    public class NotificationViewHolder extends RecyclerView.ViewHolder {
        CardView cardView;
        TextView title, message, timestamp;
        ImageView expandArrow;
        boolean isExpanded = false;

        public NotificationViewHolder(@NonNull View itemView) {
            super(itemView);
            cardView = (CardView) itemView;
            title = itemView.findViewById(R.id.notification_title);
            message = itemView.findViewById(R.id.notification_message);
            timestamp = itemView.findViewById(R.id.notification_timestamp);
            expandArrow = itemView.findViewById(R.id.expand_arrow);
        }

        public void bind(final Notification notification, final NotificationClickListener listener) {
            title.setText(notification.getTitle());
            message.setText(notification.getMessage());
            timestamp.setText(formatTimestamp(notification.getCreatedAt()));

            if (notification.isRead()) {
                cardView.setCardBackgroundColor(ContextCompat.getColor(context, R.color.background_white));
                title.setTypeface(null, Typeface.NORMAL);
            } else {
                cardView.setCardBackgroundColor(ContextCompat.getColor(context, R.color.unread_notification_bg));
                title.setTypeface(null, Typeface.BOLD);
            }

            // *** FIX: Use a more reliable method to check if text is truncated ***
            message.post(() -> {
                Layout layout = message.getLayout();
                if (layout != null) {
                    int lines = layout.getLineCount();
                    if (lines > 0 && layout.getEllipsisCount(lines - 1) > 0) {
                        expandArrow.setVisibility(View.VISIBLE);
                    } else {
                        expandArrow.setVisibility(View.GONE);
                    }
                }
            });

            itemView.setOnClickListener(v -> {
                if (expandArrow.getVisibility() == View.VISIBLE) {
                    if (isExpanded) {
                        message.setMaxLines(2);
                        expandArrow.animate().rotation(0).start();
                    } else {
                        message.setMaxLines(Integer.MAX_VALUE);
                        expandArrow.animate().rotation(180).start();
                    }
                    isExpanded = !isExpanded;
                } else {
                    listener.onNotificationClick(notification, getAdapterPosition());
                }
            });

            itemView.setOnLongClickListener(v -> {
                listener.onNotificationLongClick(notification, getAdapterPosition());
                return true;
            });
        }
    }

    private String formatTimestamp(String dateStr) {
        try {
            SimpleDateFormat dbFormat = new SimpleDateFormat("yyyy-MM-dd HH:mm:ss", Locale.getDefault());
            Date date = dbFormat.parse(dateStr);
            long time = date.getTime();
            long now = System.currentTimeMillis();
            long diff = now - time;

            if (diff < 60 * 1000) return "Just now";
            if (diff < 60 * 60 * 1000) return (diff / (60 * 1000)) + "m ago";
            if (diff < 24 * 60 * 60 * 1000) return (diff / (60 * 60 * 1000)) + "h ago";

            SimpleDateFormat appFormat = new SimpleDateFormat("MMM dd, yyyy", Locale.getDefault());
            return appFormat.format(date);
        } catch (ParseException e) {
            e.printStackTrace();
            return dateStr;
        }
    }
}
