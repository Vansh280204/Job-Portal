<!DOCTYPE html>
<html>
<head>
    <title>Facebook - User Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .profile-header img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
        }

        .profile-header h2 {
            margin-top: 10px;
        }

        .profile-info {
            margin-bottom: 20px;
        }

        .profile-info label {
            display: block;
            font-weight: bold;
        }

        .profile-info p {
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="profile-header">
            <img src="profile_picture.jpg" alt="Profile Picture">
            <h2>John Doe</h2>
        </div>
        <div class="profile-info">
            <label>Email:</label>
            <p>johndoe@example.com</p>
        </div>
        <div class="profile-info">
            <label>Date of Birth:</label>
            <p>January 1, 1990</p>
        </div>
        <div class="profile-info">
            <label>Location:</label>
            <p>New York, USA</p>
        </div>
        <div class="profile-info">
            <label>About Me:</label>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
        </div>
    </div>
</body>
</html>