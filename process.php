<?php
// Start output buffering for clean redirects
ob_start();

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

// Retrieve and sanitize form data using built-in functions
$item_name = isset($_POST['item_name']) ? trim($_POST['item_name']) : '';
$price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;

// Validate input using built-in functions
if (empty($item_name) || $price <= 0 || $quantity <= 0) {
    header('Location: index.php?error=invalid');
    exit();
}

// ============================================
// USER-DEFINED FUNCTIONS (Minimum 5)
// ============================================

/**
 * FUNCTION 1: Calculate Subtotal
 * @param float $price Price per item
 * @param int $quantity Number of items
 * @return float Subtotal amount
 */
function calculateSubtotal($price, $quantity) {
    return $price * $quantity;
}

/**
 * FUNCTION 2: Calculate Discount
 * @param float $subtotal Subtotal amount
 * @return float Discount amount
 */
function calculateDiscount($subtotal) {
    // 5% discount for purchases ₱1000 and above
    // 10% discount for purchases ₱5000 and above
    if ($subtotal >= 5000) {
        return $subtotal * 0.10; // 10% discount
    } elseif ($subtotal >= 1000) {
        return $subtotal * 0.05; // 5% discount
    }
    return 0; // No discount
}

/**
 * FUNCTION 3: Calculate Tax
 * @param float $amount Amount after discount
 * @return float Tax amount (12% VAT)
 */
function calculateTax($amount) {
    return $amount * 0.12; // 12% VAT
}

/**
 * FUNCTION 4: Calculate Final Amount
 * @param float $subtotal Subtotal amount
 * @param float $discount Discount amount
 * @param float $tax Tax amount
 * @return float Final amount to pay
 */
function calculateFinalAmount($subtotal, $discount, $tax) {
    $afterDiscount = $subtotal - $discount;
    return $afterDiscount + $tax;
}

/**
 * FUNCTION 5: Format Currency Output
 * @param float $amount Amount to format
 * @return string Formatted currency with peso sign
 */
function formatCurrency($amount) {
    return '₱ ' . number_format($amount, 2, '.', ',');
}

// ============================================
// PROCESS TRANSACTION USING FUNCTIONS
// ============================================

// Calculate using our user-defined functions
$subtotal = calculateSubtotal($price, $quantity);
$discount = calculateDiscount($subtotal);
$afterDiscount = $subtotal - $discount;
$tax = calculateTax($afterDiscount);
$finalAmount = calculateFinalAmount($subtotal, $discount, $tax);

// ============================================
// BUILT-IN PHP FUNCTIONS (Minimum 3)
// ============================================

// BUILT-IN 1: strtoupper() - Convert item name to uppercase
$item_name_upper = strtoupper($item_name);

// BUILT-IN 2: strlen() - Count characters in item name
$name_length = strlen($item_name);

// BUILT-IN 3: number_format() - Format numbers (used in formatCurrency)
// BUILT-IN 4: round() - Round values (additional built-in)
$rounded_subtotal = round($subtotal, 2);
$rounded_discount = round($discount, 2);
$rounded_tax = round($tax, 2);
$rounded_final = round($finalAmount, 2);

// BUILT-IN 5: date() - Add timestamp (additional built-in)
$transaction_time = date('Y-m-d H:i:s');

// BUILT-IN 6: ucwords() - Capitalize words (additional built-in)
$item_name_capitalized = ucwords(strtolower($item_name));

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRANSACTION SYSTEM > PROCESSING RESULT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>> TRANSACTION COMPLETE_</h1>
        
        <div class="success-message">
            > TRANSACTION PROCESSED SUCCESSFULLY
        </div>
        
        <div class="transaction-details">
            <h2>> TRANSACTION SUMMARY_</h2>
            
            <!-- Item Details -->
            <div class="detail-row">
                <span class="detail-label">> ITEM NAME:</span>
                <span class="detail-value"><?php echo $item_name_upper; ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">> PRICE PER UNIT:</span>
                <span class="detail-value"><?php echo formatCurrency($price); ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">> QUANTITY:</span>
                <span class="detail-value"><?php echo $quantity; ?></span>
            </div>
            
            <!-- Transaction Calculations -->
            <div class="detail-row">
                <span class="detail-label">> SUBTOTAL:</span>
                <span class="detail-value"><?php echo formatCurrency($subtotal); ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">> DISCOUNT:</span>
                <span class="detail-value">- <?php echo formatCurrency($discount); ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">> AFTER DISCOUNT:</span>
                <span class="detail-value"><?php echo formatCurrency($afterDiscount); ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">> TAX (12% VAT):</span>
                <span class="detail-value">+ <?php echo formatCurrency($tax); ?></span>
            </div>
            
            <!-- Final Amount (Highlighted) -->
            <div class="detail-row total-row">
                <span class="detail-label">> FINAL AMOUNT:</span>
                <span class="detail-value"><?php echo formatCurrency($finalAmount); ?></span>
            </div>
        </div>
        
        <!-- Additional Information using Built-in Functions -->
        <div class="info-box">
            <h3>> ADDITIONAL INFO_</h3>
            <p><strong>> Capitalized Name:</strong> <?php echo $item_name_capitalized; ?></p>
            <p><strong>> Name Length:</strong> <?php echo $name_length; ?> characters</p>
            <p><strong>> Rounded Subtotal:</strong> <?php echo formatCurrency($rounded_subtotal); ?></p>
            <p><strong>> Transaction Time:</strong> <?php echo $transaction_time; ?></p>
        </div>
        
        <div class="navigation">
            <a href="index.php">← PROCESS ANOTHER TRANSACTION</a>
        </div>
    </div>
</body>
</html>