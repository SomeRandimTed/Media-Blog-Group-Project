
<!DOCTYPE html>
<html>
<head>
    <title>Create a Post</title>

    <style>
        body {
            font-family: Verdana, Arial, sans-serif;
            background-color:#121212;
            color: #e4e6eb;
            margin: 30px;
        }

        h1 {
            color: #e4e6eb;
        }

        form {
            background-color: #1e1e1e;
            border: 1px solid #333333;
            border-radius: 4px;
            padding: 20px;
            max-width: 600px;
        }

        input, textarea {
            background-color: #121212;
            color: #e4e6eb;
            border: 1px solid #333333;
            border-radius: 4px;
            padding: 10px;
            width: 95%;
            font-family: Verdana, Arial, sans-serif;
        }

        textarea {
            min-height: 120px;
        }

        label {
            color: #e4e6eb;
        }

        button {
            background-color: #4ea8de;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 10px 15px;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.85;
        }
    </style>
</head>
<body>

    <h1>Create a New Post</h1>

    <form action="submit_thread.php" method="POST">

        <label>Title:</label>
        <input type="text" name="title" maxlength="150" required>

        <br><br>

        <label>Content:</label>
        <textarea name="content" required></textarea>

        <br><br>

        <label>Reference URL (optional):</label>
        <input type="url" name="reference_url">

        <br><br>

        <button type="submit">Publish Post</button>

    </form>

</body>
</html>
