<?php include 'header.php'; ?>

<section class="section-padding pt-5 mt-5">
    <div class="container mt-5">
        <div class="row g-5">
            <!-- Left Side: Information -->
            <div class="col-lg-5 reveal">
                <div class="reveal mb-5" style="max-width: 250px;">
                    <div data-lottie-path="assets/rss-web-json/rss-contact-hands-phone.json.json" style="width: 100%; height: 100%;"></div>
                </div>
                <h1 class="display-3 fw-bold ls-tight mb-4" style="background: var(--grad-vibrant); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Contact Us</h1>
                <p class="editorial-text mb-5" style="opacity: 0.8; font-size: 1.1rem;">
                    Do you have a question for Sanchita? An idea for collaboration or a research inquiry? We'd love to
                    hear from you.
                </p>

                <div class="mb-4">
                    <p class="mb-1 fw-bold text-neon-pink">For research inquiries:</p>
                    <p class="opacity-70">Sanchita Team, <a href="mailto:hello@rasanchita.com"
                            class="text-soft-white text-decoration-none border-bottom border-neon-pink">hello@rasanchita.com</a>
                    </p>
                </div>

                <div class="mb-4">
                    <p class="mb-1 fw-bold text-neon-cyan">For press & speaking:</p>
                    <p class="opacity-70">R.S. Sanchita, <a href="mailto:hello@rasanchita.com"
                            class="text-soft-white text-decoration-none border-bottom border-neon-cyan">hello@rasanchita.com</a>
                    </p>
                </div>

                <div class="mt-5 pt-4">
                    <p class="small opacity-50">Sending this message you accept our <a href="terms.php"
                            class="text-soft-white text-decoration-none border-bottom border-white border-opacity-10">Terms of
                            Service</a> & <a href="privacy.php"
                            class="text-soft-white text-decoration-none border-bottom border-white border-opacity-10">Privacy
                            Policy</a></p>
                </div>
            </div>

            <!-- Right Side: Form -->
            <div class="col-lg-7 reveal" style="transition-delay: 0.2s;">
                <form id="contact-form" action="process-contact.php" method="POST">
                    <?php csrf_input(); ?>
                    <!-- Honeypot -->
                    <div style="display:none">
                        <label>Leave this field empty</label>
                        <input type="text" name="hp_phone_verify" value="">
                    </div>
                    <div id="form-response" class="mb-4 d-none"></div>

                    <!-- Row 1: Name & Email -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <input type="text" name="name" id="name" placeholder="Name" class="form-control crazy-input"
                                required>
                        </div>
                        <div class="col-md-6">
                            <input type="email" name="email" id="email" placeholder="Email"
                                class="form-control crazy-input" required>
                        </div>
                    </div>

                    <!-- Row 2: Subject & Regarding -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <input type="text" name="subject" id="subject" placeholder="Subject"
                                class="form-control crazy-input">
                        </div>
                        <div class="col-md-6">
                            <select name="regarding" id="regarding" class="form-select crazy-input">
                                <option value="" selected disabled>What is this regarding?</option>
                                <option value="Research">Research Collaboration</option>
                                <option value="Speaking">Speaking Engagement</option>
                                <option value="Advisory">Advisory Inquiry</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <!-- Row 3: Message -->
                    <div class="mb-5">
                        <textarea name="message" id="message" rows="6" placeholder="Message"
                            class="form-control crazy-input" required></textarea>
                    </div>

                    <!-- Row 4: Submit Button -->
                    <div class="text-center text-lg-start">
                        <button type="submit" class="btn-dark w-100" style="max-width: 300px; height: 60px;">
                            <span>SUBMIT MESSAGE</span>
                        </button>
                    </div>
                </form>

                <script>
                    document.getElementById('contact-form').addEventListener('submit', function (e) {
                        e.preventDefault();
                        const form = this;
                        const responseDiv = document.getElementById('form-response');
                        const formData = new FormData(form);

                        fetch('process-contact.php', {
                            method: 'POST',
                            body: formData
                        })
                            .then(response => response.json())
                            .then(data => {
                                responseDiv.classList.remove('d-none', 'alert-danger', 'alert-success');
                                responseDiv.classList.add('alert', data.status === 'success' ? 'alert-success' : 'alert-danger');
                                responseDiv.textContent = data.message;
                                if (data.status === 'success') {
                                    form.reset();
                                    responseDiv.style.background = 'var(--grad-vibrant)';
                                    responseDiv.style.color = '#fff';
                                    responseDiv.style.fontWeight = 'bold';
                                    responseDiv.style.border = 'none';
                                }
                            });
                    });
                </script>
            </div>
        </div>
    </div>
</section>



<?php include 'footer.php'; ?>