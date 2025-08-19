
    <section class="upcoming-events-section">
        <div class="container">
            <h2>Upcoming Events</h2>
            <div class="event-list">
                <div class="event-item">
                    <div class="event-date">May 15, 2025</div>
                    <h3 class="event-title">Webinar on Research Data Management</h3>
                    <p class="event-description">Learn best practices for organizing, storing, and sharing your research data.</p>
                </div>
                <div class="event-item">
                    <div class="event-date">June 20, 2025</div>
                    <h3 class="event-title">Conference on Open Science and Scholarship</h3>
                    <p class="event-description">Join us for discussions on the future of open access and scholarly communication.</p>
                </div>
                <div class="event-item">
                    <div class="event-date">July 10, 2025</div>
                    <h3 class="event-title">Workshop on Academic Writing and Publishing</h3>
                    <p class="event-description">Enhance your academic writing skills and learn the publication process.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="call-for-papers-section">
        <div class="container">
            <h2>CALL FOR PAPERS</h2>
            <p>We invite researchers and scholars to submit their original research papers for publication in our upcoming issues. All submitted papers will undergo a rigorous peer-review process to ensure quality and relevance.</p>
            <p>Topics of interest include but are not limited to: Computer Science, Engineering, Medicine, Social Sciences, and Humanities.</p>
            <a href="#" class="call-for-papers-button" data-bs-toggle="modal" data-bs-target="#exampleModal">SUBMIT YOUR PAPER NOW</a>
        </div>
    </section>

    <footer class="site-footer">
        <div class="container footer-container">
            <div class="footer-col">
                <h6>PLASULJ</h6>
                <p>Phone: <a href="tel:+2347036153578" class="text-white">+234 703 615 3578</a></p>
                <p>Email: <a href="mailto:support@plasulj.com.ng" class="text-white">support@plasulj.com.ng</a></p>

            </div>
            <div class="footer-col">
                <h6>Useful Links</h6>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="#aboutus">About us</a></li>
                    <li><a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">Submit Paper</a></li>
                    <li><a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">Call for Paper</a></li>
                    <li><a href="#">All Journal Policy</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h6>Our Services</h6>
                <ul>
                    <li><a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">Check Paper Status</a></li>
                    <li><a href="#">Disclaimer</a></li>
                    <li><a href="#">Refund Policy</a></li>
                    <li><a href="#">Impact Factor Calculation</a></li>
                    <li><a href="#">Copyright Infringement Claims</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h6>Downloads</h6>
                <ul>
                    <li><a href="#">Sample Paper</a></li>
                    <li><a href="#">Undertaking Form</a></li>
                    <li><a href="#">Sample e-Certificate</a></li>
                    <li><a href="#">Sample Publication Letter</a></li>
                    <li><a href="#">Sitemap</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container d-flex justify-content-between align-items-center">
                <p class="mb-0">Copyright © 2025 PLASULJ. <a href="" class="text-white" style="padding: 10px; text-decoration: none;">Click to Contact Developer</a></p>
            </div>
        </div>
    </footer>


<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog  modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">


      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      
    <div class="my-form align-items-center border-0 shadow">

      <h1>Login Form</h1>
      <form action="auth/auth.php" method="POST">
        <div class="mb-3 mt-3">
          <label for="exampleInputEmail1" class="form-label">Email address</label>
          <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        </div>
        <div class="mb-3 mt-3">
          <label for="exampleInputPassword1" class="form-label">Password</label>
          <input type="password" name="password" class="form-control" id="exampleInputPassword1">
        </div>
        <button type="submit" name="login_btn" class="btn btn-primary mt-3">Submit</button>
      </form>
      <p class="mt-3">Not a member? <a href="" data-bs-toggle="modal" data-bs-target="#exampleModal1">Sign up now</a></p>
    </div>


      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog  modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">


      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      
    <div class="my-form align-items-center border-0 shadow">

      <h1>Sign up form</h1>
      <form action="auth/auth.php" method="POST">
        <div class="mb-3 mt-3">
          <label for="exampleInputEmail1" class="form-label">Full name</label>
          <input type="text" name="fname" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        </div>
        <div class="mb-3 mt-3">
          <label for="exampleInputEmail1" class="form-label">Email address</label>
          <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        </div>
        <div class="mb-3 mt-3">
          <label for="exampleInputPassword1" class="form-label">Password</label>
          <input type="password" name="password" class="form-control" id="exampleInputPassword1">
        </div>
        <div class="mb-3 mt-3">
          <label for="exampleInputPassword1" class="form-label">ConfirmPassword</label>
          <input type="password" name="cpassword" class="form-control" id="exampleInputPassword1">
        </div>
        <button type="submit" name="register_btn" class="btn btn-primary mt-3">Submit</button>
      </form>
      <p class="mt-3">Already a member? <a href="#" class="" data-bs-toggle="modal" data-bs-target="#exampleModal">Login now</a></p>
    </div>


      </div>
    </div>
  </div>
</div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Initialize carousel with custom transitions
        document.addEventListener('DOMContentLoaded', function() {
            const heroCarousel = document.getElementById('heroCarousel');
            const carousel = new bootstrap.Carousel(heroCarousel, {
                interval: 5000,
                wrap: true,
                pause: 'hover'
            });

            // Custom changing text for each slide
            const changingTexts = [
                ["Exploring Legal Frontiers", "Innovating Justice Systems"],
                ["Global Legal Perspectives", "Impactful Research"],
                ["Academic Excellence", "Scholarly Collaboration"]
            ];

            const textElements = document.querySelectorAll('.hero-changing-text');
            
            // Update text for each slide when it becomes active
            heroCarousel.addEventListener('slid.bs.carousel', function() {
                const activeItems = document.querySelectorAll('#heroCarousel .carousel-item');
                let activeIndex;
                
                activeItems.forEach((item, index) => {
                    if (item.classList.contains('active')) {
                        activeIndex = index;
                    }
                });
                
                let textIndex = 0;
                const currentTextElement = textElements[activeIndex];
                
                function updateText() {
                    currentTextElement.style.opacity = 0;
                    setTimeout(() => {
                        currentTextElement.textContent = changingTexts[activeIndex][textIndex];
                        currentTextElement.style.opacity = 1;
                        textIndex = (textIndex + 1) % changingTexts[activeIndex].length;
                    }, 500);
                }
                
                // Clear any existing intervals
                if (window.textInterval) {
                    clearInterval(window.textInterval);
                }
                
                // Start new interval
                updateText();
                window.textInterval = setInterval(updateText, 3000);
            });

            // Trigger initial text animation
            const event = new Event('slid.bs.carousel');
            heroCarousel.dispatchEvent(event);
        });
    </script>
</body>
</html>