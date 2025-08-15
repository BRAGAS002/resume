<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Venedick Bragas - Interactive Resume</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- Laravel Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
<body>
    <!-- Particle Background -->
    <div id="particles-js"></div>
    
    <div class="main-content">
        <div class="resume-container">
            <!-- Header -->
            <div id="home" class="resume-header">
                <div class="profile-section">
                    <div class="profile-image-container">
                        <img src="/images/108594063_108140030981103_8710354818990237014_n.jpg" alt="Venedick Bragas" class="profile-image" id="profile-image" onclick="showModal('profile')">
                </div>
                    <h1 class="name animate__animated animate__fadeInUp">VENEDICK BRAGAS</h1>
                    <p class="title animate__animated animate__fadeInUp animate__delay-1s">4TH YEAR BSIT STUDENT</p>
                    <div class="typing-text animate__animated animate__fadeInUp animate__delay-2s">
                        <span id="typing-text"></span><span class="cursor">|</span>
                    </div>
                </div>
            </div>
            
            <!-- Content -->
            <div class="resume-content">
                <!-- Sidebar -->
                <div class="sidebar">
                    <div class="section" data-aos="fade-right" data-aos-delay="100">
                        <h2 class="section-title">
                            <i class="fas fa-address-card"></i>
                            Contact
                        </h2>
                        <div class="contact-item" onclick="showModal('contact')" data-aos="fade-right" data-aos-delay="200">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>19 Purok 3, Ambiong Road B.C.</span>
                        </div>
                        <div class="contact-item" onclick="showModal('contact')" data-aos="fade-right" data-aos-delay="300">
                            <i class="fas fa-phone"></i>
                            <span>09658440773</span>
                        </div>
                        <div class="contact-item" onclick="showModal('contact')" data-aos="fade-right" data-aos-delay="400">
                            <i class="fas fa-envelope"></i>
                            <span>bragasvenedick@gmail.com</span>
                        </div>
                    </div>
                    
                    <div id="skills" class="section" data-aos="fade-right" data-aos-delay="500">
                        <h2 class="section-title">
                            <i class="fas fa-cogs"></i>
                            Skills
                        </h2>
                        <div class="skill-item" data-aos="fade-right" data-aos-delay="600">
                            <div class="skill-header">
                                <span class="skill-name">File Management</span>
                                <span class="skill-percentage">70%</span>
                </div>
                            <div class="skill-bar">
                                <div class="skill-progress" data-width="70%"></div>
                            </div>
                        </div>
                        <div class="skill-item" data-aos="fade-right" data-aos-delay="700">
                            <div class="skill-header">
                                <span class="skill-name">Computer Literacy</span>
                                <span class="skill-percentage">80%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" data-width="80%"></div>
                            </div>
                        </div>
                        <div class="skill-item" data-aos="fade-right" data-aos-delay="800">
                            <div class="skill-header">
                                <span class="skill-name">Graphic Design</span>
                                <span class="skill-percentage">70%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" data-width="70%"></div>
                            </div>
                        </div>
                        <div class="skill-item" data-aos="fade-right" data-aos-delay="900">
                            <div class="skill-header">
                                <span class="skill-name">Basic Programming</span>
                                <span class="skill-percentage">60%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" data-width="60%"></div>
                            </div>
                        </div>
                    </div>
        </div>

                <!-- Main Content -->
                <div id="about" class="main-content">
                    <div class="section" data-aos="fade-left" data-aos-delay="100">
                        <h2 class="section-title">
                            <i class="fas fa-user"></i>
                            About Me
                        </h2>
                        <div class="about-text" data-aos="fade-left" data-aos-delay="200">
                            Dedicated 4th-year BSIT student with practical experience in graphic design and document digitization. 
                            Proficient in CorelDraw, Photoshop, and foundational programming concepts. Passionate about technology 
                            and creative design solutions with a strong drive for continuous learning and innovation.
                        </div>
                    </div>
                    
                    <div class="section" data-aos="fade-left" data-aos-delay="300">
                        <h2 class="section-title">
                            <i class="fas fa-graduation-cap"></i>
                            Education
                        </h2>
                        <div class="timeline">
                            <div class="timeline-item" onclick="showModal('education')" data-aos="fade-left" data-aos-delay="400">
                                <div class="timeline-date">Currently Enrolled</div>
                                <div class="timeline-title">Bachelor of Science in Information Technology</div>
                                <div class="timeline-subtitle">Data Center College of the Philippines</div>
                            </div>
                            <div class="timeline-item" onclick="showModal('education')" data-aos="fade-left" data-aos-delay="500">
                                <div class="timeline-date">October 2019 - March 2021</div>
                                <div class="timeline-title">High School Diploma</div>
                                <div class="timeline-subtitle">Data Center College of the Philippines</div>
                            </div>
                        </div>
                    </div>
                    
                    <div id="experience" class="section" data-aos="fade-left" data-aos-delay="600">
                        <h2 class="section-title">
                            <i class="fas fa-briefcase"></i>
                            Work Experience
                        </h2>
                        <div class="timeline">
                            <div class="timeline-item" onclick="showModal('experience')" data-aos="fade-left" data-aos-delay="700">
                                <div class="timeline-date">March 2024 - July 2024</div>
                                <div class="timeline-title">Layout Artist</div>
                                <div class="timeline-subtitle">Kebs Enterprise Printing Services</div>
                                <div class="timeline-description">
                                    • Designed and printed various materials including tarpaulins, ribbons, button pins, brochures, lanyards, posters, and business cards<br>
                                    • Utilized CorelDraw and Photoshop for creating layouts<br>
                                    • Ensured all print materials met quality standards and were production-ready
                                </div>
                            </div>
                            <div class="timeline-item" onclick="showModal('experience')" data-aos="fade-left" data-aos-delay="800">
                                <div class="timeline-date">July 2023 - December 2023</div>
                                <div class="timeline-title">Scanner Operator</div>
                                <div class="timeline-subtitle">Microimaging Sales and Services-Baguio</div>
                                <div class="timeline-description">
                                    • Assigned document locating numbers to scanned documents, enabling easy retrieval and maintaining accurate records of filing locations<br>
                                    • Efficiently operated scanning equipment to digitize a variety of documents, ensuring high-quality scans and adherence to established naming conventions
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Floating Action Buttons -->
    <div class="floating-actions">
        <button class="floating-btn theme-btn" onclick="toggleTheme()" title="Toggle Theme">
            <i class="fas fa-moon"></i>
        </button>
    </div>
    
    <!-- Modal -->
    <div id="modal" class="modal" onclick="closeModal()">
        <div class="modal-content" onclick="event.stopPropagation()">
            <button class="close-modal" onclick="closeModal()">&times;</button>
            <div id="modal-body">
                <!-- Modal content will be inserted here -->
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    </body>
</html>
