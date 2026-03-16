<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
            <div class="card shadow-sm p-4" style="width: 300px; height: 450px; border-radius: 10px; border: none;">
                <div class="text-center mb-4">
                    <h2 style="color: #333; font-weight: 600;">Welcome Back</h2>
                    <p class="text-muted small">Please enter your details to sign in</p>
                </div>
                <form method="POST" action="/login">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input name="email" type="email" placeholder="Email" required class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input name="password" type="password" placeholder="Password" required class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="border-radius: 8px; background-color: #4e73df; border: none; transition: 0.3s;">
                        Login
                    </button>

                    <hr class="my-4" style="color: #eee;">

                    <p class="text-center mb-0 small text-muted">
                        Don't have an account? <a href="/register" class="text-decoration-none fw-bold" style="color: #4e73df;">Register here</a>
                    </p>
                </form>
            </div>
        </div>
    </body>
</html>
    </body>
</html>