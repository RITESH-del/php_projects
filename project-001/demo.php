<?php 
# Task Tracker via CLI
 echo "Task CLI is now running\n==============Enter 0 to Exit=================\n";

 $pattren1 = '/add/';
 $pattren2 = '/update/';
 $pattren3 = '/delete/';
 $pattren4 = '/mark-in-progress/i';
 $pattren5 = '/list/';
 $pattren6 = '/list done/';
 $pattren7 = '/list in-progress/';
 $pattren8 = '/list todo/';
 $patten9 = '/mark-done/';

//my code
//  function extractTextBetweenQuotes($string){
//     preg_match_all('/"([^"]*)"/', $string, $matches);
//     return $matches[1][0] ?? null; // array of texts between quotes
// }

//ChaGpt code
function extractTextBetweenQuotes($string) {
    // Match all text inside double quotes
    if (preg_match_all('/"([^"]*)"/', $string, $matches) && !empty($matches[1])) {
        return $matches[1][0]; // Return the first match
    }
    // Return null if no quoted text found
    return null;
}

function extractNumberFromString($string){
    preg_match_all('/\d+/', $string, $matches);
    return $matches[0][0];
}


 function updateListItems($jsonData, $id, $string){
    // update the content of the jsonData
    $jsonData[$id - 1]['description'] = $string; // -1 because arrays are 0-indexed
    $jsonData[$id - 1]['updatedAt'] = date('Y-m-d H:i:s');

    //overwrite the file
    file_put_contents($GLOBALS['file'], json_encode($jsonData, JSON_PRETTY_PRINT));
    print("Output: Task updated successfully (ID:" . $id . ")\n");
 }

function deleteListItems( $jsonData, $id){
    unset($jsonData[$id - 1]);
    file_put_contents($GLOBALS['file'], json_encode( $jsonData, JSON_PRETTY_PRINT));
}

function markInProgress($jsonData, $id){
    //update jsonData content
    $jsonData[$id - 1]["status"] = "in-progress";

    // overwrite the json file content with file_put_contents
    file_put_contents($GLOBALS['file'], json_encode($jsonData, JSON_PRETTY_PRINT));
}

function markDone($jsonData, $id){
    //update jsonData content
    $jsonData[$id - 1]["status"] = "done";

    // overwrite the json file content with file_put_contents
    file_put_contents($GLOBALS['file'], json_encode($jsonData, JSON_PRETTY_PRINT));
}

 while(true) {
     echo "task-cli ";
     $cmd = trim(fgets(STDIN)); //fgets read the line, trim remove newline, u can also use readline

# Exit
     if($cmd === "0"){
         print("Process Terminated");
         break;
     };

# 
    //  foreach ($GLOBALS as $x) {
    //     echo $x."\n";
    //  }

# get file content
     $file = "project-001/data.json";
     if(!file_exists($file)){
        file_put_contents($file,'[]'); //use file_put_contents and file_get_contents to work with json data
     }
     $data = file_get_contents($file);
     $jsonData = json_decode($data, true);


# List all the items in the file
    if(preg_match('/list done/i', $cmd)){
        print("id | description | status | createdAt  |  updatedAt\n");
        for ($i = 0; $i < count($jsonData); $i++){
            if($jsonData[$i]['status'] === 'done') {
                echo "{$jsonData[$i]['id']}   |  {$jsonData[$i]['description']}  | {$jsonData[$i]['status']}  |  {$jsonData[$i]['createdAt']}   |   {$jsonData[$i]['updatedAt']}\n";
        }}
     } elseif (preg_match('/list in-progress/i', $cmd)){
         print("id | description | status | createdAt  |  updatedAt\n");
        for ($i = 0; $i < count($jsonData); $i++){
            if($jsonData[$i]['status'] === 'in-progress') {
                echo "{$jsonData[$i]['id']}   |  {$jsonData[$i]['description']}  | {$jsonData[$i]['status']}  |  {$jsonData[$i]['createdAt']}   |   {$jsonData[$i]['updatedAt']}\n";
            }}
     } elseif (preg_match('/list todo/i', $cmd)){
         print("id | description | status | createdAt  |  updatedAt\n");
        for ($i = 0; $i < count($jsonData); $i++){
            if($jsonData[$i]['status'] === 'todo') {
                echo "{$jsonData[$i]['id']}   |  {$jsonData[$i]['description']}  | {$jsonData[$i]['status']}  |  {$jsonData[$i]['createdAt']}   |   {$jsonData[$i]['updatedAt']}\n";
            }}
     } elseif (preg_match('/list/i', $cmd)){
         print("id | description | status | createdAt  |  updatedAt\n");
        for ($i = 0; $i < count($jsonData); $i++){
            echo "{$jsonData[$i]['id']}   |  {$jsonData[$i]['description']}  | {$jsonData[$i]['status']}  |  {$jsonData[$i]['createdAt']}   |   {$jsonData[$i]['updatedAt']}\n";
            }
     }
 

// Define a associative array to write to the data.json
     $array = array("id" =>count($jsonData) + 1,
    "description"=>extractTextBetweenQuotes($cmd),
    "status"=>"todo",
    "createdAt"=>date("Y-m-d H:i:s"),
    "updatedAt"=>0);

// Add task to the array
     if(preg_match($pattren1, $cmd)){
        $jsonData[] = $array; //this how u add something to a array in php
        file_put_contents($file, json_encode($jsonData, JSON_PRETTY_PRINT));
        print("Output: Task added successfully (ID:" . count($jsonData) . ")\n");
        };

// update the tasks by id
        if(preg_match($pattren2, $cmd)){
            $id = extractNumberFromString($cmd);
            $string = extractTextBetweenQuotes($cmd);
            updateListItems($jsonData, $id, $string);
        }

        if(preg_match('/mark-in-progress/i', $cmd)){
            $id = extractNumberFromString($cmd);
            markInProgress($jsonData, $id);
        }

        if(preg_match('/mark-done/i', $cmd)){
            $id = extractNumberFromString($cmd);
            markDone($jsonData, $id);
        }

        if(preg_match('/delete/i', $cmd)){
            $id = extractNumberFromString($cmd);
            deleteListItems($jsonData, $id);
        }
 }
 ?>