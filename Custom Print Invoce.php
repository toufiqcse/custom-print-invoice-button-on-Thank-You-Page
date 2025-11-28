


// === Custom Print Invoice Button Shortcode === //
add_shortcode('print_invoice_button', function() {
    if (!is_order_received_page()) return '';

    // Get current order ID from the thank you page
    $order_id = isset($_GET['order-received']) ? intval($_GET['order-received']) : 0;

    if (!$order_id) return '';

    // Generate invoice URL (you can change this URL to any plugin-based invoice link)
    $invoice_url = wc_get_endpoint_url('view-order', $order_id, wc_get_page_permalink('myaccount'));

    // Button HTML
    $button_html = '
    <div style="text-align:center; margin-top:30px;">
        <a href="' . esc_url($invoice_url) . '?print_invoice=1" 
           target="_blank" 
           class="button alt" 
           style="background-color:#2d6cdf; color:#fff; padding:12px 24px; border-radius:8px; text-decoration:none; font-weight:600;">
           🧾 Print Invoice
        </a>
    </div>';

    return $button_html;
});














// === Handle Print Invoice View === //
// === Handle Print Invoice View (A4 with brand info + watermark + shipping charge) === //
add_action('template_redirect', function() {
    if (isset($_GET['print_invoice']) && $_GET['print_invoice'] == 1 && is_account_page()) {
        $order_id = get_query_var('view-order');
        if (!$order_id) return;

        $order = wc_get_order($order_id);
        if (!$order) return;

        // === Brand Info ===
        $brand_name    = "JSR Style Zone";
        $brand_phone   = "+8801817800069";
        $brand_address = "Bhatshala Union Mour, Sherpur Sadar, Bangladesh";
        $brand_logo    = "https://jsrstylezone.com/wp-content/uploads/2025/10/JSR-Style-Zone.png"; // <-- change to your real logo URL

        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Invoice - Order #<?php echo $order->get_id(); ?></title>
            <style>
                @page {
                    size: A4;
                    margin: 20mm;
                }

                body {
                    font-family: 'Arial', sans-serif;
                    color: #333;
                    background: #fff;
                    margin: 0;
                    padding: 0;
                }

                .invoice-container {
                    position: relative;
                    width: 210mm;
                    min-height: 297mm;
                    margin: 0 auto;
                    padding: 20mm;
                    background: #fff;
                    box-sizing: border-box;
                    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                }

                /* Watermark */
                .invoice-container::before {
                    content: "";
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    width: 300px;
                    height: 300px;
                    background: url('<?php echo $brand_logo; ?>') no-repeat center center;
                    background-size: contain;
                    opacity: 0.08;
                    transform: translate(-50%, -50%);
                    z-index: 0;
                }

                .brand-header {
                    text-align: center;
                    margin-bottom: 20px;
                    position: relative;
                    z-index: 2;
                }

                .brand-header img {
                    width: 100px;
                    height: auto;
                    margin-bottom: 10px;
                }

                .brand-header h2 {
                    margin: 5px 0 0 0;
                    font-size: 20px;
                    color: #222;
                }

                .brand-header p {
                    margin: 2px 0;
                    font-size: 13px;
                    color: #555;
                }

                h3 {
                    text-align: center;
                    margin-top: 0;
                    position: relative;
                    z-index: 2;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 20px;
                    position: relative;
                    z-index: 2;
                }

                table, th, td {
                    border: 1px solid #ccc;
                }

                th, td {
                    padding: 8px 10px;
                    text-align: left;
                }

                .total {
                    text-align: right;
                    font-size: 1.1em;
                    font-weight: bold;
                    margin-top: 20px;
                    position: relative;
                    z-index: 2;
                }

                .print-btn {
                    text-align: center;
                    margin-top: 30px;
                    position: relative;
                    z-index: 2;
                }

                .print-btn button {
                    background: #2d6cdf;
                    color: #fff;
                    border: none;
                    padding: 10px 25px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-weight: 600;
                    transition: 0.3s;
                }

                .print-btn button:hover {
                    background: #1d4bb8;
                }

                @media print {
                    .print-btn {
                        display: none;
                    }
                    .invoice-container {
                        box-shadow: none;
                        padding: 10mm;
                    }
                }
            </style>
        </head>
        <body>
            <div class="invoice-container">
                <div class="brand-header">
                    <img src="<?php echo $brand_logo; ?>" alt="Brand Logo">
                    <h2><?php echo $brand_name; ?></h2>
                    <p><?php echo $brand_address; ?></p>
                    <p>📞 <?php echo $brand_phone; ?></p>
                </div>

                <h3>🧾 Invoice for Order #<?php echo $order->get_id(); ?></h3>

                <p><strong>Customer Name:</strong> <?php echo $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(); ?></p>
                <p><strong>Address:</strong> <?php echo $order->get_billing_address_1() . ', ' . $order->get_billing_city(); ?></p>
                <p><strong>Date:</strong> <?php echo wc_format_datetime($order->get_date_created()); ?></p>

                <hr>

                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order->get_items() as $item): ?>
                            <tr>
                                <td><?php echo $item->get_name(); ?></td>
                                <td><?php echo $item->get_quantity(); ?></td>
                                <td><?php echo wc_price($item->get_total()); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="total">
                    <?php if ($order->get_shipping_total() > 0): ?>
                        <p>Shipping Charge: <?php echo wc_price($order->get_shipping_total()); ?></p>
                    <?php endif; ?>
                    <p>Total Amount: <?php echo $order->get_formatted_order_total(); ?></p>
                </div>

                <div class="print-btn">
                    <button onclick="window.print()">🖨 Print Invoice</button>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
});
