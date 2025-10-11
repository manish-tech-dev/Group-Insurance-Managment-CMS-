<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Our Platform - Account Created</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .email-container {
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 5px;
            overflow: hidden;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        .logo {
            max-width: 120px;
            height: auto;
            margin-bottom: 10px;
        }
        .content {
            padding: 25px;
        }
        .credentials-box {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 3px;
            padding: 15px;
            margin: 15px 0;
        }
        .credential-item {
            margin: 8px 0;
        }
        .credential-label {
            font-weight: bold;
            color: #495057;
        }
        .credential-value {
            color: #007bff;
            font-family: monospace;
        }
        .login-button {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 3px;
            font-weight: bold;
            margin: 15px 0;
        }
        .login-button:hover {
            background-color: #0056b3;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: center;
            color: #6c757d;
            border-top: 1px solid #ddd;
            font-size: 12px;
        }
        .security-note {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 3px;
            padding: 10px;
            margin: 15px 0;
            color: #856404;
            font-size: 14px;
        }
    </style>
</head>
@php
    $userName = $emailValue['userName'];
    $email = $emailValue['email'];
    $password = $emailValue['password'];
    $CompanyName = $emailValue['CompanyName'];
@endphp
<body>
    <div class="email-container">
        <div class="header">
            <img src="{{ asset('images/fondostech_logo.webp') }}" alt="Company Logo" class="logo">
            <h2 style="margin: 0; color: #333;">Welcome to Our Platform!</h2>
        </div>
        
        <div class="content">
            <p>Dear <strong>{{ ucwords($userName) }}</strong>,</p>
            
            <p>Welcome to <strong>{{ strtoupper($CompanyName) }}</strong>! Your employee account has been successfully created and you can now access our platform to manage your insurance benefits and employee information.</p>
            
            <div class="credentials-box">
                <h3 style="margin-top: 0; color: #495057;">Login Credentials</h3>
                <div class="credential-item">
                    <span class="credential-label">Email:</span> {{ $email }}
                </div>
                <div class="credential-item">
                    <span class="credential-label">Password:</span> {{ $password }}
                </div>
            </div>
            
            <div class="security-note">
                <strong>Security Notice:</strong> Please change your password after your first login for security purposes.
            </div>
            
            <div style="text-align: center;">
                <a href="{{ url('login') }}" class="login-button" style="text-decoration: none; color: white;">Login to Your Account</a>
            </div>
            
            <p>As an employee, you will have access to view and manage your personal information, insurance benefits, and other employee-related features on our platform.</p>
            
            <p>If you have any questions or need assistance, please contact our support team.</p>
            
            <p>We're excited to have you as part of our team!</p>
            <br>    
            <p><strong>Best Regards,</strong><p>
            <p>The <strong>FondosTech(GMC)</strong> Team</p>
            </div>
        
        <div class="footer">
            <p style="margin-top: 10px;">
                This is an automated message. Please do not reply to this email.
            </p>
        </div>
    </div>
</body>
</html>
