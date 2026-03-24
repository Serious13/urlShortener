<?php
    $method = $_SERVER['REQUEST_METHOD'];
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $dataPath = "shortenedUrl.json";
    $basicURL = "https://maxenergy.de/";
    function readJson($dataPath) {
        $jsonString = file_get_contents($dataPath);
        return json_decode($jsonString, true) ?: [];
    }

    function shortenURL($dataPath, $reqBody, $basicURL) {
        $existingData = readJson($dataPath);
        if (isset($reqBody["url"])) {
            $existingKey = array_search($reqBody["url"], $existingData); // check if URL already exists as a value
            if ($existingKey !== false) {
                return $basicURL . $existingKey; // return existing short URL
            }   
            do {
                $key = mt_rand(10000, 99999);  // generate new key
            } while (isset($existingData[$key]));
            
            $existingData[$key] = $reqBody["url"];
            file_put_contents($dataPath, json_encode($existingData, JSON_PRETTY_PRINT));
            return $basicURL . $key; // return shortened link
        }
        return null;
    }

    function getUrlByQueryId($slicedQueryId, $dataPath) {
        $existingData = readJson($dataPath);
        $keys = array_keys($existingData);
        foreach($keys as $key) {
            if ($key == $slicedQueryId) {
                $longUrl = $existingData[$key];
            }
        }
        if (!$longUrl) {
            echo "Longer url for query with id $slicedQueryId was not found";
        }
        return $longUrl;
    }
    
    if ($uri === '/' && $method === 'POST') {
        $urlShortened = "";
        $reqBody = json_decode(file_get_contents('php://input'), true);    
        if ($reqBody) {
            if (str_contains($reqBody["url"], $basicURL)) {
                $urlShortened = shortenURL($dataPath, $reqBody, $basicURL);
                echo $urlShortened;  
            }
            else {
                echo "Add to your url domain $basicURL";
            }      
        }
        
    }
    else if ($method === 'GET') {      
        $slicedQueryId = substr($uri, 1, strlen($uri));
        $longUrl = getUrlByQueryId($slicedQueryId, $dataPath);
        echo $longUrl;
    }
?>


