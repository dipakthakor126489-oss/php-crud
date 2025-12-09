<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Image Upload Form</title>
    <style>
    * {
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
    }

    body {
        background: linear-gradient(135deg, #74ebd5, #ACB6E5);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .upload-form {
        background: white;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        max-width: 400px;
        width: 100%;
        text-align: center;
    }

    .upload-form h2 {
        margin-bottom: 20px;
        color: #333;
    }

    .upload-form label {
        display: block;
        margin-bottom: 10px;
        font-weight: 500;
        color: #555;
    }

    .upload-form input[type="file"] {
        border: 2px dashed #ccc;
        padding: 15px;
        width: 100%;
        border-radius: 8px;
        margin-bottom: 20px;
        cursor: pointer;
        transition: border-color 0.3s;
    }

    .upload-form input[type="file"]:hover {
        border-color: #888;
    }

    .upload-form input[type="submit"] {
        background-color: #4e91fc;
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .upload-form input[type="submit"]:hover {
        background-color: #256eff;
    }

    @media (max-width: 500px) {
        .upload-form {
            padding: 20px;
        }
    }
    </style>
</head>

<body>

    <form class="upload-form" action="img_backend.php" method="post" enctype="multipart/form-data">

        <h2>Upload an Image</h2>

        <label>Select image to upload:</label>

        <input type="file" name="pro_image" accept="image/*" required>

        <input type="submit" name="submit_btn" value="Upload Image">

    </form>

</body>

</html>