<?php
/**
 * Modernized Web Order Page - GoldWorku
 */
$page_title = "Order Development";
include 'header.php';
?>

<section class="page-header" data-aos="fade-in">
    <div class="container text-center">
        <h1 class="page-title highlight">Start Your Project</h1>
        <p class="page-subtitle text-muted">Fill out the brief and get a custom quote for your development project.</p>
    </div>
</section>

<section class="order-section py-5">
    <div class="container">
        <div class="row g-5 justify-content-center">
            <div class="col-md-9 col-lg-8">
                <div class="contact-form shadow-lg p-5 border-0 bg-white" style="border-radius: 40px;" data-aos="fade-up">
                    <h2 class="h3 mb-4 fw-bold">Project Requirements</h2>
                    <form id="orderForm">
                        <div class="row g-4">
                            <!-- Section 1 -->
                            <div class="col-md-6 mt-4">
                                <label class="form-label text-muted small fw-bold">Full Name</label>
                                <input type="text" name="name" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" required>
                            </div>
                            <div class="col-md-6 mt-4">
                                <label class="form-label text-muted small fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" required>
                            </div>
                            <div class="col-md-6 mt-4">
                                <label class="form-label text-muted small fw-bold">Phone Number</label>
                                <input type="tel" name="phone" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" required>
                            </div>
                            <div class="col-md-6 mt-4">
                                <label class="form-label text-muted small fw-bold">Service Type</label>
                                <select name="service" class="form-select bg-light border-0 p-3" style="border-radius: 12px;" required>
                                    <option value="" disabled selected>Select Service...</option>
                                    <option value="Landing Page">Landing Page</option>
                                    <option value="Business Website">Business Website</option>
                                    <option value="E-commerce Store">E-commerce Store</option>
                                    <option value="Web Dashboard">Web Dashboard</option>
                                    <option value="Mobile App">Mobile App</option>
                                </select>
                            </div>
                            
                            <!-- Features -->
                            <div class="col-12 mt-5">
                                <h4 class="h6 mb-3 text-dark fw-bold">Key Project Features</h4>
                                <div class="d-flex flex-wrap gap-4 pt-2">
                                    <div class="form-check d-flex align-items-center gap-2">
                                        <input class="form-check-input" type="checkbox" name="features[]" value="Responsive Design" id="f1">
                                        <label class="form-check-label pt-1" for="f1">Responsive Design</label>
                                    </div>
                                    <div class="form-check d-flex align-items-center gap-2">
                                        <input class="form-check-input" type="checkbox" name="features[]" value="CMS Integration" id="f2">
                                        <label class="form-check-label pt-1" for="f2">CMS Integration</label>
                                    </div>
                                    <div class="form-check d-flex align-items-center gap-2">
                                        <input class="form-check-input" type="checkbox" name="features[]" value="Payment Gateway" id="f3">
                                        <label class="form-check-label pt-1" for="f3">Payment Gateway</label>
                                    </div>
                                    <div class="form-check d-flex align-items-center gap-2">
                                        <input class="form-check-input" type="checkbox" name="features[]" value="SEO/Optimization" id="f4">
                                        <label class="form-check-label pt-1" for="f4">SEO/Optimization</label>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Details -->
                            <div class="col-md-6 mt-5 pt-3">
                                <label class="form-label text-muted small fw-bold">Estimated Budget</label>
                                <input type="text" name="budget" placeholder="e.g. $500 - $1500" class="form-control bg-light border-0 p-3" style="border-radius: 12px;">
                            </div>
                            <div class="col-md-6 mt-5 pt-3">
                                <label class="form-label text-muted small fw-bold">Estimated Timeline</label>
                                <input type="text" name="timeline" placeholder="e.g. 2 weeks" class="form-control bg-light border-0 p-3" style="border-radius: 12px;">
                            </div>
                            
                            <div class="col-12 mt-4 pt-3">
                                <label class="form-label text-muted small fw-bold">Project Brief & Description</label>
                                <textarea name="description" rows="5" placeholder="Tell me more about your project goals..." class="form-control bg-light border-0 p-3" style="border-radius: 12px;" required></textarea>
                            </div>
                            <div class="col-12 mt-4 pt-3">
                                <label class="form-label text-muted small fw-bold">Reference Website Link (Optional)</label>
                                <input type="url" name="reference" placeholder="https://" class="form-control bg-light border-0 p-3" style="border-radius: 12px;">
                            </div>
                            <div class="col-12 mt-5 text-center">
                                <button type="submit" class="btn btn-primary shadow-lg btn-lg px-5 w-100">Submit Project Request <i class="fas fa-rocket ms-2"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="p-4 bg-primary bg-opacity-10 rounded-pill text-center mb-4 border-0">
                    <h5 class="h6 mb-2 fw-bold text-primary">Fast Delivery</h5>
                    <p class="text-muted small mb-0">Get your project started within 24 hours.</p>
                </div>
                <div class="p-4 bg-success bg-opacity-10 rounded-pill text-center border-0">
                    <h5 class="h6 mb-2 fw-bold text-success">Secure Quality</h5>
                    <p class="text-muted small mb-0">Modern standards & secure code built for growth.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
