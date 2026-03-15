package me.mrtyson.foodhub.adapters;

import android.content.Context;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.Button;
import android.widget.ImageView;
import android.widget.TextView;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import com.bumptech.glide.Glide;

import java.util.List;

import me.mrtyson.foodhub.CartManager;
import me.mrtyson.foodhub.Constants;
import me.mrtyson.foodhub.R;
import me.mrtyson.foodhub.models.CartItem;

public class CartAdapter extends RecyclerView.Adapter<CartAdapter.CartViewHolder> {

    private Context context;
    private List<CartItem> cartItemList;
    private CartItemListener listener;
    private CartManager cartManager;

    public interface CartItemListener {
        void onCartUpdated();
    }

    public CartAdapter(Context context, List<CartItem> cartItemList, CartItemListener listener) {
        this.context = context;
        this.cartItemList = cartItemList;
        this.listener = listener;
        this.cartManager = CartManager.getInstance(context);
    }

    @NonNull
    @Override
    public CartViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.item_cart, parent, false);
        return new CartViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull CartViewHolder holder, int position) {
        CartItem cartItem = cartItemList.get(position);

        holder.itemName.setText(cartItem.getMenuItem().getName());
        holder.itemPrice.setText(String.format("₹%.2f", cartItem.getMenuItem().getPrice()));
        holder.quantity.setText(String.valueOf(cartItem.getQuantity()));

        String imageBaseUrl = Constants.BASE_URL.replace("api/", "");
        String imageUrl = imageBaseUrl + cartItem.getMenuItem().getImg();

        Glide.with(context)
                .load(imageUrl)
                .placeholder(R.drawable.app_logo)
                .error(R.drawable.app_logo)
                .into(holder.itemImage);

        // Increase quantity
        holder.increaseButton.setOnClickListener(v -> {
            cartItem.setQuantity(cartItem.getQuantity() + 1);
            cartManager.updateItem(cartItem); // Trigger a save
            notifyItemChanged(holder.getAdapterPosition());
            listener.onCartUpdated();
        });

        // Decrease quantity, but not below 1
        holder.decreaseButton.setOnClickListener(v -> {
            if (cartItem.getQuantity() > 1) {
                cartItem.setQuantity(cartItem.getQuantity() - 1);
                cartManager.updateItem(cartItem); // Trigger a save
                notifyItemChanged(holder.getAdapterPosition());
                listener.onCartUpdated();
            }
        });

        // Remove item from cart
        holder.removeButton.setOnClickListener(v -> {
            int currentPosition = holder.getAdapterPosition();
            if (currentPosition != RecyclerView.NO_POSITION) {
                CartItem itemToRemove = cartItemList.get(currentPosition);
                cartManager.removeItem(itemToRemove);
                cartItemList.remove(currentPosition);
                notifyItemRemoved(currentPosition);
                listener.onCartUpdated();
            }
        });
    }

    @Override
    public int getItemCount() {
        return cartItemList.size();
    }

    public static class CartViewHolder extends RecyclerView.ViewHolder {
        ImageView itemImage, removeButton;
        TextView itemName, itemPrice, quantity;
        Button increaseButton, decreaseButton;

        public CartViewHolder(@NonNull View itemView) {
            super(itemView);
            itemImage = itemView.findViewById(R.id.cart_item_image);
            itemName = itemView.findViewById(R.id.cart_item_name);
            itemPrice = itemView.findViewById(R.id.cart_item_price);
            quantity = itemView.findViewById(R.id.text_quantity);
            increaseButton = itemView.findViewById(R.id.button_increase);
            decreaseButton = itemView.findViewById(R.id.button_decrease);
            removeButton = itemView.findViewById(R.id.button_remove_item);
        }
    }
}
