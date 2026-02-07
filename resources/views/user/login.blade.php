@extends('user.layout')

@section('content')

 <div class="d-flex align-items-center justify-content-center py-5"
        style="min-height: 80vh; background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('hero-bg.png'); background-size: cover;">
        <div class="login-card rounded text-center">
            <div class="mb-4">
                <a href="index.html" class="text-decoration-none">
                    <i class="fas fa-scale-balanced fa-2x text-gold mb-2"></i>
                    <h2 class="h4 text-white">LEX & JUSTITIA</h2>
                </a>
                <p class="text-muted small">Secure Client Portal</p>
            </div>
            <form id="loginForm">
                <div class="mb-3 text-start">
                    <label for="email" class="form-label text-muted small">Email Address</label>
                    <input type="email" class="form-control" id="email" placeholder="name@example.com" required>
                </div>
                <div class="mb-3 text-start">
                    <label for="password" class="form-label text-muted small">Password</label>
                    <input type="password" class="form-control" id="password" placeholder="••••••••" required>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember">
                        <label class="form-check-label text-muted small" for="remember">Remember me</label>
                    </div>
                    <a href="#" class="text-gold small">Forgot password?</a>
                </div>
                <button type="submit" class="btn btn-gold w-100 py-2">Access Portal</button>
            </form>
            <div class="mt-4 border-top border-secondary pt-3">
                <p class="text-muted small mb-0">Don't have an account? <a href="contact.html" class="text-gold">Contact
                        Support</a></p>
            </div>
        </div>

        <!-- Success Modal -->
        <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-dark text-white border-gold">
                    <div class="modal-header border-bottom border-secondary">
                        <h5 class="modal-title text-gold" id="successModalLabel"><i
                                class="fas fa-check-circle me-2"></i>Login Successful</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center py-4">
                        <i class="fas fa-user-check text-gold fa-3x mb-3"></i>
                        <p class="lead mb-0">Identity Verified Successfully!</p>
                        <p class="small text-muted mt-2">Redirecting to your secure legal dashboard...</p>
                    </div>
                    <div class="modal-footer border-top border-secondary">
                        <button type="button" class="btn btn-gold px-4" data-bs-dismiss="modal">Proceed</button>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            // Store login data in a variable for local tracking
            let lastLoginAttempt = null;

            document.getElementById('loginForm').addEventListener('submit', function (e) {
                e.preventDefault();

                // Capture data
                const loginData = {
                    email: document.getElementById('email').value,
                    // Note: In a real app, we wouldn't store/log passwords, but capturing for demonstration as requested
                    password: document.getElementById('password').value,
                    timestamp: new Date().toLocaleString()
                };

                // Save to variable
                lastLoginAttempt = loginData;

                // Log for verification
                console.log('Login attempt captured in variable:', lastLoginAttempt);

                // Show success popup
                const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();

                // Reset form
                this.reset();
            });
        </script>

@endsection