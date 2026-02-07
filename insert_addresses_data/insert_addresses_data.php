<?php
// Include your database connection
include '../db_connection.php';

// Increase max execution time if needed
         // 600 seconds = 10 minutes

// Load the JSON file
$json_data = file_get_contents('philippine_region_cities_brgy.json');
$data = json_decode($json_data, true);

// Handle JSON decoding errors
if (json_last_error() !== JSON_ERROR_NONE) {
    die('Invalid JSON format: ' . json_last_error_msg());
}

// Begin transaction
$conn->begin_transaction();

try {
    // Prepare statements for insertion
    $insertRegionStmt = $conn->prepare("INSERT INTO regions (name) VALUES (?)");
    $insertProvinceStmt = $conn->prepare("INSERT INTO provinces (region_id, name) VALUES (?, ?)");
    $insertMunicipalityStmt = $conn->prepare("INSERT INTO municipalities (province_id, name) VALUES (?, ?)");
    $insertBarangayStmt = $conn->prepare("INSERT INTO barangays (municipality_id, name) VALUES (?, ?)");

    // Iterate through regions
    foreach ($data as $regionKey => $regionData) {
        // Insert region
        $insertRegionStmt->bind_param("s", $regionData['region_name']);
        $insertRegionStmt->execute();
        $regionId = $conn->insert_id;

        // Iterate through provinces
        foreach ($regionData['province_list'] as $provinceName => $provinceData) {
            // Insert province
            $insertProvinceStmt->bind_param("is", $regionId, $provinceName);
            $insertProvinceStmt->execute();
            $provinceId = $conn->insert_id;

            // Iterate through municipalities
            foreach ($provinceData['municipality_list'] as $municipalityName => $municipalityData) {
                // Insert municipality
                $insertMunicipalityStmt->bind_param("is", $provinceId, $municipalityName);
                $insertMunicipalityStmt->execute();
                $municipalityId = $conn->insert_id;

                // Iterate through barangays
                foreach ($municipalityData['barangay_list'] as $barangayName) {
                    // Insert barangay
                    $insertBarangayStmt->bind_param("is", $municipalityId, $barangayName);
                    $insertBarangayStmt->execute();
                }
            }
        }
    }

    // Commit transaction
    $conn->commit();

    echo "Data imported successfully.";

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    echo "Error: " . $e->getMessage();
} finally {
    // Close statements
    $insertRegionStmt->close();
    $insertProvinceStmt->close();
    $insertMunicipalityStmt->close();
    $insertBarangayStmt->close();

    // Close connection
    $conn->close();
}
?>
