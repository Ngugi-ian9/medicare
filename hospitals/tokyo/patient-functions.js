// ========================================
// PATIENT PORTAL - JAVASCRIPT FUNCTIONS
// ========================================

// ===== BOOK APPOINTMENT =====
function bookAppointment() {
    alert(`📅 Book Appointment\n\nThis would open the appointment booking form.`);
    // window.location.href = `book-appointment.php`;
}

// ===== VIEW APPOINTMENT =====
function viewAppointment(id) {
    alert(`📅 Viewing Appointment #${id}\n\nThis would show the appointment details.`);
    // window.location.href = `view-appointment.php?id=${id}`;
}

// ===== CANCEL APPOINTMENT =====
function cancelPatientAppointment(id) {
    if (confirm(`❌ Are you sure you want to cancel appointment #${id}?`)) {
        alert(`❌ Appointment #${id} has been cancelled.`);
        // fetch(`cancel-appointment.php?id=${id}`, { method: 'POST' })
        //     .then(response => response.json())
        //     .then(data => { if(data.success) location.reload(); });
    }
}

// ===== RESCHEDULE APPOINTMENT =====
function rescheduleAppointment(id) {
    alert(`🔄 Reschedule Appointment #${id}\n\nThis would open the reschedule form.`);
    // window.location.href = `reschedule-appointment.php?id=${id}`;
}

// ===== VIEW MEDICAL RECORD =====
function viewMedicalRecord() {
    alert(`📋 Viewing Medical Records\n\nThis would show your medical records.`);
    // window.location.href = `medical-records.php`;
}

// ===== VIEW TEST RESULTS =====
function viewTestResults() {
    alert(`🔬 Viewing Test Results\n\nThis would show your lab test results.`);
    // window.location.href = `test-results.php`;
}

// ===== SEND MESSAGE =====
function sendMessage() {
    const message = prompt(`💬 Send Message to your doctor\n\nEnter your message:`);
    if (message !== null && message.trim() !== '') {
        alert(`✅ Message sent to your doctor.\n\nYour message: ${message}`);
        // fetch(`send-message.php`, { 
        //     method: 'POST', 
        //     body: JSON.stringify({ message: message })
        // })
        //     .then(response => response.json())
        //     .then(data => { if(data.success) location.reload(); });
    }
}

// ===== REQUEST REFILL =====
function requestRefill() {
    alert(`💊 Requesting Prescription Refill\n\nThis would open the refill request form.`);
    // window.location.href = `request-refill.php`;
}

// ===== UPDATE PROFILE =====
function updatePatientProfile() {
    alert(`✏️ Updating Profile\n\nThis would open the profile edit form.`);
    // window.location.href = `edit-profile.php`;
}

// ===== VIEW BILLING =====
function viewBilling() {
    alert(`💰 Viewing Billing Information\n\nThis would show your billing history.`);
    // window.location.href = `billing-history.php`;
}

console.log('✅ Patient functions loaded successfully!');
