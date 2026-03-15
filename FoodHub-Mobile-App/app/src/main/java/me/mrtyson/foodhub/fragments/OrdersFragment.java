package me.mrtyson.foodhub.fragments;

import android.Manifest;
import android.app.NotificationChannel;
import android.app.NotificationManager;
import android.content.pm.PackageManager;
import android.graphics.Canvas;
import android.graphics.Color;
import android.graphics.Paint;
import android.graphics.pdf.PdfDocument;
import android.os.Build;
import android.os.Bundle;
import android.os.Environment;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.Button;
import android.widget.ImageView;
import android.widget.LinearLayout;
import android.widget.ProgressBar;
import android.widget.TextView;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.appcompat.app.AlertDialog;
import androidx.core.app.ActivityCompat;
import androidx.core.app.NotificationCompat;
import androidx.core.app.NotificationManagerCompat;
import androidx.core.content.ContextCompat;
import androidx.fragment.app.Fragment;
import androidx.recyclerview.widget.LinearLayoutManager;
import androidx.recyclerview.widget.RecyclerView;
import androidx.swiperefreshlayout.widget.SwipeRefreshLayout;

import com.google.android.material.chip.ChipGroup;

import org.json.JSONException;
import org.json.JSONObject;

import java.io.File;
import java.io.FileOutputStream;
import java.io.IOException;
import java.util.ArrayList;
import java.util.List;

import me.mrtyson.foodhub.R;
import me.mrtyson.foodhub.SessionManager;
import me.mrtyson.foodhub.adapters.OrderAdapter;
import me.mrtyson.foodhub.models.LoginResponse;
import me.mrtyson.foodhub.models.Order;
import me.mrtyson.foodhub.models.OrderDetail;
import me.mrtyson.foodhub.models.OrderDetailResponse;
import me.mrtyson.foodhub.models.OrderHistoryResponse;
import me.mrtyson.foodhub.models.OrderItemDetail;
import me.mrtyson.foodhub.network.ApiService;
import me.mrtyson.foodhub.network.RetrofitClient;
import okhttp3.MediaType;
import okhttp3.RequestBody;
import retrofit2.Call;
import retrofit2.Callback;
import retrofit2.Response;

public class OrdersFragment extends Fragment implements OrderAdapter.OnItemClickListener {

    private static final int STORAGE_PERMISSION_CODE = 101;
    private RecyclerView ordersRecyclerView;
    private OrderAdapter orderAdapter;
    private List<Order> fullOrderList = new ArrayList<>();
    private List<Order> filteredOrderList = new ArrayList<>();
    private ProgressBar progressBar;
    private TextView emptyOrdersTextView;
    private ChipGroup filterChipGroup;
    private SwipeRefreshLayout swipeRefreshLayout;
    private ApiService apiService;
    private SessionManager sessionManager;
    private OrderDetail orderDetailToPrint;

    @Override
    public View onCreateView(LayoutInflater inflater, ViewGroup container, Bundle savedInstanceState) {
        return inflater.inflate(R.layout.fragment_orders, container, false);
    }

    @Override
    public void onViewCreated(@NonNull View view, @Nullable Bundle savedInstanceState) {
        super.onViewCreated(view, savedInstanceState);

        ordersRecyclerView = view.findViewById(R.id.orders_recycler_view);
        progressBar = view.findViewById(R.id.orders_progress_bar);
        emptyOrdersTextView = view.findViewById(R.id.empty_orders_text_view);
        filterChipGroup = view.findViewById(R.id.order_status_filter_group);
        swipeRefreshLayout = view.findViewById(R.id.swipe_refresh_layout);

        apiService = RetrofitClient.getClient().create(ApiService.class);
        sessionManager = new SessionManager(getContext());

        setupRecyclerView();
        setupFilterChips();
        setupSwipeToRefresh();
    }

    @Override
    public void onResume() {
        super.onResume();
        fetchOrders(false);
    }

    private void setupRecyclerView() {
        orderAdapter = new OrderAdapter(getContext(), filteredOrderList, this);
        ordersRecyclerView.setLayoutManager(new LinearLayoutManager(getContext()));
        ordersRecyclerView.setAdapter(orderAdapter);
    }

