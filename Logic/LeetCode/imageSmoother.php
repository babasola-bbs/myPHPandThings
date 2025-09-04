<?php

/**                                         //Design a smoother 2D-matrix, make the grayscale of each cell become the
 * @param Integer[][] $twoDmatrix           //average grayscale of all its surrounding cells + itself. If a cell has less
 * @return Integer[][]                      //8 surrounding cells, use as many as you can (rounding down)
 */
function imageSmoother($twoDmatrix){
    $twoDmatrixToBeReturned = [];                               //  input: [[1, 1, 1], [1, 0, 1], [1, 1, 1]]
    foreach($twoDmatrix as $key1 => $row){                      //  output: [[0, 0, 0], [0, 0, 0], [0, 0, 0]]
        foreach($row as $key2 => $value){ 
            $newValueArr = [];                                   //  for points (0, 0) (0,2) (2, 0) (2, 2)
                                                                 //              avg-grayscale = floor(3/4) = 0.75 = 0
            //current row
            $newValueArr[] = $value;                             //  for points  (0, 1) (1, 0) (1, 2) (2, 1)
            if(isset($row[$key2 - 1])){                          //              avg-grayscale = floor(5/6) = 0.8333333 = 0
                $newValueArr[] =  $row[$key2 - 1];
            }                                                   //  for point (1, 1) avg-grayscale = floor(8/9) = 0.88889 = 0
            if(isset($row[$key2 + 1])){
                $newValueArr[] =  $row[$key2 + 1];
            }                                                                

            //previous row
            if(isset($twoDmatrix[$key1 - 1][$key2])){
                $newValueArr[] =  $twoDmatrix[$key1 - 1][$key2];
            }
            if(isset($twoDmatrix[$key1 - 1][$key2 - 1])){
                $newValueArr[] =  $twoDmatrix[$key1 - 1][$key2 - 1];
            }
            if(isset($twoDmatrix[$key1 - 1][$key2 + 1])){
                $newValueArr[] =  $twoDmatrix[$key1 - 1][$key2 + 1];
            }

            //next row
            if(isset($twoDmatrix[$key1 + 1][$key2])){
                $newValueArr[] =  $twoDmatrix[$key1 - 1][$key2];
            }
            if(isset($twoDmatrix[$key1 + 1][$key2 - 1])){
                $newValueArr[] =  $twoDmatrix[$key1 - 1][$key2 - 1];
            }
            if(isset($twoDmatrix[$key1 + 1][$key2 + 1])){
                $newValueArr[] =  $twoDmatrix[$key1 - 1][$key2 + 1];
            }

            $newValue = floor(array_sum($newValueArr) / count($newValueArr));
            $twoDmatrixToBeReturned[$key1][$key2] = $newValue;
        }
    }
    return $twoDmatrixToBeReturned;
}


/**
 * @param String $name
 * @param String $typed
 * @return boolean
 */
function isLongPressed($name, $typed){
    if($name == $typed) return true;

    $arr = str_split($name);
    $patt = "";

    foreach($arr as $char){
        $patt .= $char. "+";
    }
    if(preg_match("/^$patt$/", $typed)){
        return true;
    }
    return false;
}

?>