<?php

namespace App\Services;

use App\Models\User;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Purchase;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    // Low Stock Alert Email
    public function sendLowStockAlert($products)
    {
        $to = config('mail.from.address');
        $subject = 'Low Stock Alert - Inventory System';
        
        $message = "The following products have low stock levels:\n\n";
        
        foreach ($products as $product) {
            $message .= "- {$product->name} (Stock: {$product->stock_quantity})\n";
        }
        
        $message .= "\nPlease restock these items as soon as possible.";
        
        Mail::raw($message, function($message) use ($to, $subject) {
            $message->to($to)
                    ->subject($subject);
        });
    }

    // Sale Confirmation Email
    public function sendSaleConfirmation($sale)
    {
        $to = $sale->customer ? $sale->customer->email : config('mail.from.address');
        $subject = 'Sale Confirmation - Invoice #' . $sale->id;
        
        $message = "Dear Customer,\n\n";
        $message .= "Your sale has been confirmed.\n\n";
        $message .= "Invoice #: {$sale->id}\n";
        $message .= "Date: {$sale->sale_date}\n";
        $message .= "Total Amount: Rs. " . number_format($sale->total_amount, 2) . "\n\n";
        $message .= "Thank you for your business!\n";
        
        Mail::raw($message, function($message) use ($to, $subject) {
            $message->to($to)
                    ->subject($subject);
        });
    }

    // Purchase Confirmation Email
    public function sendPurchaseConfirmation($purchase)
    {
        $to = $purchase->supplier ? $purchase->supplier->email : config('mail.from.address');
        $subject = 'Purchase Confirmation - Invoice #' . $purchase->id;
        
        $message = "Dear Supplier,\n\n";
        $message .= "Your purchase order has been confirmed.\n\n";
        $message .= "Invoice #: {$purchase->id}\n";
        $message .= "Date: {$purchase->purchase_date}\n";
        $message .= "Total Cost: Rs. " . number_format($purchase->total_cost, 2) . "\n\n";
        $message .= "Thank you for your business!\n";
        
        Mail::raw($message, function($message) use ($to, $subject) {
            $message->to($to)
                    ->subject($subject);
        });
    }

    // Admin Notification
    public function sendAdminNotification($message)
    {
        $to = config('mail.from.address');
        $subject = 'Admin Notification - Inventory System';
        
        Mail::raw($message, function($message) use ($to, $subject) {
            $message->to($to)
                    ->subject($subject);
        });
    }
}