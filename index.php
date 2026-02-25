<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRANSACTION SYSTEM > INPUT FORM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>> TRANSACTION INPUT FORM_</h1>
        
        <form action="process.php" method="POST">
            <div class="form-group">
                <label for="item_name">> ITEM NAME:</label>
                <input type="text" id="item_name" name="item_name" 
                       placeholder="ENTER ITEM NAME" required>
            </div>
            
            <div class="form-group">
                <label for="price">> PRICE (₱):</label>
                <input type="number" id="price" name="price" 
                       step="0.01" min="0.01" placeholder="0.00" required>
            </div>
            
            <div class="form-group">
                <label for="quantity">> QUANTITY:</label>
                <input type="number" id="quantity" name="quantity" 
                       min="1" placeholder="1" required>
            </div>
            
            <button type="submit" class="btn">> PROCESS TRANSACTION_</button>
        </form>
        
    </div>
</body>
</html>