<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
            <div class="card shadow-sm p-4" style="width: 300px; height: 550px; border-radius: 10px; border: none;">
                <h2 class="text-center mb-4" style="color: #333; font-weight: 600;">
                    Create Account
                </h2>

                <form method="POST" action="/register">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Full Name</label>
                        <input name="name" class="form-control" placeholder="Enter your name" required 
                            style="border-radius: 8px; padding: 10px;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Address</label>
                        <input name="email" type="email" class="form-control" placeholder="name@example.com" required 
                            style="border-radius: 8px; padding: 10px;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Password</label>
                        <input name="password" type="password" class="form-control" placeholder="••••••••" required 
                            style="border-radius: 8px; padding: 10px;">
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Confirm Password</label>
                        <input name="password_confirmation" type="password" class="form-control" placeholder="••••••••" required 
                            style="border-radius: 8px; padding: 10px;">
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" 
                            style="border-radius: 8px; background-color: #4e73df; border: none;">
                        Register
                    </button>
                    
                    <p class="text-center mt-3 small text-muted">
                        Already have an account? <a href="/login" class="text-decoration-none">Login</a>
                    </p>
                </form>

            </div>
        </div>
    </body>
</html>