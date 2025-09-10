<?php

const JENKINS = 'http://intest1.itsallaboutbiz.harvestgenius.com:8080/';

function route(): void
{
    $queryString = $_SERVER['QUERY_STRING'];
    parse_str($queryString, $queryParameters);
    $queryObject = (object) $queryParameters;
    header('Content-Type: application/json');

    if (property_exists($queryObject, 'fn') === false) {
        generateError(501, 'no function (fn) in request');
    }
    switch ($queryObject->fn) {
        case 'getTestCasesList':
            getTestCasesList();
            break;
        case 'launchTestCase':
            if (
                property_exists($queryObject, 'testCase') === false &&
                property_exists($queryObject, 'testcase') === false
            ) {
                generateError(503, 'error: no test case name provided in request');
            }
            if (property_exists($queryObject, 'testCase') === true) {
                launchTestCase($queryObject->testCase);
            } elseif (property_exists($queryObject, 'testcase') === true) {
                launchTestCase($queryObject->testcase);
            }
            break;
        case 'getLastBuildStatus':
            if (
                property_exists($queryObject, 'testCase') === false &&
                property_exists($queryObject, 'testcase') === false
            ) {
                generateError(503, 'error: no test case name provided in request');
            }
            if (property_exists($queryObject, 'testCase') === true) {
                getLastBuildStatus($queryObject->testCase);
            } elseif (property_exists($queryObject, 'testcase') === true) {
                getLastBuildStatus($queryObject->testcase);
            }
            break;
        case 'getLastBuildConsole':
            if (
                property_exists($queryObject, 'testCase') === false &&
                property_exists($queryObject, 'testcase') === false
            ) {
                generateError(503, 'error: no test case name provided in request');
            }
            if (property_exists($queryObject, 'testCase') === true) {
                getLastBuildConsole($queryObject->testCase);
            } elseif (property_exists($queryObject, 'testcase') === true) {
                getLastBuildConsole($queryObject->testcase);
            }
            break;
        default:
            generateError(502, 'error: unknown function requested');
            break;
    }
    if (strtolower($queryObject->fn) === strtolower('getTestCasesList')) {
        getTestCasesList();
    }
    if (property_exists($queryObject, 'fn') === false) {
        generateError(1, 'no function (fn) in request');
    }
}

function createJobIfNotExisted(
    string $testCaseName,
    string $testCasePath
): void {
    $url = JENKINS . "/job/AllTestCases/api/json?pretty=true";
    $allTestCases = getSSLPage($url);
    if (strpos($allTestCases, $testCaseName) !== false) {
        //test case already exists!
        return;
    }
    $url = JENKINS . "/job/AllTestCases/createItem?name=$testCaseName&mode=copy&from=OneTestCaseTemplate";
    getSSLPage($url);
    $configUrl = JENKINS . "/job/AllTestCases/job/$testCaseName/config.xml";
    $config = getSSLPage($configUrl);

    $path = 'C:\Server\awrk\InMarket\LoanDB\_GIT\LoanDB-Test';
    $newCommand = "Set-Location $path" . PHP_EOL;
    $newCommand .= ".\\tests\BatchFilesRegression\Common\setCommonVarsDebug.ps1" . PHP_EOL;
    $newCommand .= "php $path/vendor\bin\codecept run $path/$testCasePath";
    $newCommand .= ' --steps';

    $config = str_replace($path . '\tests\BatchFilesRegression\updateAllureReport.ps1', $newCommand, $config);
    getSSLPage($configUrl, 'POST', $config, 'Content-Type: text/xml');

    $data = array(
        'buildable' => true
    );
    // $enableUrl = JENKINS . "/job/AllTestCases/job/$testCaseName/enable";
    // $apiUrl = JENKINS . "/job/AllTestCases/job/$testCaseName/api/xml";
    // $xml =  getSSLPage($apiUrl);
    // $xml = str_replace('<buildable>false</buildable>', '<buildable>true</buildable>', $xml);
    // $result =  getSSLPage($enableUrl, 'POST');

    //do it to change buildable to true
    $disableUrl = JENKINS . "/job/AllTestCases/job/$testCaseName/disable";
    $result =  getSSLPage($disableUrl, 'POST');
    $enableUrl = JENKINS . "/job/AllTestCases/job/$testCaseName/enable";
    $result =  getSSLPage($enableUrl, 'POST');

    // $getJobUrl = JENKINS . '/cli/command/get-job';
    // $job = getSSLPage($getJobUrl);

    // $job = str_replace('<buildable>false</buildable>', '<buildable>true</buildable>', $job);
    // $setJobUrl = JENKINS . '/cli/command/update-job';
    // $result =  getSSLPage($apiUrl, 'POST', json_encode($xml), 'Content-Type: text/xml');
}

function launchTestCase(string $testCaseName): void
{
    //$testCaseName = 'setEnvironmentUpdateProjects';
    $testCasePath = 'tests\env.acceptance\setEnvironmentUpdateProjectsCest.php';
    createJobIfNotExisted($testCaseName, $testCasePath);
    $parameters = '/job/AllTestCases/job/' . $testCaseName . '/buildWithParameters?node=Intest3';
    $result = getSSLPage(JENKINS . $parameters, 'POST');
    echo JENKINS . $parameters;
    echo '   <br>';
    echo $result;
    // echo $url . $parameters;
}

function generateError(int $code, string $description): void
{
    $error = new stdClass;
    $error->code = $code;
    $error->description = $description;
    echo json_encode($error, JSON_PRETTY_PRINT);
}