    private void setupFilterChips() {
        filterChipGroup.setOnCheckedChangeListener((group, checkedId) -> {
            if (checkedId == R.id.chip_all) {
                filterOrders("all");
            } else if (checkedId == R.id.chip_active) {
                filterOrders("active");
            } else if (checkedId == R.id.chip_completed) {
                filterOrders("completed");
            } else if (checkedId == R.id.chip_cancelled) {
                filterOrders("cancelled");
            }
        });
    }

    private void setupSwipeToRefresh() {
        swipeRefreshLayout.setOnRefreshListener(() -> fetchOrders(true));
    }

    private void filterOrders(String status) {
        filteredOrderList.clear();
        if ("all".equalsIgnoreCase(status)) {
            filteredOrderList.addAll(fullOrderList);
        } else if ("active".equalsIgnoreCase(status)) {
            for (Order order : fullOrderList) {
                String orderStatus = order.getOrderStatus().toLowerCase();
                if (orderStatus.equals("pending") || orderStatus.equals("preparing") || orderStatus.equals("delivering")) {
                    filteredOrderList.add(order);
                }
            }
        } else {
            for (Order order : fullOrderList) {
                if (order.getOrderStatus().equalsIgnoreCase(status)) {
                    filteredOrderList.add(order);
                }
            }
        }
        orderAdapter.notifyDataSetChanged();
        checkIfEmpty();
    }

