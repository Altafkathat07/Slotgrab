// Time Slot Management for Business Panel

document.addEventListener('DOMContentLoaded', function() {
    // This would be in the business panel
    
    const timeSlotForm = document.getElementById('timeSlotForm');
    const timeSlotsContainer = document.getElementById('timeSlotsContainer');
    const addSlotBtn = document.getElementById('addSlotBtn');
    const saveSlotsBtn = document.getElementById('saveSlotsBtn');
    
    // Template for a time slot row
    const timeSlotTemplate = `
        <div class="time-slot-row mb-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-3">
                    <select class="form-select day-select">
                        <option value="monday">Monday</option>
                        <option value="tuesday">Tuesday</option>
                        <option value="wednesday">Wednesday</option>
                        <option value="thursday">Thursday</option>
                        <option value="friday">Friday</option>
                        <option value="saturday">Saturday</option>
                        <option value="sunday">Sunday</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="time" class="form-control start-time">
                </div>
                <div class="col-md-3">
                    <input type="time" class="form-control end-time">
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control max-bookings" placeholder="Max" min="1" value="1">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm remove-slot">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    
    // Add a new time slot row
    if (addSlotBtn) {
        addSlotBtn.addEventListener('click', function() {
            const newSlot = document.createElement('div');
            newSlot.innerHTML = timeSlotTemplate;
            timeSlotsContainer.appendChild(newSlot);
            
            // Add event listener to the new remove button
            newSlot.querySelector('.remove-slot').addEventListener('click', function() {
                newSlot.remove();
            });
        });
    }
    
    // Remove a time slot row
    timeSlotsContainer.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-slot') || e.target.closest('.remove-slot')) {
            e.target.closest('.time-slot-row').remove();
        }
    });
    
    // Save time slots
    if (saveSlotsBtn && timeSlotForm) {
        saveSlotsBtn.addEventListener('click', function() {
            const timeSlots = [];
            const slotRows = timeSlotsContainer.querySelectorAll('.time-slot-row');
            
            slotRows.forEach(row => {
                const day = row.querySelector('.day-select').value;
                const startTime = row.querySelector('.start-time').value;
                const endTime = row.querySelector('.end-time').value;
                const maxBookings = row.querySelector('.max-bookings').value || 1;
                
                if (startTime && endTime) {
                    timeSlots.push({
                        day,
                        startTime,
                        endTime,
                        maxBookings: parseInt(maxBookings)
                    });
                }
            });
            
            // Here you would typically send this data to the server
            console.log('Time slots to save:', timeSlots);
            
            // Show success message
            showAlert('Time slots saved successfully!', 'success');
            
            // For demo purposes, just log to console
            // In a real app, you would send this to your backend
            // fetch('/api/time-slots', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ timeSlots })
            // })
            // .then(response => response.json())
            // .then(data => {
            //     showAlert('Time slots saved successfully!', 'success');
            // })
            // .catch(error => {
            //     console.error('Error:', error);
            //     showAlert('Error saving time slots', 'error');
            // });
        });
    }
    
    // Show alert message
    function showAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
        alertDiv.role = 'alert';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        const container = document.querySelector('.container') || document.body;
        container.prepend(alertDiv);
        
        // Remove alert after 5 seconds
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alertDiv);
            bsAlert.close();
        }, 5000);
    }
    
    // Load existing time slots (would come from server in real app)
    function loadTimeSlots() {
        // This is just for demo - in a real app, you would fetch from your API
        const demoSlots = [
            { day: 'monday', startTime: '09:00', endTime: '17:00', maxBookings: 5 },
            { day: 'tuesday', startTime: '09:00', endTime: '17:00', maxBookings: 5 },
            { day: 'wednesday', startTime: '10:00', endTime: '18:00', maxBookings: 3 }
        ];
        
        demoSlots.forEach(slot => {
            const newSlot = document.createElement('div');
            newSlot.innerHTML = timeSlotTemplate;
            timeSlotsContainer.appendChild(newSlot);
            
            // Set values
            const row = newSlot.querySelector('.time-slot-row');
            row.querySelector('.day-select').value = slot.day;
            row.querySelector('.start-time').value = slot.startTime;
            row.querySelector('.end-time').value = slot.endTime;
            row.querySelector('.max-bookings').value = slot.maxBookings;
            
            // Add event listener to the new remove button
            newSlot.querySelector('.remove-slot').addEventListener('click', function() {
                newSlot.remove();
            });
        });
    }
    
    // Load slots if we're on the business panel
    if (timeSlotsContainer && timeSlotsContainer.dataset.loadSlots === 'true') {
        loadTimeSlots();
    }
});