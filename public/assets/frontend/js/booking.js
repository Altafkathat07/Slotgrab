// Booking functionality for customer panel

document.addEventListener('DOMContentLoaded', function() {
    // This would be in the customer panel
    
    // Service selection
    const serviceItems = document.querySelectorAll('.service-item');
    if (serviceItems.length > 0) {
        serviceItems.forEach(item => {
            item.addEventListener('click', function() {
                serviceItems.forEach(i => i.classList.remove('selected'));
                this.classList.add('selected');
                
                // Update hidden input or proceed to next step
                const serviceId = this.dataset.serviceId;
                document.getElementById('selectedService').value = serviceId;
            });
        });
    }
    
    // Date selection
    const datePicker = document.getElementById('bookingDate');
    if (datePicker) {
        datePicker.addEventListener('change', function() {
            const selectedDate = this.value;
            console.log('Selected date:', selectedDate);
            
            // Here you would typically fetch available time slots for this date
            // For demo, we'll simulate some time slots
            simulateAvailableTimeSlots(selectedDate);
        });
    }
    
    // Time slot selection
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('time-slot-btn')) {
            document.querySelectorAll('.time-slot-btn').forEach(btn => {
                btn.classList.remove('selected');
            });
            e.target.classList.add('selected');
            
            // Update hidden input
            document.getElementById('selectedTimeSlot').value = e.target.dataset.time;
        }
    });
    
    // Booking form submission
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(this);
            const bookingData = Object.fromEntries(formData.entries());
            
            // Here you would typically send this data to the server
            console.log('Booking data:', bookingData);
            
            // Show confirmation
            showBookingConfirmation(bookingData);
        });
    }
    
    // Simulate available time slots (would come from server in real app)
    function simulateAvailableTimeSlots(date) {
        console.log('Fetching available slots for:', date);
        
        // Clear existing slots
        const timeSlotsContainer = document.getElementById('timeSlotsContainer');
        if (timeSlotsContainer) {
            timeSlotsContainer.innerHTML = '';
            
            // Generate some random time slots for demo
            const startHour = 9;
            const endHour = 17;
            const slotDuration = 30; // minutes
            
            for (let hour = startHour; hour < endHour; hour++) {
                for (let minute = 0; minute < 60; minute += slotDuration) {
                    const timeString = `${hour.toString().padStart(2, '0')}:${minute.toString().padStart(2, '0')}`;
                    
                    const slotElement = document.createElement('button');
                    slotElement.type = 'button';
                    slotElement.className = 'btn btn-outline-primary time-slot-btn m-1';
                    slotElement.dataset.time = timeString;
                    slotElement.textContent = timeString;
                    
                    // Randomly mark some slots as unavailable
                    if (Math.random() > 0.3) {
                        timeSlotsContainer.appendChild(slotElement);
                    }
                }
            }
        }
    }
    
    // Show booking confirmation
    function showBookingConfirmation(bookingData) {
        const confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));
        
        // Populate confirmation details
        document.getElementById('confirmationService').textContent = 
            document.querySelector('.service-item.selected h3').textContent;
        document.getElementById('confirmationDate').textContent = bookingData.bookingDate;
        document.getElementById('confirmationTime').textContent = bookingData.selectedTimeSlot;
        
        // Show the modal
        confirmationModal.show();
    }
});