<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter ID</title>
</head>
<body>
    <script>
        // Use JavaScript to prompt the user for the ID
        var id = prompt("Please enter your ID:");
        
        // Redirect the user to another page with the ID in the URL
        window.location.href = "userApps.php?id=" + id;
    </script>
</body>
</html>
