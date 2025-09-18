<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #cfdafe;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-card {
            background: #fff;
            border-radius: 30px;
            padding: 40px;
            width: 380px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        }
        .login-card h4 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .form-control {
            background-color: #cfdafe;
            border: none;
            border-radius: 8px;
        }
        .btn-login {
            background-color: #cfdafe;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            width: 100%;
        }
        .btn-login:hover {
            background-color: #aebdfc;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h4><i>Login</i></h4>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('auth/login'); ?>" method="post">
            
            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" name="email" id="email" class="form-control" required>
            </div>
            
            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-login">Sign In</button>
        </form>
    </div>

</body>
</html>
