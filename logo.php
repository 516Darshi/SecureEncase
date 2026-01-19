<?php
session_start();

// Check if logout button is clicked
if (isset($_POST['logout'])) {
    // Destroy session
    session_destroy();
    // Redirect to login page
    header("Location: Welcome.html");
    exit; // Ensure script stops executing after redirect
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header Example</title>
    <style>
        /* CSS for header */
        header {
            background-color: #333;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* CSS for logo */
        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        /* CSS for logout button */
        .logout-btn {
            background-color: #c0392b;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
        }

        .logout-btn:hover {
            background-color: #e74c3c;
        }
    </style>
</head>
<body>
    <header>
        <!-- Logo at the left -->
        <div class="logo">Your Logo</div>
        <!-- Logout button at the right -->
        <form method="post">
            <button type="submit" class="logout-btn" name="logout">Logout</button>
        </form>
    </header>
    <!-- Your content goes here -->
   
    
</body>
</html>
