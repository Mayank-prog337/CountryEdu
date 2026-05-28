<!--CountryEdu WEBSITE DEVELOPMENT ASSIGNMENT - N Queen problem
submitted by: Mayank Prakash
TechStack used : HTML & PHP
Editor used : Sublime Text
date: 27-05-2026-->
<!DOCTYPE html>
<html>
<head>
	<title>N-QUEEN PROBLEM</title>
</head>
<body>

	<?php


$chessboardSize = 4;  // chessboard size

// void(blank) board
$board = array();

for($i=0; $i<$chessboardSize; $i++) {
    for($j=0; $j<$chessboardSize; $j++) {
        $board[$i][$j] = 0;
    }
}

$Fix = array();
$totalCalls = 0;  // finding any kind of error

//checking if QUEEN is safe or not
function queenPosition_Safe($board, $row, $col, $chessboardSize) {
    // checking upward same column
    for($i=0; $i<$row; $i++) {
        if($board[$i][$col] == 1) {
            return false;
        }
    }
    
    //Checks left diagonal up
    $r = $row;
    $c = $col;
    while($r >= 0 && $c >= 0) {
        if($board[$r][$c] == 1) {
            return false;
        }
        	$r--;
        	$c--;
    }
    
    //checkS right diagonal up
    $r = $row;
    $c = $col;
    while($r >= 0 && $c < $chessboardSize) {
        if($board[$r][$c] == 1) {
            return false;
        }
        	$r--;
        	$c++;
    }
    
    return true;
}
// main backtracking function
function soultionN_Queen($board, $row, $chessboardSize, &$Fix) {
    global $totalCalls;
    $totalCalls++; 
    
    if($row == $chessboardSize) 
    {
        $tempSolution = array();
        for($i=0; $i<$chessboardSize; $i++) {
            $queue = "";
            for($j=0; $j<$chessboardSize; $j++) {
                if($board[$i][$j] == 1) {
                    $queue .= "Q ";
                } else {
                    $queue .= "# ";
                }
            }
            $tempSolution[] = $queue;
        }
        $Fix[] = $tempSolution;
        return;
    }
    
    for($col=0; $col<$chessboardSize; $col++)
     {
        if(queenPosition_Safe($board, $row, $col, $chessboardSize)) {
            $board[$row][$col] = 1;  // queen's Placement
            soultionN_Queen($board, $row+1, $chessboardSize, $Fix);
            $board[$row][$col] = 0;  // BackTracking*
        }
    }
}

// calling the function
soultionN_Queen($board, 0, $chessboardSize, $Fix);

// printing results....
echo "<pre>";
echo "<br>";
echo "       <center>N-QUEEN</center>        <br>";
echo "<center>================================</center><br>";
echo "<center>Board size (N): $chessboardSize</center><br>";
echo "<center>Total Solutions found: " . count($Fix) . "</center><br>";
echo "<center>================================</center><br><br>";

	if(count($Fix) == 0)
 {
    echo "<center>No solutions for N = $chessboardSize .</center><br>";
    echo "<center>Maybe increase N or check logic</center><br>";
} else
 {
    for($i=0; $i<count($Fix); $i++)
     {
        echo "<center>Solution " . ($i+1) . ":</center><br>";
        echo "<center>-----------</center><br>";
        
       for($j=0; $j<$chessboardSize; $j++)
         	{
            echo "<center>". $Fix[$i][$j] . "</center><br>";
        }
        echo "<br>";
    }
}
echo "</pre>";



//Output Format in ARRAY format.
echo"<hr>";
echo"<center><strong>OUTPUT(O/P) Fromat</strong></center><br>";
echo "<center>input: n= " . $chessboardSize . "</center><br>";
//Required Output Fromat in array

$arrOutputFormat = array();
for ($i = 0 ; $i<count($Fix); $i++)
{
	$res = array();
	for ($j = 0 ; $j<$chessboardSize; $j++)
	{
		/*Space removal*/
		$strRow = str_replace(" "," ",$Fix[$i][$j]);
		$res = $strRow;
	}
	$arrOutputFormat[] = $res;
}

echo "<center>OUTPUT(o/p):  " . json_encode($arrOutputFormat) . "</center><br>";
echo "<center>Total Final Count: " . count($Fix) . "</center><br>";
?>
</body>
</html>