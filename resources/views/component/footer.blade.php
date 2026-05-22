<footer>
    <div class="footer-content">
        <!-- Legal Disclaimers -->
        <div class="footer-notes">
            <p>1. Apple Intelligence is available in beta on all iPhone 17 models and Mac computers with M5 chips. Some features may not be available in all regions or languages.</p>
            <p>2. Testing conducted by Apple in February 2026 using preproduction MacBook Pro systems with Apple M5 Max chip, 18-core CPU, and 40-core GPU.</p>
            <p>3. Trade-in values will vary based on the condition, year, and configuration of your eligible trade-in device.</p>
            @if(isset($name))
                <h1>Hello, I'm {{ $name }}</h1>
                <p>Studying {{ $major }} at {{ $university }} University.</p>
            @endif
        </div>

        <!-- Navigation Sitemap -->
        <div class="footer-links">
            <div class="link-column">
                <h4>Shop and Learn</h4>
                <ul>
                    <li><a href="#">Store</a></li>
                    <li><a href="#">Mac</a></li>
                    <li><a href="#">iPad</a></li>
                    <li><a href="#">iPhone</a></li>
                    <li><a href="#">Watch</a></li>
                    <li><a href="#">Vision</a></li>
                </ul>
            </div>
            <div class="link-column">
                <h4>Apple Wallet</h4>
                <ul>
                    <li><a href="#">Wallet</a></li>
                    <li><a href="#">Apple Card</a></li>
                    <li><a href="#">Apple Pay</a></li>
                    <li><a href="#">Apple Cash</a></li>
                </ul>
            </div>
            <div class="link-column">
                <h4>Account</h4>
                <ul>
                    <li><a href="#">Manage Your Apple ID</a></li>
                    <li><a href="#">Apple Store Account</a></li>
                    <li><a href="#">iCloud.com</a></li>
                </ul>
            </div>
            <div class="link-column">
                <h4>Apple Values</h4>
                <ul>
                    <li><a href="#">Accessibility</a></li>
                    <li><a href="#">Education</a></li>
                    <li><a href="#">Environment</a></li>
                    <li><a href="#">Privacy</a></li>
                </ul>
            </div>
        </div>

        <!-- Copyright and Bottom Legal -->
        <div class="footer-legal">
            <p>Copyright © 2026 Apple Inc. All rights reserved.</p>
            <div class="legal-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Use</a>
                <a href="#">Sales and Refunds</a>
                <a href="#">Legal</a>
                <a href="#">Site Map</a>
            </div>
            <p>United States</p>
        </div>
    </div>
</footer>