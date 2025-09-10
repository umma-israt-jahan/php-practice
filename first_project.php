<!DOCTYPE html>
<html>
    <head>
         <link rel="stylesheet" href="first_project.css">
    </head>
<body>
<body>

<div class="container">
    <h2>Contact Form</h2>
    <form method="post" action="">
        <input type="text" name="name" placeholder="Enter your name" required>
        <input type="email" name="email" placeholder="Enter your email" required>
        <textarea name="message" placeholder="Enter your message" required></textarea>
        <button type="submit">Send</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = htmlspecialchars($_POST["name"]);
        $email = htmlspecialchars($_POST["email"]);
        $message = htmlspecialchars($_POST["message"]);

        echo "<div class='output'>";
        echo "<h3> Form Submitted!</h3>";
        echo "<p><strong>Name:</strong> $name</p>";
        echo "<p><strong>Email:</strong> $email</p>";
        echo "<p><strong>Message:</strong> $message</p>";
        echo "</div>";
    }

   
for ($i = 1; $i <= 5; $i++) {
    echo $i . ". depressed <br>";
}

$i = 1;
while ($i <= 5) {
    echo $i . "<br>";
    $i++;
}


$fruits = ["Mango", "Apple", "Banana"];

foreach ($fruits as $fruit) {
    echo $fruit . "<br>";
}


for ($i = 1; $i <= 20; $i++) {
    if ($i % 2 == 0) {
        echo $i . " is Even<br>";
    } else {
        echo $i . " is Odd<br>";
    }
}



for ($i = 1; $i<=100; $i++){
    if ($i % 3 == 0 && $i % 5==0 ){
        echo "multifiled <br>";
    } elseif ( $i % 3==0){
        echo "israt <br>";
    } elseif ($i % 5==0){
        echo "fariha <br>";
    } else {
        echo $i ."<br>";
    }
    
}



    ?>

</body>
</html>