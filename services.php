<?php
/**
 * Modernized Services Page - GoldWorku
 */
$page_title = "My Services";
include 'header.php';
?>

<section class="page-header" data-aos="fade-in">
    <div class="container text-center">
        <h1 class="page-title highlight">Professional Services</h1>
        <p class="page-subtitle text-muted">Building high-quality digital products for clients worldwide.</p>
    </div>
</section>

<section class="services-list py-5">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="service-card shadow-sm p-5 border-0 bg-white" style="border-radius: 30px;" data-aos="fade-up">
                    <div class="stats-icon bg-primary text-white mb-4"><i class="fas fa-laptop-code"></i></div>
                    <h3 class="h4 fw-bold">Web Development</h3>
                    <p class="text-muted small">Modern, responsive, and high-performance websites built with the latest technologies.</p>
                    <ul class="list-unstyled d-flex flex-column gap-2 mt-4 text-muted small">
                        <li><i class="fas fa-check text-primary me-2"></i> Custom Dashboards</li>
                        <li><i class="fas fa-check text-primary me-2"></i> Landing Pages</li>
                        <li><i class="fas fa-check text-primary me-2"></i> CMS Solutions</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card shadow-sm p-5 border-0 bg-white" style="border-radius: 30px;" data-aos="fade-up" data-aos-delay="100">
                    <div class="stats-icon bg-success text-white mb-4"><i class="fas fa-shopping-cart"></i></div>
                    <h3 class="h4 fw-bold">E-commerce</h3>
                    <p class="text-muted small">Scale your business with powerful online stores and secure payment gateways.</p>
                    <ul class="list-unstyled d-flex flex-column gap-2 mt-4 text-muted small">
                        <li><i class="fas fa-check text-success me-2"></i> Product Management</li>
                        <li><i class="fas fa-check text-success me-2"></i> Payment Integration</li>
                        <li><i class="fas fa-check text-success me-2"></i> Order Tracking</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card shadow-sm p-5 border-0 bg-white" style="border-radius: 30px;" data-aos="fade-up" data-aos-delay="200">
                    <div class="stats-icon bg-warning text-white mb-4"><i class="fas fa-mobile-alt"></i></div>
                    <h3 class="h4 fw-bold">Mobile Apps</h3>
                    <p class="text-muted small">Premium cross-platform mobile apps for iOS and Android with amazing UI/UX.</p>
                    <ul class="list-unstyled d-flex flex-column gap-2 mt-4 text-muted small">
                        <li><i class="fas fa-check text-warning me-2"></i> React Native App</li>
                        <li><i class="fas fa-check text-warning me-2"></i> User-centric UX/UI</li>
                        <li><i class="fas fa-check text-warning me-2"></i> Real-time Features</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="row g-4 justify-content-center mt-5">
            <div class="col-md-6 text-center py-5">
                <div class="bg-primary bg-opacity-10 p-5 rounded-pill shadow-lg border-0" data-aos="zoom-in">
                    <h2 class="h3 fw-bold mb-4">Ready to start a project?</h2>
                    <a href="weborder.php" class="btn btn-primary btn-lg shadow-lg">Order Development Now <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
