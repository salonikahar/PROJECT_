<?php include('header.php'); ?>

<style>
  /* Section background and heading */
 

  .contact-heading {
    font-family: 'Protest Guerrilla', sans-serif;
    color: #007BFF;
  }

  /* Card styling */
  .contact-card {

    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
  }

  .contact-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
  }

  .icon-box i {
    color: inherit;
  }

  /* Themed icon colors */
  .text-theme-primary {
    color: #007BFF;
  }

  .text-theme-success {
    color: #28a745;
  }

  .text-theme-danger {
    color: #dc3545;
  }
</style>

<!-- Contact Section -->
<section class="contact-info-section py-5 mt-5">
  <div class="container mt-5 py-2">
    <h2 class="text-center mb-4 fw-bold contact-heading">
      Get In Touch
    </h2>
    <p class="text-center mb-5 fs-5 text-muted">
      Have any questions or inquiries? We're here to help!
      Reach out to us, and we'll get back to you as soon as possible.
    </p>

    <div class="row justify-content-center">
      <!-- Email Card -->
      <div class="col-md-4 mb-4">
        <div class="contact-card text-center h-100 p-4">
          <div class="icon-box mb-3 text-theme-primary">
            <i class="fas fa-envelope fa-2x"></i>
          </div>
          <h5 class="fw-bold">Email Us</h5>
          <p class="text-muted">info@sneaker_hub.com</p>
        </div>
      </div>

      <!-- Phone Card -->
      <div class="col-md-4 mb-4">
        <div class="contact-card text-center h-100 p-4">
          <div class="icon-box mb-3 text-theme-success">
            <i class="fas fa-phone-alt fa-2x"></i>
          </div>
          <h5 class="fw-bold">Call Us</h5>
          <p class="text-muted">+1 321 726 773</p>
        </div>
      </div>

      <!-- Address Card -->
      <div class="col-md-4 mb-4">
        <div class="contact-card text-center h-100 p-4">
          <div class="icon-box mb-3 text-theme-danger">
            <i class="fas fa-map-marker-alt fa-2x"></i>
          </div>
          <h5 class="fw-bold">Visit Us</h5>
          <p class="text-muted">45 Fashion Street, New York - 3652</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Store Map Section -->
<section class="map-section py-5" >
    <div class="container">
        <h2 class="text-center mb-4 fw-bold" style="color: dodgerblue;">
            Visit Our Store!
        </h2>
        <div class="text-center">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3023.550692759189!2d-74.00601568459582!3d40.71277627933176!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a317d217bfb%3A0x52f28d1d0d4dbaba!2sNew%20York%2C%20NY%2010001%2C%20USA!5e0!3m2!1sen!2sin!4v1600142372564!5m2!1sen!2sin"
                width="100%" height="400" frameborder="0" style="border:0; border-radius: 15px; 
                       box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);" allowfullscreen="" aria-hidden="false" tabindex="0">
            </iframe>
        </div>
    </div>
</section>

<!-- Custom Hover Effect -->
<style>
   

    <div class="row justify-content-center">
    <!-- Email Card -->
    <div class="col-md-4 mb-4">
        <div class=" text-center h-100 p-5">
            <div class="icon-circle mb-3">
                <i class="fas fa-envelope fa-lg"></i>
            </div>
            <h5 class="fw-bold card-title text-dark">Email Us</h5>
            <p class="">info@sneaker_hub.com</p>
        </div>
    </div>

    <!-- Phone Card -->
    <div class="col-md-4 mb-4">
        <div class=" text-center h-100 p-5">
            <div class="icon-circle mb-3">
                <i class="fas fa-phone-alt fa-lg"></i>
            </div>
            <h5 class="fw-bold card-title text-dark">Call Us</h5>
            <p class="text-muted">+1 321 726 773</p>
        </div>
    </div>

    <!-- Address Card -->
    <div class="col-md-4 mb-4">
        <div class="text-center h-100 p-5">
            <div class="icon-circle mb-3">
                <i class="fas fa-map-marker-alt fa-lg"></i>
            </div>
            <h5 class="fw-bold card-title text-dark">Visit Us</h5>
            <p class="text-muted">45 Fashion Street, New York - 3652</p>
        </div>
    </div>
</div>

<!-- Theme CSS -->
<style>
  .contact-card-theme {
    background: linear-gradient(145deg, #ffffff, #f3f6fa);
    border-radius: 22px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    transition: all 0.35s ease-in-out;
  }

  .contact-card-theme:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 12px 28px rgba(30, 144, 255, 0.35);
  }

  .icon-circle {
    width: 70px;
    height: 70px;
    margin: 0 auto;
    border-radius: 50%;
    background: dodgerblue;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 26px;
    box-shadow: 0 4px 12px rgba(30,144,255,0.5);
  }

  .contact-card-theme .card-title {
    font-family: 'Protest Guerrilla', sans-serif;
    color: #222;
    margin-top: 10px;
    letter-spacing: 1px;
  }

  .contact-card-theme p {
    font-size: 1rem;
    color: #555;
  }
</style>

</style>

<?php include('footer.php'); ?>