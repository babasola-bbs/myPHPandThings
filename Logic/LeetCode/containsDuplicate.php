<?php

class Solution{


    /**
     * @param  Integer[] $arr
     * @return Boolean
     */
    function containsDuplicate1($arr){
        $uniqueArr = array_unique($arr);
        if(count($arr) == count($uniqueArr)){
            return false;
        }
        else{ return true; }
    }




    /**
     * @param Integer[] $theArr                             //return true if there are two distinct indices, such that
     * @param Integer $k                                    //$theArr[i] == $theArr[j] and abs(i - j) <= $k
     * @return Boolean
     */
    function containsDuplicate2($theArr, $k){
        for($i = 0; $i < count($theArr); $i++){
            for($j = 0; $j < count($theArr); $j++){
                    if(($i != $j) && ($theArr[$i] == $theArr[$j])){
                        if(abs($i - $j) <= $k){
                            return true;
                        }
                    }
            }
        }
        return false;
    }


    function optimizedForExtremelyLongArrays($theLongArr, $k){
        for($i = 0; $i < count($theLongArr); $i++){
            $keys = array_keys($theLongArr, $theLongArr[$i]);  //RETURNS OTHER KEYS WITH SAME VALUE AS $theLongArr[$i]
            foreach($keys as $j){
                if(($i != $j) && (abs($i - $j) <= $k)){
                    return true;
                }
            }
        }
        return false;
    }

}

?>
