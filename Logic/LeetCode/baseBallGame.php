 <?php

// You are given a list of strings ops, where ops[i] is the ith operation to be applied:
//   - an integer: record a new score of that integer
//   - "+" : record a new score that is the sum of previous two scores
//   - "D" : record a new score that is double the previous score
//   - "C" : remove previous score from record
//   - return the sum of the scores left in the record

class Solution{

    /**
     * @param String[] $ops
     * @return Integer
     */
    function calculateScores($ops){
        $sumArr = [];
        foreach($ops as $value){
            $theValue = intval($value);         // is_int($value)
            if($theValue){                 
                $sumArr = (int)$value;
            }
            else if($value == "+"){
                $count = count($sumArr);
                $sumArr = $sumArr[$count - 2] + $sumArr[$count - 1];
            }
            else if($value == "D"){
                $count = count($sumArr);
                $sumArr = $sumArr[$count - 1] * 2;
            }
            else if($value == "C"){
                // $sumArr = array_pop($sumArr);    REMOVES, BUT RETURNS THE ELEMENT IT REMOVED
                $count = count($sumArr);
                $sumArr = array_slice($sumArr, 0, $count - 1);
            }
        }
        return array_sum($sumArr);
    }


    /**
     * @param String[] $arr1
     * @param String[] $arr2
     * @return Boolean
     */
    function arrayStringsAreEqual($arr1, $arr2){
        $word1 = implode("", $arr1);
        $word2 = implode("", $arr2);
        return ($word1 == $word2 ? true : false);
    }


}



 ?>