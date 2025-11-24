<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = mysqli_connect("localhost", "root", "", "tes"); 
    if (!$conn) {
        die("Erreur de connexion : " . mysqli_connect_error());
    }

    
    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $product = $_POST["product"];
    $message = $_POST["message"];

   
    $sql = "INSERT INTO commandes (fullname, email, phone, address, product, message) 
            VALUES ('$fullname', '$email', '$phone', '$address', '$product', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "Commande enregistrée avec succès !";
    } else {
        echo "Erreur : " . mysqli_error($conn);
    }

    mysqli_close($conn);
} else {
    echo "Accès interdit!!.";
}
?>
