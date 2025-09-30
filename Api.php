<?php

header("Content-Type: application/json");

const REMOTE_API_URL = "http://dev.gondwana-collection.com/Web-Store/Rate/Rates.php";

const ADULT_AGE_THRESHOLD = 18;

$requestBody = file_get_contents("php://input");
$inputData = json_decode($requestBody, true);

if ($inputData === null) {
    echo json_encode(["error" => "Invalid JSON payload received."]);
    http_response_code(400);
    exit;
}

.
if (!isset($inputData['Unit name'], $inputData['Arrival'], $inputData['Departure'], $inputData['Occupants'], $inputData['Ages'])) {
    echo json_encode(["error" => "Missing required fields in payload."]);
    http_response_code(400);
    exit;
}

try {
    $mutatedData = mutatePayload($inputData);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
    http_response_code(400);
    exit;
}


$remoteApiResponse = callRemoteApi($mutatedData);


if ($remoteApiResponse === null) {
    echo json_encode(["error" => "Failed to connect to the remote API."]);
    http_response_code(500); 
    exit;
}


echo $remoteApiResponse;
 *
 * @param array $inputData The raw incoming data.
 * @return array The mutated payload.
 * @throws Exception if date conversion fails.
 
function mutatePayload(array $inputData): array {
  
    $arrivalDate = DateTime::createFromFormat('d/m/Y', $inputData['Arrival']);
    $departureDate = DateTime::createFromFormat('d/m/Y', $inputData['Departure']);

    if (!$arrivalDate || !$departureDate) {
        throw new Exception("Invalid date format. Use 'dd/mm/yyyy'.");
    }

   
    $guests = [];
    foreach ($inputData['Ages'] as $age) {
        $ageGroup = ($age >= ADULT_AGE_THRESHOLD) ? "adult" : "child";
        $guests[] = ["Age group" => $ageGroup];
    }

    $unitTypeId = 123; 

    return [
        "Unit type id" => $unitTypeId,
        "Arrival"      => $arrivalDate->format('Y-m-d'),
        "Departure"    => $departureDate->format('Y-m-d'),
        "Occupants"    => $inputData['Occupants'],
        "Guest"        => $guests
    ];
}

@param array $mutatedData The data to send.
 * @return string|null The API response body, or null on failure.
 
function callRemoteApi(array $mutatedData): ?string {
    $curl = curl_init();
    $postData = json_encode($mutatedData);

    curl_setopt_array($curl, [
        CURLOPT_URL            => REMOTE_API_URL,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => "POST",
        CURLOPT_POSTFIELDS     => $postData,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($postData)
        ],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
    
        error_log("cURL Error: " . $err);
        return null;
    }

    return $response;
}

?>