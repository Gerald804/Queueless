<?php
function bookAppointment($userId, $baseWait = 10) {
    global $pdo;

    // Count people already in queue
    $stmt = $pdo->query("SELECT COUNT(*) AS total FROM appointments");
    $row = $stmt->fetch();
    $queueCount = $row['total'];

    // Calculate queue position
    $queuePosition = $queueCount + 1;

    // Appointment start time = NOW + (queueCount * baseWait minutes)
    $appointmentTime = date("Y-m-d H:i:s", strtotime("+".($queueCount * $baseWait)." minutes"));

    // Insert new appointment
    $sql = "INSERT INTO appointments (user_id, queue_position, appointment_time) 
            VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId, $queuePosition, $appointmentTime]);

    return [
        'queue_position' => $queuePosition,
        'appointment_time' => $appointmentTime
    ];
}
?>