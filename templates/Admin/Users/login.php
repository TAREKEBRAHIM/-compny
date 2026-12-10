
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Login</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.2/dist/css/adminlte.min.css">
</head>

<body class="login-page bg-body-secondary">

    <div class="login-box">
        <div class="card card-outline card-primary">
            <div class="card-header text-center">
                <h3><b>Admin</b> Login</h3>
            </div>

            <?= $this->Form->create() ?>

            <div class="card-body">
                <p class="login-box-msg">Sign in to start your session</p>

                <?= $this->Form->control('username', [
                    'label' => false,
                    'placeholder' => 'Username',
                    'class' => 'form-control mb-3'
                ]) ?>

                <?= $this->Form->control('password', [
                    'type' => 'password',
                    'label' => false,
                    'placeholder' => 'Password',
                    'class' => 'form-control mb-3'
                ]) ?>

                <?= $this->Form->button('Sign In', [
                    'class' => 'btn btn-primary w-100'
                ]) ?>
            </div>

            <?= $this->Form->end() ?>
        </div>
    </div>

</body>
</html>
