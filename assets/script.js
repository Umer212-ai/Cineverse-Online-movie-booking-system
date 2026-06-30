// script.js
document.addEventListener('DOMContentLoaded', () => {
    // Set active nav link based on current page
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage || 
            (currentPage === 'index.html' && linkPage === 'index.html') || 
            (currentPage === '' && linkPage === 'index.html')) {
            link.classList.add('active');
        }
    });
    
    // Trailer Modal Functionality
    const modal = document.getElementById('trailerModal');
    const closeModal = document.querySelector('.close-modal');
    const trailerVideo = document.getElementById('trailerVideo');
    const playButtons = document.querySelectorAll('.play-trailer');

    playButtons.forEach(button => {
        button.addEventListener('click', () => {
            const videoSrc = button.getAttribute('data-video');
            trailerVideo.setAttribute('src', videoSrc);
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });

    closeModal.addEventListener('click', () => {
        modal.classList.remove('active');
        trailerVideo.setAttribute('src', '');
        document.body.style.overflow = 'auto';
    });

    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.remove('active');
            trailerVideo.setAttribute('src', '');
            document.body.style.overflow = 'auto';
        }
    });


    // Initialize animations for movie cards
    const movieCards = document.querySelectorAll('.movie-card');
    
    setTimeout(() => {
        movieCards.forEach(card => {
            card.style.opacity = '1';
        });
    }, 300);
    
    // Time slot selection
    const timeSlots = document.querySelectorAll('.time-slot');
    timeSlots.forEach(slot => {
        slot.addEventListener('click', () => {
            if (slot.classList.contains('occupied')) return;
            
            timeSlots.forEach(s => s.classList.remove('selected'));
            slot.classList.add('selected');
            slot.style.background = 'var(--accent)';
            
            slot.style.transform = 'scale(0.95)';
            setTimeout(() => {
                slot.style.transform = 'scale(1)';
            }, 200);
        });
    });
    
    // Seat selection
    const seats = document.querySelectorAll('.seat');
    if (seats) {
        seats.forEach(seat => {
            seat.addEventListener('click', () => {
                if (seat.classList.contains('occupied')) return;
                
                seat.classList.toggle('selected');
                
                if (seat.classList.contains('selected')) {
                    seat.style.background = 'var(--gold)';
                } else {
                    seat.style.background = 'rgba(255, 255, 255, 0.1)';
                }
            });
        });
    }
    
    // Rating stars
    const stars = document.querySelectorAll('.star');
    if (stars) {
        stars.forEach((star, index) => {
            star.addEventListener('click', () => {
                // Reset all stars
                stars.forEach(s => s.classList.remove('active'));
                
                // Activate clicked star and all before it
                for (let i = 0; i <= index; i++) {
                    stars[i].classList.add('active');
                }
            });
        });
    }
    
    // Admin dashboard tabs
    const dashboardNav = document.querySelectorAll('.dashboard-nav button');
    const tabContents = document.querySelectorAll('.tab-content');
    
    if (dashboardNav) {
        dashboardNav.forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons
                dashboardNav.forEach(btn => btn.classList.remove('active'));
                // Add active class to clicked button
                button.classList.add('active');
                
                // Hide all tab contents
                tabContents.forEach(content => content.style.display = 'none');
                
                // Show selected tab content
                const tabId = button.getAttribute('data-tab') + '-tab';
                document.getElementById(tabId).style.display = 'block';
            });
        });
    }
    
    // Login/Register buttons
    const loginBtn = document.getElementById('login-btn');
    const registerBtn = document.getElementById('register-btn');
    
    if (loginBtn) {
        loginBtn.addEventListener('click', () => {
            window.location.href = 'admin.html';
        });
    }
    
    if (registerBtn) {
        registerBtn.addEventListener('click', () => {
            window.location.href = 'admin.html';
        });
    }
    
    // Logout button
    const logoutBtn = document.getElementById('logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', () => {
            window.location.href = 'index.html';
        });
    }
});

document.getElementById("confirm-booking").addEventListener("click", function () {
    const movie = document.getElementById("movie-select").value;
    const theater = document.getElementById("theater-select").value;
    const date = document.getElementById("show-date").value;
    const time = document.getElementById("show-time").value;

    // You can add logic for selected seats and class later if interactive
    const seats = "B5, B6"; // placeholder
    const seatClass = "Gold Class";
    const total = "$30.00"; // placeholder

    // Update summary section
    document.getElementById("summary-movie").textContent = movie || "Not selected";
    document.getElementById("summary-theater").textContent = theater || "Not selected";
    document.getElementById("summary-datetime").textContent = date && time ? `${date} at ${time}` : "Not selected";
    document.getElementById("summary-seats").textContent = `${seats} (${seatClass})`;
    document.getElementById("summary-total").textContent = total;

    // Toggle seat selection
document.querySelectorAll('.seat:not(.occupied)').forEach(seat => {
    seat.addEventListener('click', () => {
        seat.classList.toggle('selected');
    });
});

// Get selected seats on confirm
document.getElementById("confirm-booking").addEventListener("click", function () {
    const movie = document.getElementById("movie-select").value;
    const theater = document.getElementById("theater-select").value;
    const date = document.getElementById("show-date").value;
    const time = document.getElementById("show-time").value;

    // 🟡 Get selected seats
    const selectedSeats = Array.from(document.querySelectorAll('.seat.selected')).map(seat => seat.textContent);
    const seats = selectedSeats.join(', ') || "No seats selected";

    // 💵 Set pricing per seat (example)
    const pricePerSeat = 15;
    const total = "$" + (selectedSeats.length * pricePerSeat).toFixed(2);

    // 🔁 Update summary
    document.getElementById("summary-movie").textContent = movie || "Not selected";
    document.getElementById("summary-theater").textContent = theater || "Not selected";
    document.getElementById("summary-datetime").textContent = date && time ? `${date} at ${time}` : "Not selected";
    document.getElementById("summary-seats").textContent = `${seats} (Gold Class)`; // You can change this class logic too
    document.getElementById("summary-total").textContent = total;
});

});


document.getElementById("confirm-booking").addEventListener("click", function () {
    const selectedSeats = Array.from(document.querySelectorAll('.seat.selected')).map(seat => seat.textContent);
    const seats = selectedSeats.join(', ');
    const ticketQty = selectedSeats.length;
    const pricePerSeat = 15; // adjust based on seat class
    const totalPrice = (ticketQty * pricePerSeat).toFixed(2);

    document.getElementById('selected_seats').value = seats;
    document.getElementById('ticket_qty').value = ticketQty;
    document.getElementById('total_price').value = totalPrice;
});


