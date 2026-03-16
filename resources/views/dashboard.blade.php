<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>

       <div class="container-fluid" style="min-height: 100vh; background-color: #f0f2f5; padding-top: 50px;">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                        
                        <div class="text-center py-5" style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);">
                            <div class="bg-white rounded-circle d-inline-block p-3 mb-3 shadow-sm">
                                <span style="font-size: 2rem; color: #4e73df; font-weight: bold;">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                            </div>
                            <h2 class="text-white m-0" style="font-weight: 700;">Welcome!</h2>
                        </div>

                        <div class="card-body p-4 text-center">
                            <h4 class="mb-1" style="color: #333;">{{ auth()->user()->name }}</h4>
                            <p class="text-muted mb-4">{{ auth()->user()->email }}</p>
                            
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-primary border-0 py-2 mb-2" style="background-color: #f8f9fc; border-radius: 10px;">
                                    View Profile Settings
                                </button>

                                <form method="POST" action="/logout">
                                    @csrf
                                    <button type="submit" class="btn btn-danger w-100 py-2 fw-bold shadow-sm" 
                                            style="border-radius: 10px; background-color: #e74a3b; border: none;">
                                        Logout from Session
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-white border-0 py-3 text-center">
                            <small class="text-muted">CPAMA Car Rental & Service Management</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </body>
</html>