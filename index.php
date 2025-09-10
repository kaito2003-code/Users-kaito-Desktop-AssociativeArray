<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 


       $ages = [
        'Bob' => 45,
        'Alice' => 30,
        'John' => 55
       ];

       $ages['Bob'] = 25;

       echo "Bob is {$ages['Bob']} years old";
    
    ?>
 


   
    
</body>
</html>