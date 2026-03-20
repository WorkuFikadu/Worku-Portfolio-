<?php
/**
 * Modernized Contact Page - GoldWorku
 */
$page_title = "Contact Me";
include 'header.php';
?>

<section class="page-header" data-aos="fade-in">
    <div class="container text-center">
        <h1 class="page-title highlight">Let's Connect</h1>
        <p class="page-subtitle text-muted">Ready to bring your vision to life? Get in touch and let's start a conversation.</p>
    </div>
</section>

<section class="contact-section py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-md-5">
                <div class="contact-info shadow-sm p-5 border-0 bg-white" style="border-radius: 30px;" data-aos="fade-right">
                    <h2 class="h3 mb-4 fw-bold">Contact Information</h2>
                    <ul class="list-unstyled d-flex flex-column gap-4">
                        <li class="d-flex align-items-center gap-3">
                            <div class="stats-icon bg-primary text-white"><i class="fas fa-envelope"></i></div>
                            <div>
                                <p class="small text-muted mb-0">Email Me</p>
                                <a href="mailto:workufikadu643@gmail.com" class="fw-bold text-dark text-decoration-none">workufikadu643@gmail.com</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <div class="stats-icon bg-success text-white"><i class="fas fa-phone"></i></div>
                            <div>
                                <p class="small text-muted mb-0">Call Me</p>
                                <a href="tel:+251919639519" class="fw-bold text-dark text-decoration-none">+251 919 63 95 19</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <div class="stats-icon bg-warning text-white"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <p class="small text-muted mb-0">My Location</p>
                                <span class="fw-bold text-dark">Jimma, Ethiopia</span>
                            </div>
                        </li>
                    </ul>
                    
                    <div class="mt-5 pt-4">
                        <h4 class="h6 mb-3 text-muted">Follow Me Online</h4>
                        <div class="d-flex gap-2">
                            <a href="#" class="social-btn"><i class="fab fa-github"></i></a>
                            <a href="#" class="social-btn"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-7">
                <div class="contact-form shadow-lg p-5 border-0 bg-white" style="border-radius: 30px;" data-aos="fade-left">
                    <h2 class="h3 mb-4 fw-bold">Send me a message</h2>
                    <form id="contactForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Your Name</label>
                                <input type="text" name="name" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">Your Email</label>
                                <input type="email" name="email" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" required>
                            </div>
                            <div class="col-12 mt-3">
                                <label class="form-label text-muted small fw-bold">Subject</label>
                                <input type="text" name="subject" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" required>
                            </div>
                            <div class="col-12 mt-3">
                                <label class="form-label text-muted small fw-bold">Message Brief</label>
                                <textarea name="message" rows="5" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" required></textarea>
                            </div>
                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn btn-primary shadow-lg btn-lg px-5">Submit Message <i class="fas fa-paper-plane ms-2"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
