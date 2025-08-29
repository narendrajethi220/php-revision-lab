<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Forms & Superglobals</title>
</head>
<body>

   <?php

   $uploadsDir = 'uploads/'; //all the images inside this file
   $contactsFile = 'contacts.json'; //all the contact info inside this file

   if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name = filter_input(INPUT_POST, "name", FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST, "phone", FILTER_SANITIZE_NUMBER_INT);

    if($name && $email && $phone && isset($_FILES['image'])){
        
        // Ensure the uploads directory exists
        if(!is_dir($uploadsDir)){
            mkdir($uploadsDir,0777,true);
        }
        $imageName = time(). "_" . basename($_FILES["image"]["name"]);
        $imagePath = $uploadsDir . $imageName;
        
        if(move_uploaded_file($_FILES['image']['tmp_name'],$imagePath)){
            $contacts = file_exists($contactsFile) ? json_decode(file_get_contents($contactsFile)):[];
            
            // echo "<pre>";
            // var_dump($contacts);
            // echo "<br>";

            $contacts[]=[
                'id' => rand(100000, 200000),
                'name'  => $name,
                'email' => $email,
                'phone' => $phone,
                'image' => $imagePath
            ];
            file_put_contents($contactsFile,json_encode($contacts,JSON_PRETTY_PRINT));
            echo "Contact added: $name ($email,$phone)";
        }

        echo "Contact Added: $name ($email, $phone)";
        echo "<br>";
    }else {
        echo "Image upload failed";
    }
    
}
else {
    echo "Invalid input!";
}

?>
   <!-- GET is good when we have public data or filtering data but not good for sensitive information -->
   <form action = "" method="POST" enctype="multipart/form-data">  
    <label>Name:</label>
    <input type="text" name="name" required>
    <label>Email:</label>
    <input type="email" name="email" required>
    <label>Phone:</label>
    <input type="text" name="phone" required>
    <input type="file" name="image" accept="image/*" required></input>
    <button type="submit">Add Contact</button>    
</form>

</body>
</html>