<?php
require_once 'config/database.php';

echo "🔄 Testing Database Connection...\n\n";

// Test Central DB
$central = Database::getCentral();
if ($central) {
    echo "✅ Central Database Connected\n";
    
    // Get users
    $result = $central->query("SELECT email, full_name, user_type FROM users");
    echo "\n📋 Users:\n";
    while ($row = $result->fetch_assoc()) {
        echo "  - {$row['full_name']} ({$row['email']}) - {$row['user_type']}\n";
    }
}

echo "\n";

// Test Hospital DB
$hospitals = Database::getAllHospitals();
foreach ($hospitals as $h) {
    echo "🏥 {$h['name']}\n";
    $db = Database::getHospital($h['slug']);
    if ($db) {
        echo "  ✅ Connected\n";
        
        // Count doctors
        $result = $db->query("SELECT COUNT(*) as total FROM doctors");
        $count = $result->fetch_assoc()['total'];
        echo "  👨‍⚕️ Doctors: $count\n";
        
        // Count patients
        $result = $db->query("SELECT COUNT(*) as total FROM patients");
        $count = $result->fetch_assoc()['total'];
        echo "  👤 Patients: $count\n";
    } else {
        echo "  ❌ Failed to connect\n";
    }
}
?>
