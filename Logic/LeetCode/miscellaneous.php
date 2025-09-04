<?php
    echo phpversion();

    $prices = array("perfume"=>"550", "tv"=>"5095", "spices"=>"35");
    foreach ($prices as $key => $value){
        echo 'key = '.$key.', value = '.$value.";\n";
    }

    //  USING INTERNAL POINTERS TO ACHIEVE SAME ABOVE, current() HOLDS THE VALUE OF THE POINTER
    //  reset() MUST BE CALLED WHEN USING THESE INTERNAL POINTERS IF ONE NEEDS TO RETURN TO FIRST ELEMENT 
    //  foreach() DOES NOT BOTHER ABOUT INTERNAL POINTERS
    //  --> e.g: USE current() TO MOVE TO THE SECOND ELEMENT, TRY TO CONTINUE WITH A foreach(), <--
    //  --> EXPECTING foreach() TO CONTINUE FROM THE THIRD ELEMENT - IT WILL ALWAYS START AGAIN <--
    while($element = current($prices)){
        echo key($prices);
        echo " : ";
        echo $element;
        echo "\n";
        next($prices);
    }

    // $file = fopen('C:\FireComingOutOfTheMonkey\'sHead.txt', "r");  USING SINGLE QUOTES, ' MUST BE ESCAPED
    $file = fopen("C:\\FireComingOutOfTheMonkey'sHead.txt", "r");
    while (!feof($file))
        $readByChar = fgetc($file);
        if ($readByChar !== false){
            echo ($readByChar == "\n") ? "<br />" : $readByChar;        // if(in_array($readByChar, ["\n", "\r"])){
        }                                                               //      echo "<br />"
    }                                                                   // }
    fclose($file);



    $file = fopen("C:\\FireComingOutOfTheMonkey'sHead.txt", "r");
    if ($file) {
        if (flock($file, LOCK_SH)) { // Acquire shared lock
            while (($line = fgets($file)) !== false) {      //read from file 
                echo nl2br($line); // Converts newlines to <br /> for HTML output
            }
            flock($file, LOCK_UN); // Release lock              flock($file, LOCK_EX) exclusive lock
        } else {
            echo "Couldn't acquire shared lock.";
        }
        fclose($file);                                      // SHARED LOCK: others can read but cannot write
    } else {                                                // EXCLUSIVE LOCK: others can neither read nor write
        echo "Failed to open file.";
    }

    $dumpArray = array(5, 7, 3, 0, 6, 1, 3, 9);
    if (is_array($dumpArray)){
        $length = sizeof($dumpArray);
        $str = "";
        if ($length){
            $count = 0;           // NOTE THAT $count starts at zero, reason why we use if($count++ < &length - 1)
            $str = "{";
            foreach ($dumpArray as $value){
                $str.= $value * 2;
                if ($count++ < $length - 1){    //$count++ HERE IS JUST SIMPLY INCREMENTING $count AFTER THE
                    $str.= ", ";                //COMPARISON, USING $count INSTEAD IS VALID ALSO, BUT
                }                               //$count MUST STILL BE INCREMENTED OUTSIDE THE if() $count++
            }
            $str.= "}";
        } echo $str;
    }
    else{
        echo $dumpArray;
    }

    // USING implode()
    if (is_array($dumpArray)) {                                         // IN THIS SCENERIO
        $doubled = array_map(fn($v) => $v * 2, $dumpArray);     // fn() MUST BE WRITTEN FOR Arrow Functions
        echo '{' . implode(', ', $doubled) . '}';               // function(){ } FOR Anonymous Functions
    } else {
        echo $dumpArray;
    }


  $documentRoot = $_SERVER['DOCUMENT_ROOT'];
  addslashes("Mc'Donalds");

    $portConnect = fsockopen('localhost', 8080, $errorno, $errorstr);
    if (!$portConnect){
        echo "Error: $errorno : $errorstr";
    }
    else{ echo "Connected to port 8080 successfully!";  fclose($portConnect); }


    $feedback = "Everybody's Dancing The Dance Of The";         //  strtok() modifies internal state
    $tok = strtok($feedback, " ");                              //  can't reuse it simultaneously on multiple strings
    while ($tok !== false) {                                    //  it is statefull, keeps track of position btw calls
        echo $tok . "<br>";
        $tok = strtok(" ");
    }

    // STATELESS ALTERNATIVE
    $strgs = explode(" ", $feedback);
    foreach($strgs as $strg){
        echo $strg ."<br />";
    }



    print_r(get_loaded_extensions());
    $loadedExtension = get_loaded_extensions();
    foreach ($loadedExtension as $loaded){
        print_r($loaded);
        $extensionFunction = get_extension_funcs($loaded);
        foreach ($extensionFunction as $extend){
            print_r($extend);
        }
    }

    $myObject = new stdClass();                 // SERIALIZATION DOESN'T PERSIST CLOSURES (ANONYMOUS FUNCTIONS)
    $serialObject = serialize($myObject);       // COS THEY ARE TIED TO A RUNTIME CONTEXT
    $newObject = unserialize($serialObject);    // IT ALSO DOESN'T PERSIST DATABASE HANDLES AS THEY ARE TIED TO
                                                // SYSTEM RESOURCES, RESTART DATABASE WHENEVER NEEDED



    $vote = $_REQUEST['vote'];                 //    images/media            string                     download
    if ($vote !== '0' && $vote !== '1') {  // fpassthru($fileName); file_get_contents($fileName); readfile($fileName);
        exit("Invalid vote.");
    }
    $fileName = "votes.txt"; 
    $file = fopen($fileName, 'c+'); // 'c+' allows reading/writing without truncating
    if (flock($file, LOCK_EX)) {            // Avoid Potential File Lock Race Conditions
        $fileLines = file($fileName);
        $contentArray = explode('||', $fileLines[0]);
        // $contentArray = array_map('trim', explode('||', $fileLines[0]));        //INCASE FILE HAS EXTRA SPACES
        $yes = trim($contentArray[0]);
        $no = trim($contentArray[1]);
                                                                        //CALLBACKS IN PHP:
        if ($vote == '0') $yes++;                                               // - functions passed as strings
        if ($vote == '1') $no++;                                                // - anonymous functions (closures)
                                                                                // - class methods:
        rewind($file); // Move pointer to start before writing                      [$object, 'methodName']
        ftruncate($file, 0); // Clear the file                                      [ClassName::class, 'staticMethod']
        fwrite($file, "$yes || $no");
        flock($file, LOCK_UN);

        // $insertVotes = $yes." || ".$no;
        // $file = fopen($fileName, 'w');                               // :: scope-resolution-operator
        // fputs($file, $insertVotes);                                          self::helperMethod() parent::method()
    }                                                                           // ClassName::$staticProperty
    fclose($file);                                                              // ClassName::staticMethod()
                                                                                // ClassName::CONSTANT

    // ALTERNATIVE  ensures atomic writing with file locking  ATOMIC MEANS: all or nothing, no in-btw state
                                                                        //  that's visible to other operations
    file_put_contents($fileName, "$yes || $no", LOCK_EX);




    $y =
    $q = $_GET['q'];
    $xmlDoc = new DOMDocument();
    $x = $xmlDoc -> load("album.xml");
    for ($i = 0; $i < $x -> length - 1; $i++){
        if ($x -> item($i) -> nodeType == 1){
            if ($x -> item($i) -> childNodes -> item(0) -> nodeValue == $q){
                $y = $x -> item($i) -> parentNode;
            }
        }
    }
    $allChild = $y -> childNodes;
    for ($i = 0; $i < $allChild -> length - 1; $i++){
        if ($allChild -> item($i) -> nodeType == 1){
            echo $allChild -> item($i) -> nodeName." <br />";
            echo $allChild -> item($i) -> childNodes -> item(0) -> nodeValue." <br />";
        }
    }



