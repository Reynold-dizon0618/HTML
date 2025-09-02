<!-- Hello World!

<h1>Hello World!</h1>

<style>
    h1 {
        color: blue;
    }
</style>

<script>
    alert("Hello World")
</script>-->

<?php
    //echo "Hello World!";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- <h1> This is my first PHP page </h1> -->
    <?php
        //echo "Hello World!";

        // Variable

        // $a = 5;
        // var_dump($a);

        // var_dump("John");
        // var_dump(3.14);
        // var_dump(true);
        // var_dump([1, 2, 3]);
        // var_dump(null);
        //echo $a;

        // Variable Scope

        // $a = 5;
        //echo $a;

        // function test ()
        // {
        //     static $a = 6;
        //     echo $a;
        //     echo "<br>";
        //     $a++;
        // }

        //  test(); // 6
        // test(); // 6
        // test(); // 6
        // test(); // 7
        // echo $a;

        // Echo and Print

        // echo ("Hello! <br>"), ("Hello! <br>");
        // echo "World! <br>", "World! <br>";
        // print ("Hello! <br>");
        // print "Hello! <br>";
        // // echo print("Hi!");

        // Data Types

        // $a  = "Reynold"; //String
        // $b = 28; //Integer
        // $c = 3.14; //Float
        // $d = true; //Boolean
        // $e = [1,2,3]; //Array
        // $f = new stdClass(); //Object
        // $g = null; //Null
        // $h = fopen("php_practice.php", "r");

        // var_dump($a);
        // echo "<br>";
        // var_dump($b);
        // echo "<br>";
        // var_dump($c);
        // echo "<br>";
        // var_dump($d);
        // echo "<br>";
        // var_dump($e);
        // echo "<br>";
        // var_dump($f);
        // echo "<br>";
        // var_dump($g);
        // echo "<br>";
        // var_dump($h);
        // echo "<br>";

        // Strings

        // $a = "blue";
        // $name = "<h1 style='color:$a'>Reanze Pineda";s
         // $name = "<h1 style=\"color:$a\">Reanze Pineda";
        // $name = "Reanze Pineda";

        // echo strlen($name), "<br>";
        // echo str_word_count($name), "<br>";
        // echo strpos($name, "R"), "<br>";
        // echo strtoupper($name), "<br>";
        // echo strtolower($name), "<br>";
        // echo str_replace("Pineda", "Aguilar", $name), "<br>";
        // echo strrev($name), "<br>";
        // echo trim($name), "<br>";
        // echo print_r(explode("a", $name), "<br>");

        //concatinate
        // $x = "Hello";
        // $y = "World!";
        // echo $x ." ". $y ."<br>";
        // echo "$x $y" ."<br>";
        // echo '$x $y <br>' ;

        //slicing
        // $x = "Hello";
        // $y = "World!";
        // echo substr($x, 1, 4), "<br>"; 
        // echo substr($x, 1), "<br>";
        // echo substr($x, -5, 2), "<br>"; 

        //Escape Characters
        // $a = "sample";
        // $x = "John \"Pogi\" Doe";
        // echo $x
        
        // Numbers
        // $a = -1; //int
        // $b = 1.0; //float
        // $c = "5 eggs"; //string

        // $d = PHP_INT_MAX , "<br>";
        // $d = PHP_INT_MAX , "<br>";
        // echo $d
        // echo PHP_INT_MAX, "<br>";
        // echo PHP_INT_MIN, "<br>";
        // echo PHP_INT_SIZE, "<br>";
        // echo is_int($a);
        // echo PHP_FLOAT_MAX, "<br>";
        // echo PHP_FLOAT_MIN, "<br>";
        // echo PHP_FLOAT_DIG, "<br>";
        // echo PHP_FLOAT_EPSILON, "<br>";
        // echo is_float($b), "<br>";

        // echo is_numeric($c);

   
        $a  = "Reynold"; //String
        $b = 5; //Integer
        $c = 3.14; //Float
        $d = true; //Boolean
        $e = [1,2,3]; //Array
        $f = new stdClass(); //Object
        $g = null; //Null
        $h = fopen("php_practice.php", "r"); //resource

        //  $a=  (string) $a; 
        // $b = (string) $b;
        // $c = (string) $c;
        // $d = (string) $d;
        // $e =  $e;
        // $f =  $f;
        // $g = (string) $g;
        // $h = (string) $h;


        // casting - string
        // $a=  (string) $a; 
        // $b = (string) $b;
        // $c = (string) $c;
        // $d = (string) $d;
        // $e =  $e;
        // $f =  $f;
        // $g = (string) $g;
        // $h = (string) $h;

        // casting - int
        // $a = (int) $a; 
        // $b = (int) $b;
        // $c = (int) $c;
        // $d = (int) $d;
        // $e = (int) $e;
        // $f =  $f;
        // $g = (int) $g;
        // $h = (int) $h;
        
        // casting - float
        // $a = (float)  $a; 
        // $b = (float)  $b;
        // $c = (float)  $c;
        // $d = (float)  $d;
        // $e = (float)  $e;
        // $f =  $f;
        // $g = (float)  $g;
        // $h = (float)  $h;
        
        // casting - boolean
        // $a = (bool)  $a; 
        // $b = (bool)  $b;
        // $c = (bool)  $c;
        // $d = (bool)  $d;
        // $e = (bool)  $e;
        // $f = (bool)  $f;
        // $g = (bool)  $g;
        // $h = (bool)  $h;

        // casting - array
        // $a = (array) $a; 
        // $b = (array) $b;
        // $c = (array) $c;
        // $d = (array) $d;
        // $e = (array) $e;
        // $f = (array) $f;
        // $g = (array) $g;
        // $h = (array) $h;



        //var_dump($a);
       // echo "<br>";
       // var_dump($b);
       // echo "<br>";
       // var_dump($c);
        //echo "<br>";
        //var_dump($d);
       // echo "<br>";
       // var_dump($e);
       // echo "<br>";
       // var_dump($f);
       // echo "<br>";
       // var_dump($g);
       // echo "<br>";
       // var_dump($h);
       // echo "<br>";

        //php math
       // $pi = pi();
        //echo $pi, "<br>"

   // $minNumber = min (300, 3, 80, 4, 98);
   // $maxNUmber = min (300, 3, 80, 4, 98);

   // echo $minNumber, "<br>";
    //echo $maxNumber, "<br>";

   // $num = 5;
   // echo abs($num), "<br>";
    
   // $sqrt = sqrt(9);
    //echo $sqrt, "<br>";

    //$rounded = round(3.49, 1);
   // echo $rounded, "<br>";

    //echo PHP_INT_MAX, "<br>";
    //echo PHP_INT_MIN, "<br>";
   // echo rand(), "<br>";

   // echo rand(5, 30), "<br>";

    //php constant
    define("GREETING", "Hello");
    echo GREETING; 
    


    ?>
</body>
</html>