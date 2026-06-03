<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="footer-widget">
                    <div class="footer-logo">
                        <img src="{{ asset('assets/frontend/images/logo-white.png') }}" alt="BookIt">
                    </div>
                    <p>Connecting customers with service providers through our innovative booking platform.</p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <div class="footer-widget">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('services') }}">Services</a></li>
                        <li><a href="{{ route('about') }}">About</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <div class="footer-widget">
                    <h3>Company</h3>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Pricing</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="footer-widget">
                    <h3>Newsletter</h3>
                    <p>Subscribe to our newsletter for updates and offers</p>
                    <form class="newsletter-form">
                        <input type="email" class="form-control" placeholder="Your Email">
                        <button type="submit" class="btn btn-main">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="row">
                <div class="col-12">
                    <div class="copyright-text text-center">
                        <p>&copy; {{ date('Y') }} BookIt. All Rights Reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!--<button id="installPwa" style="-->
<!--   padding: 10px 20px;-->
<!--   background: #000;-->
<!--   color: #fff;-->
<!--   border: none;-->
<!--   border-radius: 8px;-->
<!--   cursor: pointer;-->
<!--   display: none;-->
<!--   position: fixed;-->
<!--   bottom: 20px;-->
<!--   right: 20px;-->
<!--   z-index: 9999;-->
<!--">-->
<!--   📲 Add to Home Screen-->
<!--</button>-->

<!--<script>-->
<!--let deferredPrompt;-->
<!--const installBtn = document.getElementById("installPwa");-->

<!--// Listen for the beforeinstallprompt event-->
<!--window.addEventListener("beforeinstallprompt", (e) => {-->
<!--    e.preventDefault();-->
<!--    deferredPrompt = e;-->
    <!--installBtn.style.display = "block"; // Show button-->
<!--});-->

<!--// On button click, show install prompt-->
<!--installBtn.addEventListener("click", async () => {-->
<!--    if (deferredPrompt) {-->
<!--        deferredPrompt.prompt();-->
<!--        const choiceResult = await deferredPrompt.userChoice;-->
<!--        if (choiceResult.outcome === "accepted") {-->
<!--            console.log("User accepted the install prompt");-->
<!--        } else {-->
<!--            console.log("User dismissed the install prompt");-->
<!--        }-->
<!--        deferredPrompt = null;-->
<!--        installBtn.style.display = "none";-->
<!--    }-->
<!--});-->
<!--</script>-->

<!-- Back to Top Button -->
<a href="#" class="back-to-top"><i class="fas fa-arrow-up"></i></a>