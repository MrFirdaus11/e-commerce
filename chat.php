<?php
session_start();
require_once 'config/koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Customer Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }
        #chat-box {
            border: 1px solid #ccc;
            height: 400px;
            overflow-y: scroll;
            padding: 10px;
            background-color: #ffffff;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .message {
            margin-bottom: 10px;
        }
        .message strong {
            color: #007bff;
        }
        .message p {
            margin: 0;
        }
        .input-group {
            position: fixed;
            bottom: 20px;
            left: 20px;
            right: 20px;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <h2 class="mb-4">Chat Customer Service</h2>
        <div id="chat-box">
            <!-- Pesan akan ditampilkan di sini -->
        </div>
        <form id="chat-form" class="input-group mt-3">
            <input type="text" class="form-control" id="message" placeholder="Ketik pesan..." required>
            <button class="btn btn-primary" type="submit">Kirim</button>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            const chatBox = $('#chat-box');

            // Fungsi untuk mengupdate chat
            function updateChat() {
                $.ajax({
                    url: 'get_messages.php',
                    method: 'GET',
                    success: function(data) {
                        chatBox.html(data);
                        chatBox.scrollTop(chatBox[0].scrollHeight);
                    }
                });
            }

            // Kirim pesan
            $('#chat-form').on('submit', function(e) {
                e.preventDefault();
                const message = $('#message').val();
                $.ajax({
                    url: 'send_message.php',
                    method: 'POST',
                    data: { message: message },
                    success: function() {
                        $('#message').val('');
                        updateChat();
                    }
                });
            });

            // Update chat setiap 2 detik
            setInterval(updateChat, 2000);
        });
    </script>
</body>
</html> 