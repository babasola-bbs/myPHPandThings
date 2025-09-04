<?php

// ADD TWO NUMBERS FROM TWO LINKED LISTS

class ListNode{
    public $value = 0;
    public $next = null;

    function __construct($value=0, $next=null)
    {
        $this->value = $value;
        $this->next = $next;
    }
}

class Solution{
                                                        // PHP WILL COERCE THE STRINGS INTO INT FOR THE ADDITION
    /**                                                                 // $sum = join('', $arr1) + join('', $arr2)
     * @param ListNode $l1                                              // array_reverse(str_split((string)$num))
     * @param ListNode $l2
     * @return ListNode
     */
    function addTwoNumbers($l1, $l2){
        $arr1 = [];     $arr2 = [];
        for($i = 0; $i < $this->length($l1); $i++){
            if(!isset($item1)){
                $item1 = $l1;
            }
            else{
                $item1 = $item1->next;
            }
            array_push($arr1, $item1->value);
        }

        for($i = 0; $i < $this->length($l2); $i++){
            if(!isset($item2)){
                $item2 = $l2;
            }
            else{
                $item2 = $item2->next;
            }
            array_push($arr2, $item2->value);
        }

        $max = max([count($arr1), count($arr2)]);
        $sumArr = [];
        $fraction = 0;

        for($i = 0; $i < $max; $i++){
            $sumNumber = (int)$arr1[$i] + (int)$arr2[$i] + $fraction;
            if($sumNumber >= 10){
                $sumArr[$i] = end(str_split($sumNumber));
                $fraction = 1;
            }
            else{
                $sumArr[$i] = $sumNumber;
                $fraction = 0;
            }
        }

        if($fraction == 1){ array_push($sumArr, 1); }

        for($i = 0; $i < count($sumArr); $i++){
            if(!isset($sumList)){
                $sumList = new ListNode($sumArr[$i], null);
                $currentNode = $sumList;
            }
            else{
                $currentNode->next = new ListNode($sumArr[$i], null);
                $currentNode = $currentNode->next;
            }
        }

        return $sumList;
    }

    function length($aList){
        $count = 0;
        while(isset($aList->value)){
            $count++;
            $aList = $aList->next;
        }
        return $count;
    }    
}
?>