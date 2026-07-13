<?php
    // Gallop Romania — handler formular contact (securizat)
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(403);
        echo "Ceva nu a fost in regula, te rugam sa incerci inca odata.";
        exit;
    }

    // Anti-spam: honeypot. Un bot completeaza campul ascuns "website".
    if (!empty($_POST["website"])) {
        http_response_code(200); // pretindem succes, dar nu trimitem nimic
        echo "Multumim!";
        exit;
    }

    // Curatare campuri
    $name      = strip_tags(trim($_POST["name"] ?? ""));
    $name      = str_replace(array("\r", "\n"), array(" ", " "), $name);
    $email     = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
    $telephone = strip_tags(trim($_POST["telephone"] ?? ""));
    $subject   = strip_tags(trim($_POST["subject"] ?? ""));
    $subject   = str_replace(array("\r", "\n"), array(" ", " "), $subject); // anti header-injection
    $message   = trim($_POST["message"] ?? "");

    // Validare
    if (empty($name) || empty($telephone) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Te rugam sa completezi corect formularul si sa incerci din nou.";
        exit;
    }
    if (empty($subject)) { $subject = "Solicitare de pe site"; }

    // Destinatar
    $recipient = "info@gallopromania.ro";

    // Subiect email
    $mail_subject = "[Gallop site] " . $subject;

    // Continut
    $email_content  = "Nume: $name\n";
    $email_content .= "Telefon: $telephone\n";
    $email_content .= "Email: $email\n";
    $email_content .= "Serviciu: $subject\n\n";
    $email_content .= "Mesaj:\n$message\n";

    // Headere: From = adresa proprie a domeniului (deliverability corect, SPF/DKIM),
    // Reply-To = adresa vizitatorului (raspunzi direct la el).
    $headers  = "From: Gallop Website <no-reply@gallopromania.ro>\r\n";
    $headers .= "Reply-To: $name <$email>\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    if (mail($recipient, $mail_subject, $email_content, $headers)) {
        http_response_code(200);
        echo "Felicitari, mesajul a fost trimis cu succes. Va vom contacta in cel mai scurt timp.";
    } else {
        http_response_code(500);
        echo "Oops! Ne pare rau, mesajul nu a putut fi trimis.";
    }
?>
