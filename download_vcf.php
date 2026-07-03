<?php
require_once 'config.php';

// Set headers for download
header('Content-Type: text/vcard');
header('Content-Disposition: attachment; filename="AidPak_Emergency_Contacts.vcf"');

// Fetch all active emergency numbers
$sql = "SELECT service_name, phone_number FROM emergency_numbers WHERE status = 'active'";
$result = $conn->query($sql);

$vcf_content = "";

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $name = $row['service_name'];
        $phone = $row['phone_number'];
        
        $vcf_content .= "BEGIN:VCARD\n";
        $vcf_content .= "VERSION:3.0\n";
        $vcf_content .= "FN:AidPak - " . $name . "\n";
        $vcf_content .= "TEL;TYPE=WORK,VOICE:" . $phone . "\n";
        $vcf_content .= "ORG:AidPak Emergency\n";
        $vcf_content .= "END:VCARD\n";
    }
} else {
    // Fallback if no numbers found
    $vcf_content = "BEGIN:VCARD\nVERSION:3.0\nFN:AidPak Emergency Support\nTEL;TYPE=WORK,VOICE:1122\nEND:VCARD\n";
}

echo $vcf_content;
exit;
?>
