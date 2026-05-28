<!--CountryEdu WEBSITE DEVELOPMENT ASSIGNMENT - Regular Expression problem
submitted by: Mayank Prakash
TechStack used : HTML & PHP
Editor used : Sublime Text
date: 27-05-2026-->
<!DOCTYPE html>
<html>
<head>
	<title>Regular Expression Problem</title>
</head>
<body>

	<?php
$operator_pattern = "AAAB";
$Q = "A+B";

// function checking match
function chek($strg, $operator_pattern) {
    $i = 0; 
    $j = 0;
    
    echo "Checking: $strg with $operator_pattern<br>";
    
    // using while loop - for loop was not working
    while ($i < strlen($strg) && $j < strlen($operator_pattern)) { 
        echo "  s[$i]=$strg[$i] , p[$j]=$operator_pattern[$j]<br>";
        
        // checking if next char is plus
        if ($j+1 < strlen($operator_pattern) && $operator_pattern[$j+1] == '+') {
            echo "  oh found plus sign<br>";
            
            // if char not match then false
            if ($operator_pattern[$j] != $strg[$i]) {
                echo "  not matching so return false<br>";
                return false;
            }
            
            // skip all same letters
            $count = 0;
            while ($i < strlen($strg) && $strg[$i] == $operator_pattern[$j]) {  
                $i = $i + 1; 
                $count = $count + 1;
            }
            echo "  Ignored $count letters<br>";
            $j = $j + 2;          }
        else {
            // normal match without plus
            if ($operator_pattern[$j] != $strg[$i]) {
                echo "  no match found<br>";
                return false;
            }
            echo "  normal match<br>";
            $i = $i + 1;
            $j = $j + 1;
        }
    }
    
    echo "  done check<br>";
    
    
    if($i == strlen($strg) && $j == strlen($operator_pattern)) {  
        return true;
    } else {
        return false;
    }
}

// function to check
function validd($operator_pattern) {  
    for($i=0; $i<strlen($operator_pattern); $i++) {
        if($operator_pattern[$i] == '+') {
            if($i == 0 || $operator_pattern[$i-1] == '+')
             {  
                return false;  
            }
        }
    }
    return true;
}

echo "===================================<br>";
echo "       REGEX MATCHING ASSIGNMENT    <br>";
echo "===================================<br><br>";

echo "Input String: $operator_pattern<br>";
echo "Input Pattern: $Q<br>";
echo "===================================<br><br>";
echo "<br>";

// checking pattern is valid or not
if(validd($Q) == false) { 

    echo "Output: Invalid Pattern<br>";
} else {
    $ans = chek($operator_pattern, $Q);  // calling chek()
    if($ans == true) {

        echo "<br>Output: True<br>";
    } 
    else
     {
        echo "<br>Output: False<br>";
    }
}
?>
</body>
</html>