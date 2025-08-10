<!DOCTYPE html>
<html>
<head>
    <title>Reset Your Password - Kantin Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #343a40;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background-color: #343a40;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .email-body {
            padding: 30px;
        }
        .btn-reset {
            background-color: #343a40;
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
            font-weight: 500;
            margin: 20px 0;
        }
        .email-footer {
            padding: 20px;
            text-align: center;
            background-color: #f1f1f1;
            font-size: 12px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="email-container">
            <div class="email-header">
                <i class="bi bi-shop-window" style="font-size: 2.5rem;"></i>
                <h2 class="mt-3 mb-0">Kantin Digital</h2>
            </div>
            
            <div class="email-body">
                <h3 class="mb-4">Reset Your Password</h3>
                <p>Hello,</p>
                <p>We received a request to reset your password for your Kantin Digital account. Click the button below to set a new password:</p>
                
                <div class="text-center">
                    <a href="{{ $link }}" class="btn-reset">
                        <i class="bi bi-key me-2"></i> Reset Password
                    </a>
                </div>
                
                <p class="mt-4">This link will expire in 60 minutes. If you didn't request a password reset, please ignore this email or contact support if you have questions.</p>
                
                <p class="mt-4">Thanks,<br>The Kantin Digital Team</p>
            </div>
            
            <div class="email-footer">
                <p>© {{ date('Y') }} Kantin Digital. All rights reserved.</p>
                <p>If you're having trouble with the button above, copy and paste the URL below into your web browser:</p>
                <p class="small text-break">{{ $link }}</p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>