function getTestCasesList(): void
{
    $testCases = [];

    $testCase = addOneTestCase('registration', 'PassportTodayCest', 'Only registration with Passport salary 2600 weekly');
    $testCases[] = $testCase;

    $testCase = addOneTestCase('payments', 'TakeLoanAndRepayViaPowerPayCest', 'Only registration with Passport salary 2600 weekly');
    $testCases[] = $testCase;

    $result = json_encode($testCases, JSON_PRETTY_PRINT);
    // echo str_replace("\n", '<br>', $result);
    echo $result;
}

function addOneTestCase(string $group, string $name, string $description): stdClass
{
    $testCase = new stdClass;
    $testCase->name = $name;
    $testCase->group = $group;
    $testCase->description = $description;
    return $testCase;
}

function getSSLPage(string $url, string $method = 'GET', string $request_body = '', string $contentType = 'Content-Type: application/json'): ?string
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_TIMEOUT, 60); // Timeout in seconds
    //curl_setopt($ch, CURLOPT_HEADER, false);    
    curl_setopt($ch, CURLOPT_URL, $url); //curl_setopt($ch, CURLOPT_URL, 'www.google.com');
    if ($method === 'GET') {
    } else {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST'); //https://emulator-console.inm.local/api-get
        curl_setopt($ch, CURLOPT_POSTFIELDS, $request_body);
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, array($contentType));
    //curl_setopt($ch, CURLOPT_VERBOSE, true);
    //curl_setopt($ch, CURLOPT_SSLVERSION,3);
    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt($ch, CURLOPT_USERPWD, "alex:1110fd2d0abb6195268d332d4eb7378e90");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $response = curl_exec($ch);
    //$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    //$header = substr($response, 0, $header_size);
    //$body = substr($response, $header_size);
    if (!$response) {
        // $message = "empty response from: $url (WAMP is not started?)";
        // globalVars::addToTestMinorErrorMessage($message);
        curl_close($ch);
        return null;
    }
    curl_close($ch);
    return $response;
}

function getLastBuildStatus(string $testCaseName): void
{
    $url = JENKINS . "/job/AllTestCases/job/$testCaseName/api/json";
    $result = new stdClass;
    try {
        $json = json_decode(getSSLPage($url));
        $result->lastBuildNumber = $json->lastBuild->number;
        $result->allBuildsCount = count($json->builds);
        $lastBuildNumber = $json->lastBuild->number;
        $url = JENKINS . "/job/AllTestCases/job/$testCaseName/$lastBuildNumber/api/json";
        $json = json_decode(getSSLPage($url));
        $result->lastBuildInProgress = $json->inProgress;
        $result->lastBuildResult = $json->result;

        $url = JENKINS . "/job/AllTestCases/job/$testCaseName/$lastBuildNumber/consoleText";
        $console = getSSLPage($url);        
        $result->consoleText = $console;
        //$result->allBuildsCount = count($json->builds);
        echo json_encode($result);
    } catch (\Throwable $th) {
        //throw $th;
    }
}

function getLastBuildConsole(string $testCaseName): void
{
    $url = JENKINS . "/job/AllTestCases/job/$testCaseName/api/json";
    $result = new stdClass;
    try {
        $json = json_decode(getSSLPage($url));
        $lastBuildNumber = $json->lastBuild->number;
        
        $url = JENKINS . "/job/AllTestCases/job/$testCaseName/$lastBuildNumber/consoleText";
        $console = getSSLPage($url);        
        $result->consoleText = $console;
        //$result->allBuildsCount = count($json->builds);
        echo json_encode($result);
    } catch (\Throwable $th) {
        //throw $th;
    }
}

route();
// Bright Yellow (ANSI code 93 for foreground)
$brightYellow = "\033[93m";
// Reset color to default
$reset = "\033[0m";
echo $brightYellow . "This is a bright yellow colored text!" . $reset . PHP_EOL;

/**
 * 
 *  <VirtualHost test:8080>
 *    ServerName test
 *    ServerAlias test
 *    DocumentRoot "C:\Server\awrk\InMarket\LoanDB\_GIT\LoanDB-Test"
 *    <Directory "C:\Server\awrk\InMarket\LoanDB\_GIT\LoanDB-Test/">
 *      Options +Indexes +Includes +FollowSymLinks +MultiViews
 *      AllowOverride All
 *      Require local
 *    </Directory>
 *  </VirtualHost>
 */

#JENKINS_URL/job/JOB NAME/build
#https://www.jenkins.io/doc/book/using/remote-access-api/
# 1110fd2d0abb6195268d332d4eb7378e90     intest3 token
# 
# curl -v -X GET http://intest1.itsallaboutbiz.harvestgenius.com:8080/crumbIssuer/api/json --user alex:1110fd2d0abb6195268d332d4eb7378e90
# {"_class":"hudson.security.csrf.DefaultCrumbIssuer","crumb":"b6ea47160eaa82a27e645569c3499bd446f02d81504f5346cad9cdb573c8d4e7","crumbRequestField":"Jenkins-Crumb"}* Connection #0 to host intest1.itsallaboutbiz.harvestgenius.com left intact
# http://intest1.itsallaboutbiz.harvestgenius.com:8080/api/json?pretty=true
# http://intest1.itsallaboutbiz.harvestgenius.com:8080/createItem
# http://intest1.itsallaboutbiz.harvestgenius.com:8080/job/Service%20functions/
# http://intest1.itsallaboutbiz.harvestgenius.com:8080/job/Service%20functions/api/json?pretty=true
# http://intest1.itsallaboutbiz.harvestgenius.com:8080/job/AllTestcases/createItem?name=updateAllureReport&mode=copy&from=OneTestCaseTemplate
# http://intest1.itsallaboutbiz.harvestgenius.com:8080/job/AllTestcases/job/updateAllureReport/configure/api
# http://intest1.itsallaboutbiz.harvestgenius.com:8080/job/AllTestcases/job/setEnvironmentUpdateProjects9/api/xml?tree=allBuilds