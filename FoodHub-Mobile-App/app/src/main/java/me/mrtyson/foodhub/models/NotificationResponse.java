// models/NotificationResponse.java
package me.mrtyson.foodhub.models;

import java.util.List;

public class NotificationResponse {
    private String status;
    private List<Notification> data;

    // Getters
    public String getStatus() { return status; }
    public List<Notification> getData() { return data; }
}