    private void fetchOrders(boolean isRefreshing) {
        if (!isRefreshing) {
            progressBar.setVisibility(View.VISIBLE);
        }
        emptyOrdersTextView.setVisibility(View.GONE);
        int customerId = sessionManager.getUserDetails().getProfile().getId();

        Call<OrderHistoryResponse> call = apiService.getOrderHistory(customerId);
        call.enqueue(new Callback<OrderHistoryResponse>() {
            @Override
            public void onResponse(Call<OrderHistoryResponse> call, Response<OrderHistoryResponse> response) {
                if (isRefreshing) {
                    swipeRefreshLayout.setRefreshing(false);
                } else {
                    progressBar.setVisibility(View.GONE);
                }
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    fullOrderList.clear();
                    fullOrderList.addAll(response.body().getData());
                    int checkedChipId = filterChipGroup.getCheckedChipId();
                    if (checkedChipId == R.id.chip_active) filterOrders("active");
                    else if (checkedChipId == R.id.chip_completed) filterOrders("completed");
                    else if (checkedChipId == R.id.chip_cancelled) filterOrders("cancelled");
                    else {
                        filterChipGroup.check(R.id.chip_all);
                        filterOrders("all");
                    }
                } else {
                    Toast.makeText(getContext(), "Failed to load orders.", Toast.LENGTH_SHORT).show();
                }
            }

            @Override
            public void onFailure(Call<OrderHistoryResponse> call, Throwable t) {
                if (isRefreshing) {
                    swipeRefreshLayout.setRefreshing(false);
                } else {
                    progressBar.setVisibility(View.GONE);
                }
                Toast.makeText(getContext(), "Network error.", Toast.LENGTH_SHORT).show();
            }
        });
    }

    private void checkIfEmpty() {
        if (filteredOrderList.isEmpty()) {
            emptyOrdersTextView.setText("No orders found for this filter.");
            emptyOrdersTextView.setVisibility(View.VISIBLE);
        } else {
            emptyOrdersTextView.setVisibility(View.GONE);
        }
    }

    @Override
    public void onItemClick(Order order) {
        fetchOrderDetailsAndShowDialog(order.getOrderId());
    }

    private void fetchOrderDetailsAndShowDialog(int orderId) {
        Call<OrderDetailResponse> call = apiService.getOrderDetails(orderId);
        call.enqueue(new Callback<OrderDetailResponse>() {
            @Override
            public void onResponse(Call<OrderDetailResponse> call, Response<OrderDetailResponse> response) {
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    showOrderDetailDialog(response.body().getData());
                } else {
                    Toast.makeText(getContext(), "Failed to load order details.", Toast.LENGTH_SHORT).show();
                }
            }
            @Override
            public void onFailure(Call<OrderDetailResponse> call, Throwable t) {
                Toast.makeText(getContext(), "Network error.", Toast.LENGTH_SHORT).show();
            }
        });
    }

    private void showOrderDetailDialog(OrderDetail orderDetail) {
        AlertDialog.Builder builder = new AlertDialog.Builder(getContext());
        View dialogView = getLayoutInflater().inflate(R.layout.dialog_order_details, null);
        builder.setView(dialogView);

        TextView title = dialogView.findViewById(R.id.dialog_order_title);
        ImageView closeButton = dialogView.findViewById(R.id.dialog_close_button);
        TextView date = dialogView.findViewById(R.id.dialog_order_date);
        TextView paymentMethod = dialogView.findViewById(R.id.dialog_payment_method);
        TextView paymentStatus = dialogView.findViewById(R.id.dialog_payment_status);
        TextView total = dialogView.findViewById(R.id.dialog_order_total);
        LinearLayout itemsContainer = dialogView.findViewById(R.id.dialog_order_items_container);
        LinearLayout actionButtonsLayout = dialogView.findViewById(R.id.dialog_action_buttons_layout);
        Button cancelButton = dialogView.findViewById(R.id.button_cancel_order);
        Button receivedButton = dialogView.findViewById(R.id.button_mark_received);
        Button printButton = dialogView.findViewById(R.id.button_print_invoice);
        TextView cancelReason = dialogView.findViewById(R.id.dialog_cancel_reason);

        title.setText("Order Details #" + orderDetail.getOrderId());
        date.setText("Date: " + orderDetail.getOrderDateTime());
        paymentMethod.setText("Payment Method: " + orderDetail.getPaymentMethod());
        paymentStatus.setText("Payment Status: " + orderDetail.getPaymentStatus());
        total.setText(String.format("Total: ₹%.2f", orderDetail.getTotalAmount()));

        itemsContainer.removeAllViews();
        for (OrderItemDetail item : orderDetail.getItems()) {
            TextView itemTextView = new TextView(getContext());
            itemTextView.setText(String.format("%d x %s", item.getQuantity(), item.getItemName()));
            itemTextView.setPadding(0, 4, 0, 4);
            itemsContainer.addView(itemTextView);
        }

        String status = orderDetail.getOrderStatus().toLowerCase();
        if ("cancelled".equals(status)) {
            actionButtonsLayout.setVisibility(View.GONE);
            printButton.setVisibility(View.GONE);
            if (orderDetail.getCancelRemark() != null && !orderDetail.getCancelRemark().isEmpty()) {
                cancelReason.setText("Reason: " + orderDetail.getCancelRemark());
                cancelReason.setVisibility(View.VISIBLE);
            }
        } else if ("completed".equals(status)) {
            actionButtonsLayout.setVisibility(View.GONE);
            printButton.setVisibility(View.VISIBLE);
            cancelReason.setVisibility(View.GONE);
        } else {
            actionButtonsLayout.setVisibility(View.VISIBLE);
            printButton.setVisibility(View.GONE);
            cancelReason.setVisibility(View.GONE);
        }

        final AlertDialog dialog = builder.create();

        closeButton.setOnClickListener(v -> dialog.dismiss());
        cancelButton.setOnClickListener(v -> {
            showCancelConfirmationDialog(orderDetail.getOrderId());
            dialog.dismiss();
        });
        receivedButton.setOnClickListener(v -> {
            showReceivedConfirmationDialog(orderDetail.getOrderId());
            dialog.dismiss();
        });
        printButton.setOnClickListener(v -> {
            showPrintConfirmationDialog(orderDetail);
            dialog.dismiss();
        });

        dialog.show();
    }

    private void showCancelConfirmationDialog(int orderId) {
        new AlertDialog.Builder(getContext())
                .setTitle("Cancel Order")
                .setMessage("Are you sure you want to cancel this order?")
                .setPositiveButton("Yes, Cancel", (dialog, which) -> {
                    updateOrderStatus(orderId, "cancelled", "Cancelled by Customer");
                })
                .setNegativeButton("No", null)
                .show();
    }

    private void showReceivedConfirmationDialog(int orderId) {
        new AlertDialog.Builder(getContext())
                .setTitle("Confirm Receipt")
                .setMessage("Have you received this order?")
                .setPositiveButton("Yes, Received", (dialog, which) -> {
                    updateOrderStatus(orderId, "completed", null);
                })
                .setNegativeButton("No", null)
                .show();
    }

    private void showPrintConfirmationDialog(OrderDetail orderDetail) {
        new AlertDialog.Builder(getContext())
                .setTitle("Print Invoice")
                .setMessage("Do you want to save the invoice for this order as a PDF?")
                .setPositiveButton("Yes, Save", (dialog, which) -> {
                    orderDetailToPrint = orderDetail;
                    checkStoragePermissionAndPrint();
                })
                .setNegativeButton("Cancel", null)
                .show();
    }

    private void updateOrderStatus(int orderId, String status, @Nullable String remark) {
        JSONObject json = new JSONObject();
        try {
            json.put("order_id", orderId);
            json.put("status", status);
            if (remark != null) {
                json.put("remark", remark);
            }
        } catch (JSONException e) {
            e.printStackTrace();
        }
        RequestBody body = RequestBody.create(json.toString(), MediaType.parse("application/json; charset=utf-8"));

        Call<LoginResponse> call = apiService.updateOrderStatus(body);
        call.enqueue(new Callback<LoginResponse>() {
            @Override
            public void onResponse(Call<LoginResponse> call, Response<LoginResponse> response) {
                if (response.isSuccessful() && response.body() != null && "success".equals(response.body().getStatus())) {
                    Toast.makeText(getContext(), "Order " + status + "!", Toast.LENGTH_SHORT).show();
                    fetchOrders(true);
                } else {
                    Toast.makeText(getContext(), "Failed to update order status.", Toast.LENGTH_SHORT).show();
                }
            }
            @Override
            public void onFailure(Call<LoginResponse> call, Throwable t) {
                Toast.makeText(getContext(), "Network error.", Toast.LENGTH_SHORT).show();
            }
        });
    }

    private void checkStoragePermissionAndPrint() {
        if (ContextCompat.checkSelfPermission(getContext(), Manifest.permission.WRITE_EXTERNAL_STORAGE) == PackageManager.PERMISSION_DENIED) {
            ActivityCompat.requestPermissions(getActivity(), new String[]{Manifest.permission.WRITE_EXTERNAL_STORAGE}, STORAGE_PERMISSION_CODE);
        } else {
            createAndSaveInvoicePdf(orderDetailToPrint);
        }
    }

    @Override
    public void onRequestPermissionsResult(int requestCode, @NonNull String[] permissions, @NonNull int[] grantResults) {
        super.onRequestPermissionsResult(requestCode, permissions, grantResults);
        if (requestCode == STORAGE_PERMISSION_CODE) {
            if (grantResults.length > 0 && grantResults[0] == PackageManager.PERMISSION_GRANTED) {
                Toast.makeText(getContext(), "Permission Granted", Toast.LENGTH_SHORT).show();
                createAndSaveInvoicePdf(orderDetailToPrint);
            } else {
                Toast.makeText(getContext(), "Permission Denied", Toast.LENGTH_SHORT).show();
            }
        }
    }

    private void createAndSaveInvoicePdf(OrderDetail orderDetail) {
        PdfDocument pdfDocument = new PdfDocument();
        Paint paint = new Paint();
        Paint titlePaint = new Paint();

        int pageWidth = 595;
        int pageHeight = 842;
        int margin = 40;

        PdfDocument.PageInfo pageInfo = new PdfDocument.PageInfo.Builder(pageWidth, pageHeight, 1).create();
        PdfDocument.Page page = pdfDocument.startPage(pageInfo);
        Canvas canvas = page.getCanvas();

        titlePaint.setTextAlign(Paint.Align.CENTER);
        titlePaint.setTextSize(20f);
        titlePaint.setColor(Color.BLACK);
        titlePaint.setFakeBoldText(true);
        canvas.drawText(orderDetail.getRestaurantName(), pageWidth / 2, margin, titlePaint);

        paint.setTextSize(12f);
        paint.setColor(Color.DKGRAY);
        canvas.drawText("Order Invoice", pageWidth / 2, margin + 20, paint);

        paint.setTextAlign(Paint.Align.LEFT);
        paint.setFakeBoldText(false);
        int yPos = margin + 60;
        canvas.drawText("Customer: " + sessionManager.getUserDetails().getProfile().getFullName(), margin, yPos, paint);
        canvas.drawText("Date: " + orderDetail.getOrderDateTime(), margin, yPos + 15, paint);

        paint.setTextAlign(Paint.Align.RIGHT);
        canvas.drawText("Order ID: #" + orderDetail.getOrderId(), pageWidth - margin, yPos, paint);
        paint.setTextAlign(Paint.Align.LEFT);

        yPos += 40;
        canvas.drawLine(margin, yPos, pageWidth - margin, yPos, paint);
        yPos += 20;

        paint.setFakeBoldText(true);
        canvas.drawText("Item", margin, yPos, paint);
        canvas.drawText("Qty", margin + 250, yPos, paint);
        canvas.drawText("Price", margin + 350, yPos, paint);
        canvas.drawText("Total", margin + 450, yPos, paint);
        yPos += 10;
        canvas.drawLine(margin, yPos, pageWidth - margin, yPos, paint);
        yPos += 20;
        paint.setFakeBoldText(false);

        for (OrderItemDetail item : orderDetail.getItems()) {
            canvas.drawText(item.getItemName(), margin, yPos, paint);
            canvas.drawText(String.valueOf(item.getQuantity()), margin + 250, yPos, paint);
            canvas.drawText(String.format("₹%.2f", item.getPricePerItem()), margin + 350, yPos, paint);
            canvas.drawText(String.format("₹%.2f", item.getAmount()), margin + 450, yPos, paint);
            yPos += 20;
        }

        yPos += 20;
        canvas.drawLine(margin, yPos, pageWidth - margin, yPos, paint);
        yPos += 20;
        paint.setFakeBoldText(true);
        paint.setTextAlign(Paint.Align.RIGHT);
        canvas.drawText(String.format("Grand Total: ₹%.2f", orderDetail.getTotalAmount()), pageWidth - margin, yPos, paint);

        pdfDocument.finishPage(page);

        String fileName = "Invoice_Order_" + orderDetail.getOrderId() + ".pdf";
        File file = new File(Environment.getExternalStoragePublicDirectory(Environment.DIRECTORY_DOWNLOADS), fileName);

        try {
            pdfDocument.writeTo(new FileOutputStream(file));
            showDownloadCompleteNotification(orderDetail.getOrderId());
        } catch (IOException e) {
            e.printStackTrace();
            Toast.makeText(getContext(), "Error saving invoice: " + e.getMessage(), Toast.LENGTH_LONG).show();
        }

        pdfDocument.close();
    }

    private void showDownloadCompleteNotification(int orderId) {
        String channelId = "download_notifications";
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
            NotificationChannel channel = new NotificationChannel(channelId, "Downloads", NotificationManager.IMPORTANCE_DEFAULT);
            NotificationManager manager = getContext().getSystemService(NotificationManager.class);
            manager.createNotificationChannel(channel);
        }

        NotificationCompat.Builder builder = new NotificationCompat.Builder(getContext(), channelId)
                .setSmallIcon(R.drawable.ic_orders)
                .setContentTitle("Invoice Saved")
                .setContentText("Invoice for order #" + orderId + " has been saved to your Downloads folder.")
                .setPriority(NotificationCompat.PRIORITY_DEFAULT);

        NotificationManagerCompat notificationManager = NotificationManagerCompat.from(getContext());
        if (ActivityCompat.checkSelfPermission(getContext(), Manifest.permission.POST_NOTIFICATIONS) != PackageManager.PERMISSION_GRANTED) {
            return;
        }
        notificationManager.notify(orderId, builder.build());
    }
}
