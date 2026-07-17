// ========================================
// DOCTOR PANEL - JAVASCRIPT FUNCTIONS
// ========================================

// ===== VIEW PATIENT =====
function viewPatient(id) {
    alert(`👤 Viewing Patient #${id}\n\nThis would show the patient's complete medical record.`);
    // window.location.href = `view-patient.php?id=${id}`;
}

// ===== CONFIRM APPOINTMENT =====
function confirmAppointment(id) {
    if (confirm(`✅ Confirm appointment #${id}?`)) {
        alert(`✅ Appointment #${id} has been confirmed.`);
        // fetch(`confirm-appointment.php?id=${id}`, { method: 'POST' })
        //     .then(response => response.json())
        //     .then(data => { if(data.success) location.reload(); });
    }
}

// ===== CANCEL APPOINTMENT =====
function cancelAppointment(id) {
    if (confirm(`❌ Cancel appointment #${id}?`)) {
        alert(`❌ Appointment #${id} has been cancelled.`);
        // fetch(`cancel-appointment.php?id=${id}`, { method: 'POST' })
        //     .then(response => response.json())
        //     .then(data => { if(data.success) location.reload(); });
    }
}

// ===== COMPLETE APPOINTMENT =====
function completeAppointment(id) {
    if (confirm(`✅ Mark appointment #${id} as completed?`)) {
        alert(`✅ Appointment #${id} has been marked as completed.`);
        // fetch(`complete-appointment.php?id=${id}`, { method: 'POST' })
        //     .then(response => response.json())
        //     .then(data => { if(data.success) location.reload(); });
    }
}

// ===== VIEW RECORD =====
function viewRecord(id) {
    alert(`📋 Viewing Medical Record #${id}\n\nThis would show the patient's medical records.`);
    // window.location.href = `view-record.php?id=${id}`;
}

// ===== REPLY TO PATIENT =====
function replyToPatient(id) {
    const reply = prompt(`💬 Reply to patient message #${id}\n\nEnter your reply:`);
    if (reply !== null && reply.trim() !== '') {
        alert(`✅ Reply sent to patient #${id}\n\nYour reply: ${reply}`);
        // fetch(`reply-patient.php?id=${id}`, { 
        //     method: 'POST', 
        //     body: JSON.stringify({ reply: reply })
        // })
        //     .then(response => response.json())
        //     .then(data => { if(data.success) location.reload(); });
    }
}

// ===== EDIT PROFILE =====
function editProfile() {
    alert(`✏️ Editing Doctor Profile\n\nThis would open the profile edit form.`);
    // window.location.href = `edit-profile.php`;
}

// ===== UPDATE SCHEDULE =====
function updateSchedule() {
    alert(`⏰ Updating Schedule\n\nThis would open the schedule management form.`);
    // window.location.href = `manage-schedule.php`;
}

// ===== VIEW PATIENT HISTORY =====
function viewPatientHistory(id) {
    alert(`📋 Viewing Patient History #${id}\n\nThis would show the patient's complete medical history.`);
    // window.location.href = `patient-history.php?id=${id}`;
}

console.log('✅ Doctor functions loaded successfully!');
