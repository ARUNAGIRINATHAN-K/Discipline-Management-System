<?php
// =============================================
// db_helpers.php
// Helper functions to replace MySQL Triggers
// For InfinityFree Hosting
// =============================================

function getDBConnection() {
    $host = 'localhost';           // Usually this
    $user = 'your_infinityfree_username';   // Change this
    $pass = 'your_infinityfree_password';   // Change this
    $dbname = 'student_discipline_db';      // Change if needed

    $db = new mysqli($host, $user, $pass, $dbname);
    
    if ($db->connect_error) {
        die("Connection failed: " . $db->connect_error);
    }
    
    $db->set_charset("utf8mb4");
    return $db;
}

// =============================================
// 1. Auto Set Year from Batch
// =============================================
function getYearFromBatch($batch) {
    if (empty($batch)) return null;
    
    $batch = trim($batch);
    
    switch ($batch) {
        case '2022-2026': return 'IV';
        case '2023-2027': return 'III';
        case '2024-2028': return 'II';
        case '2025-2029': return 'I';
        default: return null;
    }
}

// =============================================
// 2. Move Record to deleted_discipline BEFORE DELETE
// =============================================
function moveToDeleted($s_id) {
    $db = getDBConnection();
    
    // Fetch record
    $stmt = $db->prepare("SELECT * FROM regular_discipline WHERE s_id = ?");
    $stmt->bind_param("i", $s_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $record = $result->fetch_assoc();
    
    if ($record) {
        $insert = $db->prepare("
            INSERT INTO deleted_discipline 
            (s_id, sreg_no, s_name, year, batch, dept, entry_date, entry_time, 
             issue_id, status, close_date, occurrence, file_upload, action_taken, 
             mentor, advisor, high_alert, academic_year, semester, t_id, 
             remarks, entered_by, sem_status)
            VALUES 
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $insert->bind_param("isssssssissssssisississ",
            $record['s_id'], $record['sreg_no'], $record['s_name'], 
            $record['year'], $record['batch'], $record['dept'], 
            $record['entry_date'], $record['entry_time'], 
            $record['issue_id'], $record['status'], 
            $record['close_date'], $record['occurrence'], 
            $record['file_upload'], $record['action_taken'], 
            $record['mentor'], $record['advisor'], 
            $record['high_alert'], $record['academic_year'], 
            $record['semester'], $record['t_id'], 
            $record['remarks'], $record['entered_by'], 
            $record['sem_status']
        );
        
        $insert->execute();
    }
    
    $stmt->close();
    $db->close();
}

// =============================================
// 3. Safe Insert New Discipline Record
// =============================================
function insertDisciplineRecord($data) {
    $db = getDBConnection();
    
    // Auto set year
    if (!empty($data['batch'])) {
        $data['year'] = getYearFromBatch($data['batch']);
    }
    
    $sql = "INSERT INTO regular_discipline 
            (sreg_no, s_name, year, batch, dept, entry_date, entry_time, 
             issue_id, status, occurrence, file_upload, action_taken, 
             mentor, academic_year, semester, entered_by, sem_status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $db->prepare($sql);
    $stmt->bind_param("sssssssssisssissi",
        $data['sreg_no'], 
        $data['s_name'], 
        $data['year'], 
        $data['batch'], 
        $data['dept'], 
        $data['entry_date'], 
        $data['entry_time'] ?? null,
        $data['issue_id'], 
        $data['status'] ?? 'Pending', 
        $data['occurrence'] ?? 1, 
        $data['file_upload'] ?? null, 
        $data['action_taken'] ?? null, 
        $data['mentor'] ?? null, 
        $data['academic_year'] ?? null, 
        $data['semester'] ?? null, 
        $data['entered_by'] ?? 'System',
        $data['sem_status'] ?? 0
    );
    
    $success = $stmt->execute();
    $new_id = $success ? $stmt->insert_id : null;
    
    $stmt->close();
    $db->close();
    
    return $new_id;
}

// =============================================
// 4. Safe Update Discipline Record
// =============================================
function updateDisciplineRecord($data) {
    $db = getDBConnection();
    
    // Auto set year if batch is updated
    if (!empty($data['batch'])) {
        $data['year'] = getYearFromBatch($data['batch']);
    }
    
    $sql = "UPDATE regular_discipline SET 
            sreg_no = ?, s_name = ?, year = ?, batch = ?, dept = ?, 
            entry_date = ?, issue_id = ?, status = ?, occurrence = ?, 
            action_taken = ?, mentor = ?, remarks = ? 
            WHERE s_id = ?";
    
    $stmt = $db->prepare($sql);
    $stmt->bind_param("ssssssssssssi",
        $data['sreg_no'], $data['s_name'], $data['year'], $data['batch'], 
        $data['dept'], $data['entry_date'], $data['issue_id'], 
        $data['status'], $data['occurrence'], $data['action_taken'], 
        $data['mentor'], $data['remarks'] ?? null, $data['s_id']
    );
    
    $success = $stmt->execute();
    $stmt->close();
    $db->close();
    
    return $success;
}
?>