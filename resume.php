<?php include 'header.php'; ?>

<section class="section-padding pt-5 mt-5">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h1 class="display-4 fw-bold" style="background: var(--grad-vibrant); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Resume</h1>
            <a href="#" class="btn-dark px-4"><span>Download CV</span></a>
        </div>

        <div class="accordion accordion-flush bg-transparent" id="resumeAccordion">
            <div class="accordion-item bg-transparent border-bottom border-subtle py-3">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-main px-0 h4 mb-0 shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#skills">
                        Current Focus
                    </button>
                </h2>
                <div id="currentFocus" class="accordion-collapse collapse" data-bs-parent="#resumeAccordion">
                    <div class="accordion-body px-0 pt-4 text-neon-cyan">
                        Strategic advisory on AI governance, synthetic media research, and institutional trust frameworks for international organizations.
                    </div>
                </div>
            </div>

            <div class="accordion-item bg-transparent border-bottom border-subtle py-3">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-main px-0 h4 mb-0 shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#experience">
                        Experience
                    </button>
                </h2>
                <div id="experience" class="accordion-collapse collapse" data-bs-parent="#resumeAccordion">
                    <div class="accordion-body px-0 pt-4">
                        <div class="mb-5 position-relative ps-4 border-start border-neon-pink" style="border-width: 2px !important;">
                            <h5 class="mb-1 text-neon-pink">Lead AI Policy Advisor</h5>
                            <div class="small opacity-50 mb-2">Global Tech Oversight Board • 2024 — Present</div>
                            <p class="small opacity-80">Leading research on platform accountability and synthetic media detection protocols.</p>
                        </div>
                        <div class="mb-4 position-relative ps-4 border-start border-neon-cyan" style="border-width: 2px !important;">
                            <h5 class="mb-1 text-neon-cyan">Digital Transformation Consultant</h5>
                            <div class="small opacity-50 mb-2">Ministry of Food Processing Industries • 2022 — 2024</div>
                            <p class="small opacity-80">Architected data integrity systems for national supply chain management.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="accordion-item bg-transparent border-bottom border-subtle py-3">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-main px-0 h4 mb-0 shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#education">
                        Education
                    </button>
                </h2>
                <div id="education" class="accordion-collapse collapse" data-bs-parent="#resumeAccordion">
                    <div class="accordion-body px-0 pt-4">
                        <div class="mb-4 ps-4 border-start border-neon-purple" style="border-width: 2px !important;">
                            <h5 class="mb-1 text-neon-purple">MSc in Social Science of the Internet</h5>
                            <div class="small opacity-50">University of Oxford</div>
                        </div>
                        <div class="mb-4 ps-4 border-start border-neon-purple" style="border-width: 2px !important;">
                            <h5 class="mb-1 text-neon-purple">BTech in Computer Science</h5>
                            <div class="small opacity-50">Indian Institute of Technology (IIT)</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="accordion-item bg-transparent border-bottom border-subtle py-3">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-soft-white px-0 h4 mb-0 shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#skills">
                        Skills
                    </button>
                </h2>
                <div id="skills" class="accordion-collapse collapse" data-bs-parent="#resumeAccordion">
                    <div class="accordion-body px-0 pt-4">
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge border border-neon-pink text-neon-pink fw-bold p-2 px-3">AI Governance</span>
                            <span class="badge border border-neon-cyan text-neon-cyan fw-bold p-2 px-3">Policy Architecture</span>
                            <span class="badge border border-neon-purple text-neon-purple fw-bold p-2 px-3">System Design</span>
                            <span class="badge border border-neon-yellow text-neon-yellow fw-bold p-2 px-3">Public Speaking</span>
                            <span class="badge border border-neon-lime text-neon-lime fw-bold p-2 px-3">Data Ethics</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-5 text-center">
            <a href="#" class="btn-dark px-5 py-3"><span>Download CV</span></a>
        </div>
    </div>
</section>

<style>
.accordion-button::after {
    filter: var(--accordion-icon-filter);
}
.accordion-button:not(.collapsed) {
    color: var(--neon-cyan);
    background-color: transparent;
}
.accordion-button:not(.collapsed)::after {
    filter: var(--accordion-icon-active-filter);
}
</style>

<?php include 'footer.php'; ?>
