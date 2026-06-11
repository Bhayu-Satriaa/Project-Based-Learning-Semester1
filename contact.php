<?php
include 'connection.php';

// Query dokter dari database (dynamic)
$result_doctors = mysqli_query($conn, 'SELECT * FROM doctors ORDER BY doctor_name ASC');
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Materna - Pregnancy Care Medical</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <!-- Bootstrap 5 CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />

    <!-- Font Awesome -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    />

    <!-- Custom CSS -->
    <link href="assets/main.css" rel="stylesheet" />
  </head>

  <body>
    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg fixed-top">
      <div class="container">
        <a class="navbar-brand" href="#">
          <span class="brand-text">Materna<span class="text-accent">.</span></span>
        </a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
          aria-controls="navbarNav"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav mx-auto">
            <li class="nav-item">
              <a class="nav-link" href="index.html">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="about.html">About Us</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="service.html">Service</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="contact.html">Contact</a>
            </li>
          </ul>
          <div class="navbar-btn">
            <a href="#" class="btn btn-appointment">Book Appointment</a>
          </div>
        </div>
      </div>
    </nav>
    <!-- Navbar End -->

    <!-- Breadcrumb Start -->
    <section class="page-header text-center">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <h1 class="page-title">Contact</h1>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contact</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>
    <!-- Breadcrumb End -->

    <!-- Appointment Form Section Start -->
    <section class="appointment-section">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="appointment-image">
              <img src="assets/images/appointment-illustration.png" alt="Medical consultation illustration" class="img-fluid">
            </div>
          </div>
          <div class="col-lg-6">
            <div class="appointment-form">
              <h2 class="form-subtitle">Make an appointment</h2>
              <!-- SATU form saja, action ke process_appointment.php -->
              <form action="process_appointment.php" method="POST">
                <div class="mb-4">
                  <input type="text" class="form-control" placeholder="Your name" name="name" required>
                </div>
                <div class="mb-4">
                  <input type="email" class="form-control" placeholder="Your email" name="email" required>
                </div>
                <div class="row mb-4">
                  <div class="col-md-6">
                    <!-- Dropdown dokter dynamic dari database -->
                    <select class="form-select" name="doctor" required>
                      <option value="" disabled selected>Pilih Dokter</option>
                      <?php while ($doc = mysqli_fetch_assoc($result_doctors)): ?>
                        <option value="<?= htmlspecialchars($doc['doctor_name']) ?>">
                          <?= htmlspecialchars($doc['doctor_name']) ?>
                        </option>
                      <?php endwhile; ?>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <input type="date" class="form-control" placeholder="Select Date" name="appointment_date" required>
                  </div>
                </div>
                <div class="mb-4">
                  <textarea class="form-control" name="condition" rows="4" placeholder="Write your present condition..."></textarea>
                </div>
                <div class="text-end">
                  <button type="submit" class="btn btn-primary">Book Now »</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Appointment Form Section End -->

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header border-0 pb-0">
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body text-center px-4 pb-2">
            <div class="mb-3">
              <i class="fa-solid fa-circle-check text-success" style="font-size: 3rem;"></i>
            </div>
            <h5 class="fw-bold mb-2">Appointment Berhasil!</h5>
            <p class="text-muted mb-3">Berikut nomor tiket antrian Anda:</p>
            <div id="ticketDisplay" class="mb-3"
                 style="font-family: monospace; font-size: 1.4rem; font-weight: 700;
                        background: #f0f7ff; border: 2px dashed #0d6efd;
                        border-radius: 12px; padding: 14px 24px; color: #0055cc;
                        letter-spacing: 2px;">
              -
            </div>
            <p class="text-muted small">
              <i class="fa-solid fa-circle-info me-1"></i>
              Simpan nomor tiket ini. Staf kami akan segera menghubungi Anda.
            </p>
          </div>
          <div class="modal-footer border-0 pt-0 justify-content-center">
            <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">OK, Mengerti</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer Start -->
    <footer class="footer-section">
      <div class="container">
        <div class="row">
          <!-- Logo and Description -->
          <div class="col-lg-3 mb-4 mb-lg-0">
            <div class="footer-brand">
              <a href="#" class="footer-logo">
                Materna<span class="text-accent">.</span>
              </a>
            </div>
            <p class="footer-description">
              Materna is a maternal and child clinic dedicated to providing the
              highest quality care for mothers and children. <br><br>From pregnancy to
              early childhood, we ensure every stage of your family's journey is
              supported with compassion, expertise, and trust.
            </p>
          </div>

          <!-- Services -->
          <div class="col-lg-3 mb-4 mb-lg-0">
            <h3 class="footer-title">Services</h3>
            <ul class="footer-links">
              <li><a href="#">Infant Activities</a></li>
              <li><a href="#">High Risk Pregnancy</a></li>
              <li><a href="#">Gynecological Services</a></li>
              <li><a href="#">Prenatal ultrasound</a></li>
              <li><a href="#">Fertility medication</a></li>
              <li><a href="#">Infant Activities</a></li>
            </ul>
          </div>

          <!-- Follow Us -->
          <div class="col-lg-3 mb-4 mb-lg-0">
            <h3 class="footer-title">Follow Us</h3>
            <div class="social-links">
              <a href="#" class="social-link">
                <i class="fab fa-facebook-f"></i> Facebook
              </a>
              <a href="#" class="social-link">
                <i class="fab fa-twitter"></i> Twitter
              </a>
              <a href="#" class="social-link">
                <i class="fab fa-instagram"></i> Instagram
              </a>
            </div>
          </div>

          <!-- Contact -->
          <div class="col-lg-3">
            <h3 class="footer-title">Contact</h3>
            <ul class="contact-info">
              <li>
                <i class="fas fa-map-marker-alt"></i>
                Address: Samratulangi Street, Keledang River
              </li>
              <li>
                <i class="fas fa-phone"></i>
                +62 812-3456-7890
              </li>
              <li>
                <i class="fas fa-envelope"></i>
                info@materna.id
              </li>
            </ul>
          </div>
        </div>

        <!-- Newsletter -->
        <div class="row newsletter-row">
          <div class="col-lg-6">
            <form class="newsletter-form">
              <input type="email" placeholder="Enter email" class="form-control" />
              <button type="submit" class="btn btn-subscribe">Subscribe »</button>
            </form>
          </div>
        </div>

        <!-- Copyright -->
        <div class="footer-bottom">
          <p class="copyright">© 2025 Materna. All Right Reserved</p>
        </div>
      </div>
    </footer>
    <!-- Footer End -->

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const params = new URLSearchParams(window.location.search);
        if (params.get("success") === "1") {
          const ticket = params.get("ticket") || "-";
          document.getElementById("ticketDisplay").textContent = ticket;

          const successModal = new bootstrap.Modal(document.getElementById("successModal"));
          successModal.show();

          // Bersihkan URL setelah modal tampil
          window.history.replaceState({}, document.title, "contact.php");
        }
      });
    </script>
  </body>
</html>