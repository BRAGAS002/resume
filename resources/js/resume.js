// Initialize AOS
AOS.init({
    duration: 1000,
    once: true,
    offset: 100
});

// Initialize Typed.js
new Typed('#typing-text', {
    strings: [
        'Passionate about technology',
        'Creative problem solver',
        'Always learning & growing',
        'Ready for new challenges'
    ],
    typeSpeed: 50,
    backSpeed: 30,
    backDelay: 2000,
    loop: true,
    showCursor: false
});

// Initialize Particles.js
particlesJS('particles-js', {
    particles: {
        number: {
            value: 80,
            density: {
                enable: true,
                value_area: 800
            }
        },
        color: {
            value: '#ffffff'
        },
        shape: {
            type: 'circle',
            stroke: {
                width: 0,
                color: '#000000'
            }
        },
        opacity: {
            value: 0.5,
            random: false,
            anim: {
                enable: false,
                speed: 1,
                opacity_min: 0.1,
                sync: false
            }
        },
        size: {
            value: 3,
            random: true,
            anim: {
                enable: false,
                speed: 40,
                size_min: 0.1,
                sync: false
            }
        },
        line_linked: {
            enable: true,
            distance: 150,
            color: '#ffffff',
            opacity: 0.4,
            width: 1
        },
        move: {
            enable: true,
            speed: 6,
            direction: 'none',
            random: false,
            straight: false,
            out_mode: 'out',
            bounce: false,
            attract: {
                enable: false,
                rotateX: 600,
                rotateY: 1200
            }
        }
    },
    interactivity: {
        detect_on: 'canvas',
        events: {
            onhover: {
                enable: true,
                mode: 'repulse'
            },
            onclick: {
                enable: true,
                mode: 'push'
            },
            resize: true
        },
        modes: {
            grab: {
                distance: 400,
                line_linked: {
                    opacity: 1
                }
            },
            bubble: {
                distance: 400,
                size: 40,
                duration: 2,
                opacity: 8,
                speed: 3
            },
            repulse: {
                distance: 200,
                duration: 0.4
            },
            push: {
                particles_nb: 4
            },
            remove: {
                particles_nb: 2
            }
        }
    },
    retina_detect: true
});

// Animate skill bars on scroll
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const progressBar = entry.target;
            const width = progressBar.getAttribute('data-width');
            progressBar.style.width = width;
        }
    });
});

document.querySelectorAll('.skill-progress').forEach(bar => {
    observer.observe(bar);
});

// Modal functions - Make them globally available
window.showModal = function(type) {
    const modal = document.getElementById('modal');
    const modalBody = document.getElementById('modal-body');
    
    let content = '';
    switch(type) {
        case 'profile':
            content = `
                <h3 style="margin-bottom: 1.5rem; color: var(--primary-color); font-weight: 700;">Profile Information</h3>
                <div style="text-align: left; line-height: 1.8; color: #555;">
                    <p><strong>Name:</strong> Venedick Bragas</p>
                    <p><strong>Title:</strong> 4th Year BSIT Student</p>
                    <p><strong>Location:</strong> Baguio City, Philippines</p>
                    <p><strong>Status:</strong> Currently seeking opportunities</p>
                    <p><strong>Interests:</strong> Technology, Graphic Design, Programming</p>
                </div>
            `;
            break;
        case 'contact':
            content = `
                <h3 style="margin-bottom: 1.5rem; color: var(--primary-color); font-weight: 700;">Contact Information</h3>
                <div style="text-align: left; line-height: 1.8; color: #555;">
                    <p><strong>Address:</strong> 19 Purok 3, Ambiong Road B.C.</p>
                    <p><strong>Phone:</strong> 09658440773</p>
                    <p><strong>Email:</strong> bragasvenedick@gmail.com</p>
                    <p><strong>Availability:</strong> Open to opportunities</p>
                    <p><strong>Preferred Contact:</strong> Email or Phone</p>
                </div>
            `;
            break;
        case 'education':
            content = `
                <h3 style="margin-bottom: 1.5rem; color: var(--primary-color); font-weight: 700;">Educational Background</h3>
                <div style="text-align: left; line-height: 1.8; color: #555;">
                    <h4 style="color: var(--primary-color); margin-bottom: 0.5rem;">Current Education</h4>
                    <p><strong>Degree:</strong> Bachelor of Science in Information Technology</p>
                    <p><strong>Institution:</strong> Data Center College of the Philippines</p>
                    <p><strong>Status:</strong> Currently Enrolled (4th Year)</p>
                    <hr style="margin: 1.5rem 0;">
                    <h4 style="color: var(--primary-color); margin-bottom: 0.5rem;">Previous Education</h4>
                    <p><strong>Degree:</strong> High School Diploma</p>
                    <p><strong>Institution:</strong> Data Center College of the Philippines</p>
                    <p><strong>Period:</strong> October 2019 - March 2021</p>
                </div>
            `;
            break;
        case 'experience':
            content = `
                <h3 style="margin-bottom: 1.5rem; color: var(--primary-color); font-weight: 700;">Professional Experience</h3>
                <div style="text-align: left; line-height: 1.8; color: #555;">
                    <h4 style="color: var(--primary-color); margin-bottom: 0.5rem;">Layout Artist</h4>
                    <p><strong>Company:</strong> Kebs Enterprise Printing Services</p>
                    <p><strong>Duration:</strong> March 2024 - July 2024</p>
                    <p><strong>Key Responsibilities:</strong></p>
                    <ul style="margin-left: 1rem;">
                        <li>Designed and printed various materials</li>
                        <li>Utilized CorelDraw and Photoshop</li>
                        <li>Ensured quality standards</li>
                    </ul>
                    <hr style="margin: 1.5rem 0;">
                    <h4 style="color: var(--primary-color); margin-bottom: 0.5rem;">Scanner Operator</h4>
                    <p><strong>Company:</strong> Microimaging Sales and Services-Baguio</p>
                    <p><strong>Duration:</strong> July 2023 - December 2023</p>
                    <p><strong>Key Responsibilities:</strong></p>
                    <ul style="margin-left: 1rem;">
                        <li>Document digitization and organization</li>
                        <li>Quality control and naming conventions</li>
                        <li>Equipment operation and maintenance</li>
                    </ul>
                </div>
            `;
            break;
    }
    
    modalBody.innerHTML = content;
    modal.style.display = 'block';
};

window.closeModal = function() {
    document.getElementById('modal').style.display = 'none';
};

window.toggleTheme = function() {
    document.body.classList.toggle('dark-mode');
    const themeBtn = document.querySelector('.theme-btn i');
    if (document.body.classList.contains('dark-mode')) {
        themeBtn.className = 'fas fa-sun';
    } else {
        themeBtn.className = 'fas fa-moon';
    }
};

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('modal');
    if (event.target === modal) {
        closeModal();
    }
};

// Add some extra animations
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects to timeline items
    document.querySelectorAll('.timeline-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Add click effects to contact items
    document.querySelectorAll('.contact-item').forEach(item => {
        item.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'translateX(10px) scale(1.02)';
            }, 150);
        });
    });
});
