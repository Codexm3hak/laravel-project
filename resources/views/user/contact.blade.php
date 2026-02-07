@extends('user.layout')

@section('content')


  <section class="py-5 text-center bg-black">
        <div class="container">
            <h1 class="display-4 fw-bold">Contact Us</h1>
            <p class="lead text-white">Schedule a confidential consultation.</p>
        </div>
    </section>

    <section class="py-5" style="background-color: #050505;">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <form id="contactForm" class="p-4 border border-secondary rounded" style="background-color: #111;">
                        <h3 class="mb-4 text-gold">Get in Touch</h3>
                        <div class="mb-3">
                            <label for="name" class="form-label text-white">Full Name</label>
                            <input type="text" class="form-control" id="name" placeholder="John Doe" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label text-white">Email Address</label>
                            <input type="email" class="form-control" id="email" placeholder="name@example.com" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label text-white">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" placeholder="+1 (555) 000-0000" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label text-white">Case Details</label>
                            <textarea class="form-control" id="message" rows="5"
                                placeholder="Briefly describe your legal matter..." ></textarea>
                        </div>
                        <button type="submit" class="btn btn-gold w-100">Send Message</button>
                    </form>
                </div>
                <div class="col-lg-6">
                    <div class="h-100 d-flex flex-column justify-content-center ps-lg-5">
                        <div class="mb-5">
                            <img src="{{ asset('asset/images/contact-law.png') }}" alt="Legal Advocacy"
                                class="img-fluid rounded mb-4 shadow-lg border border-secondary"
                                style="max-height: 400px; width: 100%; object-fit: cover;">
                            <h4 class="text-gold mb-3">Our Office</h4>
                            <p class="text-white"><i class="fas fa-map-marker-alt text-gold me-2"></i> 123 Legal Avenue,
                                Suite 100, New York, NY 10001</p>
                            <p class="text-white"><i class="fas fa-phone text-gold me-2"></i> +1 (555) 123-4567</p>
                            <p class="text-white"><i class="fas fa-envelope text-gold me-2"></i> contact@lexjustitia.com
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

     <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border-gold">
                <div class="modal-header border-bottom border-secondary">
                    <h5 class="modal-title text-gold" id="successModalLabel"><i
                            class="fas fa-check-circle me-2"></i>Message Sent</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fas fa-paper-plane text-gold fa-3x mb-3"></i>
                    <p class="lead mb-0">Your message has been sent successfully!</p>
                    <p class="small text-muted mt-2">Our legal team will review your case and contact you shortly.</p>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-gold px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Store submitted data in a variable as requested
        let lastSubmittedData = null;

        document.getElementById('contactForm').addEventListener('submit', function (e) {
            e.preventDefault();

            // Capture data into an object
            const formData = {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                message: document.getElementById('message').value,
                // submittedAt: new Date().toLocaleString()
            };

            // Save to variable
            lastSubmittedData = formData;

            // Log for verification
            console.log('Form data captured in variable:', lastSubmittedData);

            // Show success popup (Bootstrap Modal)
            const successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();

            // Reset form
            this.reset();
        });
    </script>
@endsection