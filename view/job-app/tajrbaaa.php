<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Image</title>
</head>
<body>
    <h2>Upload Image</h2>
    <form id="upload-form" method="post" enctype="multipart/form-data">
        <input type="file" name="image" accept="image/*">
        <button type="button" onclick="uploadImage()">Upload</button>
    </form>

    <?php
    // Check if form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["image"])) {
        // Define the file path of the image to be uploaded
        $file_path = $_FILES["image"]["tmp_name"];

        // Imagga API credentials
        $api_credentials = array(
            'key' => 'acc_b072e1b5bf5f1c4',
            'secret' => 'cb1c14051434a405d5fb4f57140a4953'
        );

        // Initialize cURL session
        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, "https://api.imagga.com/v2/text");
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_USERPWD, $api_credentials['key'].':'.$api_credentials['secret']);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_POST, 1);

        // Set the POST fields (image file)
        $fields = [
            'image' => new \CurlFile($file_path, 'image/jpeg', 'image.jpg')
        ];
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);

        // Execute the cURL request
        $response = curl_exec($ch);

        // Close cURL session
        curl_close($ch);

        // Decode the JSON response
        $json_response = json_decode($response);

        // Display the text data extracted from the image
        if (isset($json_response->result->text[0]->data)) {
            echo "<h3>Text Extracted from Image:</h3>";
            echo "<p>" . $json_response->result->text[0]->data . "</p>";
        } else {
            echo "<p>No text found in the uploaded image.</p>";
        }
    }
    ?>

    <script>
        function uploadImage() {
            document.getElementById('upload-form').submit();
        }
    </script>
</body>
</html>
