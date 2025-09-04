<?php

class Solution{

    //ith candy is of type candyType[i], Alice can only eat n/2 of the candies but she wants to also
    //eat the maximum number of different types of candy, return the maximum number of types she can eat
    //[6, 6, 6, 6] -> she can only eat 4/2 = 2 -> but there is only one type -> so answer = 1
    //[1, 1, 2, 3] -> she can only eat 4/2 = 2 -> though there are 3 types -> answer =2

    /**
     * @param Integer[] $candyType
     * @return Integer
     */
    function distributeCandies($candyType){
        $maxCandies = count($candyType)/2;
        $uniqueCandiesArr = array_unique($candyType);
        $numberOfTypes = count($uniqueCandiesArr);

        if($numberOfTypes <= $maxCandies) return $numberOfTypes;
        else return $maxCandies;
    }


    //guess the number i picked from i to n, call a pre-defined API: (int guess(int num))
    //it returns: -1 if number picked lower than guess, 1 if higher and 0 is equal
    //return the number picked

    function guessNumber($n){
        $minNum = 1;
        $maxNum = $n;

        do {
            $picked = rand($minNum, $maxNum);
            $returned = $this->guess($picked);

            if ($returned == -1) {
                $maxNum = $picked;
            }
            elseif ($returned == 1) {
                $minNum = $picked;
            }
        } while ($returned != 0);

        return $picked;
    }

    function guess(){}


    // 19 is a happy number                                                                    //HAD TO OPTIMIZE FOR MEMORY
    //1^2 + 9^2 = 82    |   8^2 + 2^2 = 68  |   6^2 + 8^2 = 100     |   1^2 + 0^2 + 0^2 = 1
    function sum($theNumber){
        $sum = 0;
        $digits = str_split($theNumber);
        foreach($digits as $digit){
            $sum += pow($digit, 2);
        }
    }

    function isHappyNumber($theNumber){
        $slow = $theNumber; $fast = $theNumber;

        do {
            $slow = $this->sum($slow);
            $fast = $this->sum($this->sum($fast));
        } while ($slow == $fast);

        return ($slow == 1);
        


        // $minValue = 1;  $maxValue = 2147483647; $sum = 0;
        // $splittedNum = str_split($theNumber);

        // if(($theNumber < $minValue) || ($theNumber > $maxValue)) return false;

        // for($i = 0; $i < count($splittedNum); $i++){
        //     $digit = $splittedNum($i);
        //     $sum += pow($digit, 2);
        // }

        // for($i = 0; $i < strlen($theNumber); $i++){
        //     $digit = $theNumber($i);
        //     $sum += pow($digit, 2);
        // }

        // if($sum == 1){ return true; }
        // else{ return $this->isHappyNumber($sum); }
    }


}

?>