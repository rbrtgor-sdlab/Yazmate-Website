<?php

function sendBookingEmail($email, $name, $bookingID){
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        return false;
    }
    
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $bookingID = htmlspecialchars($bookingID, ENT_QUOTES, 'UTF-8');
    
    $message = "Dear $name,\n\n";
    $message .= "Your booking #$bookingID has been received.\n\n";
    $message .= "Thank you for choosing Yazmate Ventures Limited.\n\n";
    $message .= "Best regards,\n";
    $message .= "Yazmate Ventures Limited";
    
    $headers = "From: noreply@yazmate.com\r\n";
    $headers .= "Reply-To: support@yazmate.com\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    return mail($email, "Booking Confirmation", $message, $headers);
}
?>