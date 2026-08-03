<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars(html_lang()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(__('app_name')); ?> - <?php echo htmlspecialchars(__('admin_login')); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            flex: 1 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .site-footer {
            flex: 0 0 auto;
            margin-top: 0;
            padding-top: 8px;
        }
        
        .login-form {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
            position: relative;
        }

        .lang-switcher-top {
            position: absolute;
            top: 16px;
            right: 16px;
        }
        
        .login-form h2 {
            color: #667eea;
            margin-bottom: 24px;
            font-size: 26px;
            font-weight: bold;
        }
        
        .system-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 28px;
        }
        
        .system-info h3 {
            margin-bottom: 8px;
            font-size: 18px;
        }
        
        .system-info p {
            opacity: 0.9;
            font-size: 13px;
            line-height: 1.4;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }
        
        .form-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        
        .btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 15px;
            text-decoration: none;
            display: inline-block;
            box-sizing: border-box;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102,126,234,0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
            box-shadow: 0 10px 30px rgba(108,117,125,0.4);
        }

        .btn-link-manual {
            display: inline-block;
            margin-top: 8px;
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-link-manual:hover {
            text-decoration: underline;
        }
        
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 24px 0;
            color: #666;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e1e5e9;
        }
        
        .divider span {
            padding: 0 20px;
            font-size: 14px;
        }
        
        .footer {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid #e1e5e9;
            color: #999;
            font-size: 12px;
        }

        .lang-switcher {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
        }

        .lang-switcher .lang-btn {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            padding: 2px 4px;
            border-radius: 4px;
        }

        .lang-switcher .lang-btn.active {
            background: rgba(102,126,234,0.15);
            color: #4c5fd5;
        }

        .lang-switcher .lang-sep {
            color: #ccc;
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: 10px;
            }
            
            .login-form {
                padding: 30px 20px;
            }
            
            .login-form h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-form">
            <?php echo lang_switcher_html('lang-switcher-top'); ?>

            <h2><?php echo htmlspecialchars(__('admin_login')); ?></h2>
            
            <div class="system-info">
                <h3><?php echo htmlspecialchars(__('app_name')); ?></h3>
                <p><?php echo htmlspecialchars(__('app_tagline')); ?></p>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['logout']) && $_GET['logout'] == '1'): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars(__('logout_success')); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="index.php?page=login&action=login">
                <div class="form-group">
                    <label for="username"><?php echo htmlspecialchars(__('username')); ?></label>
                    <input type="text" id="username" name="username" required 
                           placeholder="<?php echo htmlspecialchars(__('username_placeholder')); ?>" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : 'admin'; ?>" autocomplete="username">
                </div>
                
                <div class="form-group">
                    <label for="password"><?php echo htmlspecialchars(__('password')); ?></label>
                    <input type="password" id="password" name="password" required 
                           placeholder="<?php echo htmlspecialchars(__('password_placeholder')); ?>" value="<?php echo isset($_POST['password']) ? '' : 'admin123'; ?>" autocomplete="current-password">
                </div>
                
                <button type="submit" class="btn"><?php echo htmlspecialchars(__('login_button')); ?></button>
            </form>
            
            <div class="divider">
                <span><?php echo htmlspecialchars(__('or')); ?></span>
            </div>
            
            <a href="index.php?page=owner" class="btn btn-secondary"><?php echo htmlspecialchars(__('owner_self_query')); ?></a>

            <a href="index.php?page=manual" class="btn-link-manual"><?php echo htmlspecialchars(__('nav_manual')); ?> →</a>
            
            <div class="footer">
                <p><?php echo htmlspecialchars(__('version')); ?></p>
            </div>
        </div>
    </div>
    
    <script>
        document.getElementById('username').focus();
        
        document.querySelector('form').addEventListener('submit', function() {
            const btn = document.querySelector('form .btn');
            btn.textContent = <?php echo json_encode(__('logging_in'), JSON_UNESCAPED_UNICODE); ?>;
            btn.disabled = true;
        });
    </script>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
